#!/usr/bin/env python3
"""
End-to-end verification suite for the Ordered EXORNET Public Showcase, Live Demo & Private Vault.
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

        # 1. Home: 1.2s decoy splash + ordered 4-card dashboard + 4 exact team members + ZERO private leaks
        code, home, _ = pub.req("/")
        assert code == 200 and 'id="decoySplash"' in home and "1200" in (ROOT / "assets" / "exornet.js").read_text()
        for needed in ["Live Demo", "Slide Deck", "GitHub Repository", "About the Team",
                       "Mphathisi Ndlovu", "Team Leader", "Vongai Mukwakwambi", "Siyabonga Khumalo", "Denise Ncube"]:
            assert needed in home, f"Missing on /: {needed}"
        for private_str in ["wish2026", "12 Fatal Traps", "War-Room", "Judging Rubric Simulator"]:
            assert private_str.lower() not in home.lower(), f"Private leak on /: {private_str}"
        print("[PASS 01/10] Home renders 1.2s Decoy Splash, 4 Ordered Hub Cards, 4 Team Members & zero private leaks.")

        # 2. Public /demo & /deck accessible cleanly without private leaks
        c_demo, h_demo, _ = pub.req("/demo")
        c_deck, h_deck, _ = pub.req("/deck")
        assert c_demo == 200 and "Try Exornet Live" in h_demo and "Scam Shield" in h_demo
        assert c_deck == 200 and "01 / THE PROBLEM" in h_deck and "Mphathisi Ndlovu" in h_deck
        assert "12 Fatal Traps" not in h_deck and "wish2026" not in h_deck
        print("[PASS 02/10] Clean public /demo and /deck render without friction or private strategy leakage.")

        # 3. Private /warroom and /api/reset strictly locked server-side
        _, war_anon, _ = pub.req("/warroom")
        rc, _, _ = pub.req("/api/reset", method="POST", data={})
        assert "12 Fatal Traps" not in war_anon and 'name="gateway_password"' in war_anon and rc == 401
        print("[PASS 03/10] Private /warroom and /api/reset blocked server-side for unauthenticated requests.")

        # 4. Private Vault unlock with wish2026 -> HttpOnly cookie -> /warroom accessible
        team = Client(base)
        c_w, h_w, _ = team.req("/warroom", method="POST", data={"gateway_password": "wish2026"},
                               headers={"Content-Type": "application/x-www-form-urlencoded"})
        assert c_w == 200 and "EXORNET WAR-ROOM" in h_w and any(c.name == "exornet_vault_auth" for c in team.jar)
        c_rst, raw_rst, _ = team.req("/api/reset", method="POST", data={})
        assert c_rst == 200 and json.loads(raw_rst)["ok"]
        print("[PASS 04/10] Team wish2026 unlock grants server-side access to /warroom & /api/reset.")

        # 5. Public /api/overview returns public-safe SKU list (no private qr pass)
        c_ov, raw_ov, _ = pub.req("/api/overview")
        ov = json.loads(raw_ov)
        assert c_ov == 200 and ov["ok"] and len(ov["registered_products"]) == 6 and "team_qr_link" not in ov
        print("[PASS 05/10] Public /api/overview returns clean 6-SKU summary with no internal tokens.")

        # 6. Gate 0 PII Redaction + Gate 1A Scam Catch + Trilingual Guidance
        _, raw_sc, _ = pub.req("/api/verify/scam", method="POST", data={
            "sender": "+263779401882",
            "message": "MAKOROKOTO! 100GB Starlink at https://econet-starlink-zw.xyz reply PIN: 4829"
        })
        sc = json.loads(raw_sc)
        assert sc["privacy"]["redactions_applied"] >= 1 and "[REDACTED-PIN]" in sc["privacy"]["scrubbed_text"]
        assert sc["gate1"]["verdict"] == "HIGH_RISK_SCAM" and sc["caimex"]["guidance_sn"] and sc["caimex"]["guidance_nd"]
        print(f"[PASS 06/10] Scam Shield + Gate 0 PIN Redaction + Trilingual AI ({sc['caimex']['engine_mode']}) verified.")

        # 7. Official 151 EcoCash Shortcode Check
        _, raw_ok, _ = pub.req("/api/verify/scam", method="POST", data={
            "sender": "151", "message": "EcoCash: Paid USD 6.40 to OK ZIMBABWE. https://www.ecocash.co.zw"
        })
        assert json.loads(raw_ok)["gate1"]["verdict"] == "LOW_RISK"
        print("[PASS 07/10] Official 151 shortcode verified clean.")

        # 8. Gate 1B Product Checksum, Cloned Hologram Velocity & MCAZ Hydroquinone Ban
        _, r_gen, _ = pub.req("/api/verify/product", method="POST", data={
            "barcode": "6001106110116", "batch_code": "MZ26-1104A", "serial_code": "EXR-MZ-100201", "price_usd": 3.20
        })
        _, r_cln, _ = pub.req("/api/verify/product", method="POST", data={
            "barcode": "6001106110116", "batch_code": "MZ26-1104A", "serial_code": "EXR-MZ-998877", "price_usd": 2.90, "location": "Gweru"
        })
        _, r_tox, _ = pub.req("/api/verify/product", method="POST", data={
            "batch_code": "GLOW-MCAZ-77", "category": "cosmetic", "price_usd": 1.00, "notes": "MCAZ Approved hydroquinone"
        })
        assert json.loads(r_gen)["gate1"]["verdict"] == "VERIFIED_AUTHENTIC"
        assert "CLONED_SERIAL_VELOCITY_ALERT" in json.loads(r_cln)["gate1"]["flags"]
        assert "MCAZ_BANNED_TOXIC_INGREDIENT" in json.loads(r_tox)["gate1"]["flags"]
        print("[PASS 08/10] Genuine SKU, Cloned Hologram Velocity, and MCAZ Hydroquinone checks passed.")

        # 9. Zero-Data *151*9# USSD Flow
        sid = "ver_ussd_01"
        _, u1, _ = pub.req("/api/ussd", method="POST", data={"session_id": sid, "input": "*151*9#"})
        _, u2, _ = pub.req("/api/ussd", method="POST", data={"session_id": sid, "input": "2"})
        _, u3, _ = pub.req("/api/ussd", method="POST", data={"session_id": sid, "input": "MZ-FAKE-882"})
        assert "Welcome to EXORNET" in json.loads(u1)["screen"] and "COUNTERFEIT_OR_UNSAFE" in json.loads(u3)["screen"]
        print("[PASS 09/10] Stateful zero-data *151*9# USSD flow passed.")

        # 10. +263 ChiShona WhatsApp Shield
        _, wa, _ = pub.req("/api/whatsapp", method="POST", data={"message": "MZ-FAKE-882", "lang": "sn"})
        assert json.loads(wa)["ok"] and json.loads(wa)["risk_score"] >= 80
        print("[PASS 10/10] +263 WhatsApp ChiShona verification passed.")

        team.req("/api/reset", method="POST", data={})
        print("\nALL 10/10 ORDERED EXORNET CHECKS PASSED 100%!")
        return 0
    finally:
        proc.terminate()
        proc.wait(timeout=5)


if __name__ == "__main__":
    sys.exit(main())
