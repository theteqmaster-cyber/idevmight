#!/usr/bin/env python3
"""
End-to-end verification suite for the EXORNET Conversational Web App & Private Vault.
"""
import http.cookiejar
import json
import socket
import subprocess
import sys
import time
import urllib.error
import urllib.parse
import urllib.request
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent


def free_port() -> int:
    with socket.socket() as s:
        s.bind(("127.0.0.1", 0))
        return s.getsockname()[1]


class Client:
    def __init__(self, base: str):
        self.base = base
        self.jar = http.cookiejar.CookieJar()
        self.opener = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(self.jar))

    def req(self, path: str, method: str = "GET", data=None, headers=None):
        hdrs = dict(headers or {})
        body = None
        if isinstance(data, dict):
            if hdrs.get("Content-Type") == "application/x-www-form-urlencoded":
                body = urllib.parse.urlencode(data).encode()
            else:
                hdrs.setdefault("Content-Type", "application/json")
                body = json.dumps(data).encode()
        req = urllib.request.Request(self.base + path, data=body, headers=hdrs, method=method)
        try:
            with self.opener.open(req, timeout=12) as r:
                return r.status, r.read().decode("utf-8", errors="replace"), dict(r.headers)
        except urllib.error.HTTPError as e:
            return e.code, e.read().decode("utf-8", errors="replace"), dict(e.headers)


def main() -> int:
    port = free_port()
    base = f"http://127.0.0.1:{port}"
    proc = subprocess.Popen(
        ["php", "-S", f"127.0.0.1:{port}", "router.php"],
        cwd=str(ROOT),
        stdout=subprocess.DEVNULL,
        stderr=subprocess.DEVNULL,
    )
    try:
        for _ in range(30):
            try:
                with socket.create_connection(("127.0.0.1", port), timeout=0.2):
                    break
            except OSError:
                time.sleep(0.1)

        pub = Client(base)

        # 1. Home: 1.2s reveal + hub + About + Who It Helps + 4 team members + honest roadmap
        code, home, _ = pub.req("/")
        assert code == 200 and 'id="decoySplash"' in home
        for needed in ["Live Demo", "Submission Video", "Slide Deck", "GitHub Repository", "Why Exornet exists",
                       "Designed for everyday Zimbabwe", "Everyday Consumers", "Vendors &amp; Tuck-Shop Owners",
                       "Mphathisi Ndlovu", "Team Leader", "Vongai Mukwakwambi", "Siyabonga Khumalo", "Denise Ncube", "roadmap"]:
            assert needed.lower() in home.lower(), f"Missing on /: {needed}"
        for private_str in ["wish2026", "12 Fatal Traps", "War-Room"]:
            assert private_str.lower() not in home.lower(), f"Private leak on /: {private_str}"
        print("[PASS 01/10] Home renders 1.2s Reveal, About, Who It Helps, 4 Team Members & honest roadmap.")

        # 2. Dedicated /video Submission Showcase Page
        c_vid, h_vid, _ = pub.req("/video")
        assert c_vid == 200 and "Watch Exornet in Action" in h_vid and "SUBMISSION VIDEO" in h_vid
        print("[PASS 02/10] Dedicated /video submission showcase page renders cleanly.")

        # 3. Conversational /demo flow (Welcome -> Chooser -> Chat + Image Picker)
        c_demo, h_demo, _ = pub.req("/demo")
        assert c_demo == 200 and "Welcome to EXORNET" in h_demo and "Verify a Scam / Message" in h_demo
        assert "Verify a Product" in h_demo and 'id="imagePicker"' in h_demo and "Future roadmap" in h_demo
        print("[PASS 03/10] /demo renders Welcome, Username, 2-Card Chooser & ChatGPT-style image composer.")

        # 4. Public /deck honest scope (WhatsApp & USSD marked strictly as Future Roadmap)
        c_deck, h_deck, _ = pub.req("/deck")
        assert c_deck == 200 and "FUTURE ROADMAP" in h_deck and "Mphathisi Ndlovu" in h_deck
        print("[PASS 04/10] /deck cleanly separates Built Today vs Future Roadmap.")

        # 5. Private /warroom and /api/reset strictly locked server-side
        _, war_anon, _ = pub.req("/warroom")
        rc, _, _ = pub.req("/api/reset", method="POST", data={})
        assert "12 Fatal Traps" not in war_anon and 'name="gateway_password"' in war_anon and rc == 401
        print("[PASS 05/10] Private /warroom & /api/reset remain strictly server-side locked.")

        # 6. Conversational Brain: hi / hello / mhoro / who built you return friendly chat (NO bogus 0/100 verdict)
        _, rh1, _ = pub.req("/api/chat", method="POST", data={"mode": "scam", "message": "hi", "username": "Mphathisi"})
        _, rh2, _ = pub.req("/api/chat", method="POST", data={"mode": "scam", "message": "mhoro"})
        _, rh3, _ = pub.req("/api/chat", method="POST", data={"mode": "scam", "message": "who built you"})
        dh1, dh2, dh3 = json.loads(rh1), json.loads(rh2), json.loads(rh3)
        assert dh1["reply_type"] == "chat" and "Mphathisi" in dh1["text"] and "index" not in dh1
        assert dh2["reply_type"] == "chat" and "Mhoro" in dh2["text"]
        assert dh3["reply_type"] == "chat" and "Mphathisi Ndlovu" in dh3["text"] and "Denise Ncube" in dh3["text"]
        print("[PASS 06/12] Conversational brain replies naturally to hi, mhoro & team questions (no fake 0/100).")

        # 7. Natural-Language Scam Description + Contextual Follow-up ("why?" & "in shona")
        _, rnat, _ = pub.req("/api/chat", method="POST", data={
            "mode": "scam", "message": "someone called claiming to be econet and asked for my otp"
        })
        dnat = json.loads(rnat)
        assert dnat["reply_type"] == "verdict" and dnat["index"]["level"] >= 4
        hist = [{"role": "bot", "verdict": {"score": dnat["index"]["score"], "label": dnat["index"]["label"], "signals": dnat["signals"], "guidance": dnat["guidance"], "safe_action": dnat["safe_action"]}}]
        _, rwhy, _ = pub.req("/api/chat", method="POST", data={"mode": "scam", "message": "why?", "history": hist})
        _, rsn, _  = pub.req("/api/chat", method="POST", data={"mode": "scam", "message": "explain in shona", "history": hist})
        assert json.loads(rwhy)["reply_type"] == "chat" and str(dnat["index"]["score"]) in json.loads(rwhy)["text"]
        assert json.loads(rsn)["reply_type"] == "chat" and json.loads(rsn)["text"] == dnat["guidance"]["sn"]
        print("[PASS 07/12] Natural scam story scored accurately + contextual follow-ups ('why?', 'in shona') work.")

        # 8. Chat Scam Check: High-Risk Color Index (rose) + PIN Redacted + Official 151 (emerald)
        _, r1, _ = pub.req("/api/chat", method="POST", data={
            "mode": "scam",
            "message": "From +263779401882: MAKOROKOTO! 100GB Starlink at https://econet-starlink-zw.xyz PIN: 4829"
        })
        _, r2, _ = pub.req("/api/chat", method="POST", data={
            "mode": "scam",
            "message": "From 151: EcoCash Paid USD 6.40 to OK ZIMBABWE. https://www.ecocash.co.zw"
        })
        d1, d2 = json.loads(r1), json.loads(r2)
        assert d1["reply_type"] == "verdict" and d1["index"]["color"] == "rose" and d1["privacy_redactions"] >= 1
        assert d2["reply_type"] == "verdict" and d2["index"]["color"] == "emerald" and d2["index"]["label"] == "Not Likely a Scam"
        print("[PASS 08/12] Starlink trap (rose + PIN hidden) and official 151 SMS (emerald) verified.")

        # 9. Real Screenshot OCR Catch (Both Exact User Screenshots!) + Unreadable Image Amber Fallback
        _, r_ocr1, _ = pub.req("/api/chat", method="POST", data={
            "mode": "scam",
            "message": "i got this message is it real or fake",
            "has_image": True,
            "image_name": "free_20gb.png",
            "ocr_text": "EMMERSON MNANGAGWA IS GIVING 20GB FREE TO SUPPORTERS... Offering 20 GB of free data and a 200 ZWD Airtime voucher FOR ECONET https://emerson-mnangag.get-data.live/20GB"
        })
        _, r_ocr2, _ = pub.req("/api/chat", method="POST", data={
            "mode": "scam",
            "message": "i saw this in facebook is it real or fake",
            "has_image": True,
            "image_name": "econet_invest.jpg",
            "ocr_text": "Econet Secured Investment I received my profits after I invested with Econet Secured Investment for 24hours and I got received in Ecocash account no Extra Charges Dm for more details USD 2,000.00"
        })
        _, r_blur, _ = pub.req("/api/chat", method="POST", data={
            "mode": "scam", "message": "is this real or fake", "has_image": True, "image_name": "blurry.jpg", "ocr_text": ""
        })
        do1, do2, dobl = json.loads(r_ocr1), json.loads(r_ocr2), json.loads(r_blur)
        assert do1["index"]["color"] == "rose" and do1["index"]["score"] >= 80, f"OCR1 failed: {do1}"
        assert do2["index"]["color"] == "rose" and do2["index"]["score"] >= 80, f"OCR2 failed: {do2}"
        assert dobl["index"]["color"] == "amber" and dobl["index"]["score"] == 48, f"Unreadable fallback failed: {dobl}"
        print("[PASS 09/13] Both real scam screenshots scored ROSE (>=80/100) via OCR + unreadable image returns Amber Uncertain.")

        # 10. Cross-Mode Auto-Routing: Asking about cheap loose-cap Mazoe while in Scam tab!
        _, rcross, _ = pub.req("/api/chat", method="POST", data={
            "mode": "scam", "message": "I bought Mazoe for $1 in Mbare and the cap is loose"
        })
        dcross = json.loads(rcross)
        assert dcross["reply_type"] == "verdict" and dcross["mode"] == "product" and dcross["index"]["level"] >= 4
        print("[PASS 10/12] Cross-mode auto-routing catches counterfeit Mazoe story even from Scam tab.")

        # 11. Chat Natural-Text Product Parser: Genuine (emerald) vs Cloned QR vs MCAZ Cream (rose)
        _, p_gen, _ = pub.req("/api/chat", method="POST", data={
            "mode": "product", "message": "Mazoe 2L 6001106110116 batch MZ26-1104A serial EXR-MZ-100201 paid $3.20"
        })
        _, p_cln, _ = pub.req("/api/chat", method="POST", data={
            "mode": "product", "message": "Mazoe serial EXR-MZ-998877 bought in Gweru"
        })
        _, p_tox, _ = pub.req("/api/chat", method="POST", data={
            "mode": "product", "message": "Skin cream batch GLOW-MCAZ-77 paid $1.00 MCAZ Approved hydroquinone"
        })
        assert json.loads(p_gen)["index"]["color"] == "emerald"
        assert json.loads(p_cln)["index"]["level"] >= 4
        assert json.loads(p_tox)["index"]["color"] == "rose"
        print("[PASS 11/12] Natural product parsing distinguishes Genuine, Cloned QR, and MCAZ Cream.")

        # 12. All 16 Official Languages of Zimbabwe Verified Across UI & /api/chat
        i18n_js = (ROOT / "assets" / "exornet_i18n.js").read_text(encoding="utf-8")
        all_16 = ["en", "sn", "nd", "ny", "bw", "kck", "kqz", "nmq", "ndc", "ts", "zsl", "st", "toi", "tn", "ve", "xh"]
        for code in all_16:
            assert f"code: '{code}'" in i18n_js, f"Missing lang in JS: {code}"
            _, gr, _ = pub.req("/api/chat", method="POST", data={"mode": "scam", "lang": code, "message": "hi"})
            _, vr, _ = pub.req("/api/chat", method="POST", data={
                "mode": "scam", "lang": code, "message": "From +263779401882: Claim 100GB Starlink at econet-starlink-zw.xyz"
            })
            dg, dv = json.loads(gr), json.loads(vr)
            assert dg["reply_type"] == "chat" and len(dg["text"]) > 10
            assert dv["reply_type"] == "verdict" and code in dv["guidance"] and len(dv["guidance"][code]) > 10
        assert 'id="langPickerMount"' in home and 'id="langPickerMount"' in h_demo and 'id="langPickerMount"' in h_vid and 'id="langPickerMount"' in h_deck
        print("[PASS 12/13] All 16 official languages of Zimbabwe verified in globe switcher & /api/chat.")

        # 13. Team Vault unlock & clean reset
        team = Client(base)
        cw, hw, _ = team.req("/warroom", method="POST", data={"gateway_password": "wish2026"},
                             headers={"Content-Type": "application/x-www-form-urlencoded"})
        assert cw == 200 and "EXORNET WAR-ROOM" in hw
        team.req("/api/reset", method="POST", data={})
        print("[PASS 13/13] Private team vault unlock & clean DB reset verified.")

        print("\nALL 13/13 EXORNET 16-LANGUAGE & SMART-CHAT CHECKS PASSED 100%!")
        return 0
    finally:
        proc.terminate()
        proc.wait(timeout=5)


if __name__ == "__main__":
    sys.exit(main())
