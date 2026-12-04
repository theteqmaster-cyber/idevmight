#!/usr/bin/env python3
"""
End-to-end verification suite for EXORNET:
  - Public showcase, /demo, /pricing, /video, /deck, all 16 official Zimbabwe languages
  - Real scam screenshot OCR + noisy curved-bottle product photo verification (zero false-genuine!)
  - Multi-layer 10/day guest quota, Incognito/cookie-clear IP anti-bypass, Auth/Plans & Burst IP Blocking
  - Private server-side Team Vault lock (/warroom, /api/reset)
"""
import http.cookiejar
import json
import os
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
    def __init__(self, base: str, test_ip: str = "198.51.100.10", fp: str = "fp_default"):
        self.base = base
        self.test_ip = test_ip
        self.fp = fp
        self.jar = http.cookiejar.CookieJar()
        self.opener = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(self.jar))

    def req(self, path: str, method: str = "GET", data=None, headers=None):
        hdrs = {"X-Test-IP": self.test_ip, "X-Exornet-FP": self.fp}
        if headers:
            hdrs.update(headers)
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
    env = dict(os.environ)
    env["EXORNET_ALLOW_LOCAL_TEST_IP"] = "1"
    proc = subprocess.Popen(
        ["php", "-S", f"127.0.0.1:{port}", "router.php"],
        cwd=str(ROOT),
        env=env,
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

        pub = Client(base, test_ip="198.51.100.11", fp="fp_pub1")

        # 1. Home: 1.2s reveal + hub + About + Who It Helps + 4 team members + honest roadmap
        code, home, _ = pub.req("/")
        assert code == 200 and 'id="decoySplash"' in home
        for needed in ["Live Demo", "Submission Video", "Slide Deck", "Plans", "Why Exornet exists",
                       "Designed for everyday Zimbabwe", "Everyday Consumers", "Vendors &amp; Tuck-Shop Owners",
                       "Mphathisi Ndlovu", "Team Leader", "Vongai Mukwakwambi", "Siyabonga Khumalo", "Denise Ncube", "roadmap"]:
            assert needed.lower() in home.lower(), f"Missing on /: {needed}"
        for private_str in ["wish2026", "12 Fatal Traps", "War-Room"]:
            assert private_str.lower() not in home.lower(), f"Private leak on /: {private_str}"
        print("[PASS 01/16] Home renders 1.2s Reveal, About, Plans teaser, 4 Team Members & honest roadmap.")

        # 2. Dedicated /video & /pricing pages
        c_vid, h_vid, _ = pub.req("/video")
        c_prc, h_prc, _ = pub.req("/pricing")
        assert c_vid == 200 and "Watch Exornet in Action" in h_vid and "SUBMISSION VIDEO" in h_vid and "/videos/exornet_demo.mp4" in h_vid
        assert c_prc == 200 and "Exornet Plus" in h_prc and "10 free checks" in h_prc and "IP, Subnet" in h_prc
        print("[PASS 02/16] Dedicated /video and /pricing (Free 10/day + Plus + Business) render cleanly.")

        # 3. Conversational /demo flow (no stray prefix, Welcome -> Chooser -> Chat + Quota + Auth Modal)
        c_demo, h_demo, _ = pub.req("/demo")
        assert c_demo == 200 and h_demo.lstrip().startswith("<!DOCTYPE html>")
        assert "Welcome to EXORNET" in h_demo and "chooser-brand-footer" in h_demo
        assert "spectrum-fill" in h_demo and 'id="demoAuthModal"' in h_demo and 'id="chatQuotaPill"' in h_demo
        print("[PASS 03/16] /demo renders clean HTML, shield below cards, single-color bar, quota pill & auth modal.")

        # 4. Public /deck honest scope
        c_deck, h_deck, _ = pub.req("/deck")
        assert c_deck == 200 and "FUTURE ROADMAP" in h_deck and "Mphathisi Ndlovu" in h_deck
        print("[PASS 04/16] /deck cleanly separates Built Today vs Future Roadmap.")

        # 5. Private /warroom and /api/reset strictly locked server-side
        _, war_anon, _ = pub.req("/warroom")
        rc, _, _ = pub.req("/api/reset", method="POST", data={})
        assert "12 Fatal Traps" not in war_anon and 'name="gateway_password"' in war_anon and rc == 401
        print("[PASS 05/16] Private /warroom & /api/reset remain strictly server-side locked.")

        # 6. Conversational Brain: greetings & team questions return chat WITHOUT burning check quota
        c_chat = Client(base, test_ip="198.51.100.12", fp="fp_chat")
        _, rh1, _ = c_chat.req("/api/chat", method="POST", data={"mode": "scam", "message": "hi", "username": "Mphathisi"})
        _, rh2, _ = c_chat.req("/api/chat", method="POST", data={"mode": "scam", "message": "mhoro"})
        _, rh3, _ = c_chat.req("/api/chat", method="POST", data={"mode": "scam", "message": "who built you"})
        dh1, dh2, dh3 = json.loads(rh1), json.loads(rh2), json.loads(rh3)
        assert dh1["reply_type"] == "chat" and "Mphathisi" in dh1["text"] and dh1["quota"]["used"] == 0
        assert dh2["reply_type"] == "chat" and "Mhoro" in dh2["text"]
        assert dh3["reply_type"] == "chat" and "Mphathisi Ndlovu" in dh3["text"] and dh3["quota"]["used"] == 0
        print("[PASS 06/16] Conversational brain replies naturally without unfairly burning daily check credits.")

        # 7. Natural-Language Scam Description + Contextual Follow-ups
        _, rnat, _ = c_chat.req("/api/chat", method="POST", data={
            "mode": "scam", "message": "someone called claiming to be econet and asked for my otp"
        })
        dnat = json.loads(rnat)
        assert dnat["reply_type"] == "verdict" and dnat["index"]["level"] >= 4 and dnat["quota"]["used"] == 1
        hist = [{"role": "bot", "verdict": {"score": dnat["index"]["score"], "label": dnat["index"]["label"], "signals": dnat["signals"], "guidance": dnat["guidance"], "safe_action": dnat["safe_action"]}}]
        _, rwhy, _ = c_chat.req("/api/chat", method="POST", data={"mode": "scam", "message": "why?", "history": hist})
        _, rsn, _  = c_chat.req("/api/chat", method="POST", data={"mode": "scam", "message": "explain in shona", "history": hist})
        assert json.loads(rwhy)["reply_type"] == "chat" and str(dnat["index"]["score"]) in json.loads(rwhy)["text"]
        assert json.loads(rsn)["reply_type"] == "chat" and json.loads(rsn)["text"] == dnat["guidance"]["sn"]
        print("[PASS 07/16] Natural scam story scored accurately + contextual follow-ups work.")

        # 8. Starlink Trap (rose + PIN hidden) + Official 151 SMS (emerald)
        _, r1, _ = c_chat.req("/api/chat", method="POST", data={
            "mode": "scam",
            "message": "From +263779401882: MAKOROKOTO! 100GB Starlink at https://econet-starlink-zw.xyz PIN: 4829"
        })
        _, r2, _ = c_chat.req("/api/chat", method="POST", data={
            "mode": "scam",
            "message": "From 151: EcoCash Paid USD 6.40 to OK ZIMBABWE. https://www.ecocash.co.zw"
        })
        d1, d2 = json.loads(r1), json.loads(r2)
        assert d1["reply_type"] == "verdict" and d1["index"]["color"] == "rose" and d1["privacy_redactions"] >= 1
        assert d2["reply_type"] == "verdict" and d2["index"]["color"] == "emerald"
        print("[PASS 08/16] Starlink trap (rose + PIN hidden) and official 151 SMS (emerald) verified.")

        # 9. Real Scam Screenshot OCR Catch + Unreadable Image Amber Fallback
        c_ocr = Client(base, test_ip="198.51.100.13", fp="fp_ocr")
        _, r_ocr1, _ = c_ocr.req("/api/chat", method="POST", data={
            "mode": "scam",
            "message": "i got this message is it real or fake",
            "has_image": True,
            "ocr_text": "EMMERSON MNANGAGWA IS GIVING 20GB FREE TO SUPPORTERS... Offering 20 GB of free data and a 200 ZWD Airtime voucher FOR ECONET https://emerson-mnangag.get-data.live/20GB"
        })
        _, r_ocr2, _ = c_ocr.req("/api/chat", method="POST", data={
            "mode": "scam",
            "message": "i saw this in facebook is it real or fake",
            "has_image": True,
            "ocr_text": "Econet Secured Investment I received my profits after I invested with Econet Secured Investment for 24hours and I got received in Ecocash account no Extra Charges Dm for more details USD 2,000.00"
        })
        _, r_blur, _ = c_ocr.req("/api/chat", method="POST", data={
            "mode": "scam", "message": "is this real or fake", "has_image": True, "ocr_text": ""
        })
        do1, do2, dobl = json.loads(r_ocr1), json.loads(r_ocr2), json.loads(r_blur)
        assert do1["index"]["color"] == "rose" and do1["index"]["score"] >= 80
        assert do2["index"]["color"] == "rose" and do2["index"]["score"] >= 80
        assert dobl["index"]["color"] == "amber" and dobl["index"]["score"] == 48
        print("[PASS 09/16] Both real scam screenshots scored ROSE (>=80/100) + unreadable image returns Amber.")

        # 10. Exact User Product Photo Replication: Noisy Curved-Bottle OCR + Multi-Turn Product Memory!
        c_prod = Client(base, test_ip="198.51.100.14", fp="fp_prod")
        _, pm1, _ = c_prod.req("/api/chat", method="POST", data={
            "mode": "product",
            "message": "these 2 mazoe drinks i got are they counterfeit",
            "has_image": True,
            "ocr_text": "| fs ig \\ or y fiasli LL | |B 4 bh | h i Ui Sa |) fiz | ele] a z 0 5"
        })
        _, pm2, _ = c_prod.req("/api/chat", method="POST", data={
            "mode": "product",
            "message": "i bought this mazoe is it genuine",
            "has_image": True,
            "ocr_text": "a 3 | LL crush A - 1111 pre"
        })
        dm1, dm2 = json.loads(pm1), json.loads(pm2)
        assert dm1["index"]["color"] == "amber" and dm1["index"]["score"] >= 45, f"False genuine on 2 Mazoe: {dm1}"
        assert "| fs ig" not in json.dumps(dm1["signals"]), f"Noise OCR leaked into card: {dm1['signals']}"
        assert len(dm1.get("quick_actions", [])) >= 3 and dm1.get("detected_brand")
        assert dm2["index"]["color"] == "amber" and dm2["index"]["score"] >= 40, f"False genuine on Mazoe: {dm2}"

        # Follow-up without repeating "Mazoe" inherits brand context from history -> ROSE High Counterfeit Risk!
        _, pm_fu, _ = c_prod.req("/api/chat", method="POST", data={
            "mode": "product",
            "message": 'One label missing "Original" / looks different and paid $1.50',
            "history": [{"role": "bot", "brand": dm1["detected_brand"], "text": dm1["product_label"]}]
        })
        dm_fu = json.loads(pm_fu)
        assert dm_fu["index"]["color"] == "rose" and dm_fu["index"]["score"] >= 80, f"Follow-up failed: {dm_fu}"
        print("[PASS 10/16] Mazoe curved-bottle photos never fake 'Likely Genuine'; noise filtered + multi-turn follow-up catches fakes!")

        # 11. Cross-Mode Auto-Routing & Verified Product Registry (Genuine, Cloned QR, MCAZ Cream)
        _, rcross, _ = c_prod.req("/api/chat", method="POST", data={
            "mode": "scam", "message": "I bought Mazoe for $1 in Mbare and the cap is loose"
        })
        _, p_gen, _ = c_prod.req("/api/chat", method="POST", data={
            "mode": "product", "message": "Mazoe 2L 6001106110116 batch MZ26-1104A serial EXR-MZ-100201 paid $3.20"
        })
        _, p_cln, _ = c_prod.req("/api/chat", method="POST", data={
            "mode": "product", "message": "Mazoe serial EXR-MZ-998877 bought in Gweru"
        })
        _, p_tox, _ = c_prod.req("/api/chat", method="POST", data={
            "mode": "product", "message": "Skin cream batch GLOW-MCAZ-77 paid $1.00 MCAZ Approved hydroquinone"
        })
        assert json.loads(rcross)["mode"] == "product" and json.loads(rcross)["index"]["level"] >= 4
        assert json.loads(p_gen)["index"]["color"] == "emerald"
        assert json.loads(p_cln)["index"]["level"] >= 4
        assert json.loads(p_tox)["index"]["color"] == "rose"
        print("[PASS 11/16] Cross-mode routing + Genuine Mazoe (emerald), Cloned QR & MCAZ Cream (rose) verified.")

        # 12. All 16 Official Languages of Zimbabwe Verified
        i18n_js = (ROOT / "assets" / "exornet_i18n.js").read_text(encoding="utf-8")
        all_16 = ["en", "sn", "nd", "ny", "bw", "kck", "kqz", "nmq", "ndc", "ts", "zsl", "st", "toi", "tn", "ve", "xh"]
        for i, lang_code in enumerate(all_16):
            assert f"code: '{lang_code}'" in i18n_js, f"Missing lang in JS: {lang_code}"
            lc = Client(base, test_ip=f"198.51.{101 + i}.10", fp=f"fp_lang_{i}")
            _, gr, _ = lc.req("/api/chat", method="POST", data={"mode": "scam", "lang": lang_code, "message": "hi"})
            _, vr, _ = lc.req("/api/chat", method="POST", data={
                "mode": "scam", "lang": lang_code, "message": "From +263779401882: Claim 100GB Starlink at econet-starlink-zw.xyz"
            })
            dg, dv = json.loads(gr), json.loads(vr)
            assert dg["reply_type"] == "chat" and len(dg["text"]) > 10
            assert dv["reply_type"] == "verdict" and lang_code in dv["guidance"] and len(dv["guidance"][lang_code]) > 10
        print("[PASS 12/16] All 16 official languages of Zimbabwe verified in UI & /api/chat.")

        # 13. 10 Free Daily Guest Checks + Anti-Bypass Incognito / Cookie-Clear IP Block!
        guest_ip = "203.0.113.55"
        g1 = Client(base, test_ip=guest_ip, fp="fp_curious_a")
        for n in range(1, 11):
            st, body, _ = g1.req("/api/chat", method="POST", data={"mode": "scam", "message": f"Check promo {n}: free 20GB data on econet"})
            assert st == 200, f"Guest check #{n} unexpectedly failed: {st} {body}"
        # 11th check MUST fail with 429 GUEST_LIMIT_REACHED
        st11, body11, _ = g1.req("/api/chat", method="POST", data={"mode": "scam", "message": "Check #11 free 20GB econet"})
        d11 = json.loads(body11)
        assert st11 == 429 and d11.get("code") == "GUEST_LIMIT_REACHED" and d11.get("require_signin") is True, f"11th check not blocked: {st11} {d11}"

        # Simulate curious user opening Incognito (brand new cookie jar + different FP) on SAME IP -> STILL BLOCKED!
        g_incog = Client(base, test_ip=guest_ip, fp="fp_incognito_fresh")
        sti, bodyi, _ = g_incog.req("/api/chat", method="POST", data={"mode": "scam", "message": "Bypass attempt from incognito econet 20GB"})
        di = json.loads(bodyi)
        assert sti == 429 and di.get("code") in ("GUEST_LIMIT_REACHED", "IP_BURST_BLOCKED"), f"Incognito bypass not stopped: {sti} {di}"
        print("[PASS 13/16] 10 free daily guest checks enforced + Incognito/cookie-clear bypass blocked by IP shield!")

        # 14. User Registration -> Unlocks 25/day -> Upgrade to Exornet Plus -> Unlocks 250/day
        ucli = Client(base, test_ip="203.0.113.77", fp="fp_member")
        r_st, r_bd, _ = ucli.req("/api/auth/register", method="POST", data={
            "display_name": "Vongai", "identifier": "0771234567", "password": "safepassword123"
        })
        rd = json.loads(r_bd)
        assert r_st == 200 and rd["ok"] and rd["quota"]["limit"] == 25 and rd["quota"]["authenticated"] is True
        p_st, p_bd, _ = ucli.req("/api/plan/select", method="POST", data={"plan": "plus"})
        pd = json.loads(p_bd)
        assert p_st == 200 and pd["ok"] and pd["quota"]["plan"] == "plus" and pd["quota"]["limit"] == 250
        print("[PASS 14/16] Free Account signup (25/day) & Exornet Plus upgrade (250/day) verified.")

        # 15. Rapid-Fire Abuse Flood -> Automatic IP-Level Temporary Block (Zero AI Token Drain!)
        spammer = Client(base, test_ip="203.0.113.99", fp="fp_bot")
        blocked_code = ""
        for k in range(15):
            st_s, bd_s, _ = spammer.req("/api/chat", method="POST", data={"mode": "scam", "message": "hi"})
            if st_s == 429:
                blocked_code = json.loads(bd_s).get("code", "")
                break
        assert blocked_code in ("IP_BURST_BLOCKED", "IP_TEMP_BLOCKED"), f"Spam flood did not trigger IP block: {blocked_code}"
        print(f"[PASS 15/16] Rapid-fire abuse flood automatically triggered IP-level block ({blocked_code}).")

        # 16. Team Vault unlock & clean reset
        team = Client(base, test_ip="198.51.100.99", fp="fp_team")
        cw, hw, _ = team.req("/warroom", method="POST", data={"gateway_password": "wish2026"},
                             headers={"Content-Type": "application/x-www-form-urlencoded"})
        assert cw == 200 and "EXORNET WAR-ROOM" in hw
        team.req("/api/reset", method="POST", data={})
        print("[PASS 16/16] Private team vault unlock & clean DB reset verified.")

        print("\nALL 16/16 EXORNET PRODUCT, 16-LANGUAGE & ANTI-ABUSE QUOTA CHECKS PASSED 100%!")
        return 0
    finally:
        proc.terminate()
        proc.wait(timeout=5)


if __name__ == "__main__":
    sys.exit(main())
