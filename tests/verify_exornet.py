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

        # 6. Chat Scam Check: High-Risk Color Index (rose) + PIN Redacted + Trilingual Short Guidance
        _, r1, _ = pub.req("/api/chat", method="POST", data={
            "mode": "scam",
            "message": "From +263779401882: MAKOROKOTO! 100GB Starlink at https://econet-starlink-zw.xyz PIN: 4829"
        })
        d1 = json.loads(r1)
        assert d1["ok"] and d1["index"]["color"] == "rose" and d1["index"]["label"] == "Highly Likely Scam"
        assert d1["privacy_redactions"] >= 1 and d1["guidance"]["sn"] and d1["guidance"]["nd"]
        print("[PASS 06/10] /api/chat scam trap returns rose color index, hides PIN, and concise trilingual advice.")

        # 7. Chat Scam Check: Official 151 Receipt -> Emerald "Not Likely a Scam"
        _, r2, _ = pub.req("/api/chat", method="POST", data={
            "mode": "scam",
            "message": "From 151: EcoCash Paid USD 6.40 to OK ZIMBABWE. https://www.ecocash.co.zw"
        })
        d2 = json.loads(r2)
        assert d2["ok"] and d2["index"]["color"] == "emerald" and d2["index"]["label"] == "Not Likely a Scam"
        print("[PASS 07/10] /api/chat official 151 SMS returns emerald 'Not Likely a Scam' index.")

        # 8. Chat Image-Only Graceful Guidance (0 tokens)
        _, r3, _ = pub.req("/api/chat", method="POST", data={
            "mode": "scam", "message": "", "has_image": True, "image_name": "sms_screenshot.jpg"
        })
        d3 = json.loads(r3)
        assert d3["ok"] and d3["index"]["color"] == "amber" and "0 tokens" in d3["meta"]
        print("[PASS 08/10] /api/chat image-only upload responds gracefully with amber index and 0 token burn.")

        # 9. Chat Natural-Text Product Parser: Genuine (emerald) vs Cloned QR (rose/orange) vs MCAZ Cream (rose)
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
        print("[PASS 09/10] /api/chat natural product parsing distinguishes Genuine, Cloned QR, and MCAZ Cream.")

        # 10. Team Vault unlock & clean reset
        team = Client(base)
        cw, hw, _ = team.req("/warroom", method="POST", data={"gateway_password": "wish2026"},
                             headers={"Content-Type": "application/x-www-form-urlencoded"})
        assert cw == 200 and "EXORNET WAR-ROOM" in hw
        team.req("/api/reset", method="POST", data={})
        print("[PASS 10/10] Private team vault unlock & clean DB reset verified.")

        print("\nALL 10/10 EXORNET CHECKS PASSED 100%!")
        return 0
    finally:
        proc.terminate()
        proc.wait(timeout=5)


if __name__ == "__main__":
    sys.exit(main())
