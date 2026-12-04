#!/usr/bin/env python3
"""
End-to-end verification suite for the Pure-PHP Exornet Sovereign Vault & 4-Gate Engine.
Verifies:
  1. Zero pitch/engine leakage on unauthenticated Decoy HTML & static JS/CSS
  2. Server-side 401 blocking on /api/* and decoy blocking on /deck & /warroom
  3. ?teqmaster secret prompt, wrong-password rejection, and wish2026 HttpOnly HMAC unlock
  4. Unlocked SSR views (/, /deck, /warroom) and all 7 API endpoints (12/12 checks)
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
            with self.opener.open(req, timeout=8) as r:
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

        anon = Client(base)
        passed = 0

        # 1. Public Decoy Leak Audit
        code, html, _ = anon.req("/")
        forbidden = ["CAIMEx", "wish2026", "MZ-FAKE-882", "Rainbow Towers", "*151*9#", "econet-starlink-zw.xyz", "Shield Console"]
        leaked = [w for w in forbidden if w.lower() in html.lower()]
        js_txt = (ROOT / "assets" / "teqmaster.js").read_text(encoding="utf-8")
        leaked_js = [w for w in forbidden if w.lower() in js_txt.lower()]
        assert code == 200 and "<title>EXORNET</title>" in html and not leaked and not leaked_js, f"Decoy leak: {leaked} / {leaked_js}"
        passed += 1
        print("[PASS 01/12] Public Decoy renders Teqmaster EXORNET surface with ZERO leaked pitch/engine strings.")

        # 2. Unauthenticated Route & API Firewall
        _, deck_anon, _ = anon.req("/deck")
        _, war_anon, _ = anon.req("/warroom")
        api_code, api_body, _ = anon.req("/api/overview", headers={"Accept": "application/json"})
        assert "HICC FINALS DECK" not in deck_anon and "EXORNET WAR-ROOM" not in war_anon and api_code == 401, f"Firewall failed: {api_code}"
        passed += 1
        print("[PASS 02/12] Unauthenticated /deck, /warroom, and /api/overview blocked server-side (HTTP 401).")

        # 3. Secret ?teqmaster Prompt & Wrong Password Rejection
        _, login_html, _ = anon.req("/?teqmaster")
        _, bad_html, _ = anon.req("/", method="POST", data={"gateway_password": "wrong"}, headers={"Content-Type": "application/x-www-form-urlencoded"})
        assert 'name="gateway_password"' in login_html and "ACCESS DENIED" in bad_html
        passed += 1
        print("[PASS 03/12] Secret ?teqmaster trigger renders login form and rejects invalid password.")

        # 4. Unlock via wish2026 POST -> HMAC HttpOnly Cookie
        auth = Client(base)
        code, home_html, _ = auth.req("/", method="POST", data={"gateway_password": "wish2026"}, headers={"Content-Type": "application/x-www-form-urlencoded"})
        cookies = {c.name: c for c in auth.jar}
        assert code == 200 and "exornet_vault_auth" in cookies and "Shield Console" in home_html
        passed += 1
        print("[PASS 04/12] Server-side wish2026 unlock issues HMAC cookie and renders Shield Console.")

        # 5. Unlocked /deck and /warroom SSR Views
        c_deck, h_deck, _ = auth.req("/deck")
        c_war, h_war, _ = auth.req("/warroom")
        assert c_deck == 200 and "HICC FINALS DECK" in h_deck and c_war == 200 and "EXORNET WAR-ROOM" in h_war
        passed += 1
        print("[PASS 05/12] Unlocked /deck (4:00 HUD Deck) and /warroom (Master Dossier) render cleanly.")

        # 6. Reset & Overview Telemetry
        auth.req("/api/reset", method="POST", data={})
        c_ov, raw_ov, _ = auth.req("/api/overview")
        ov = json.loads(raw_ov)
        assert c_ov == 200 and ov["ok"] and ov["kpis"]["registered_skus"] == 6 and ov["team_qr_link"].startswith("/?qpass=")
        passed += 1
        print("[PASS 06/12] /api/reset and /api/overview return 6 seeded Zimbabwe SKUs & daily QR pass.")

        # 7. Gate 0 PII Redaction + Gate 1A Scam Detection + Trilingual CAIMEx
        _, raw_scam, _ = auth.req("/api/verify/scam", method="POST", data={
            "sender": "+263779401882",
            "message": "MAKOROKOTO! Claim 100GB Starlink at https://econet-starlink-zw.xyz and reply PIN: 4829 now!"
        })
        sc = json.loads(raw_scam)
        assert sc["privacy"]["redactions_applied"] >= 1 and "[REDACTED-PIN]" in sc["privacy"]["scrubbed_text"]
        assert sc["gate1"]["verdict"] == "HIGH_RISK_SCAM" and sc["gate1"]["risk_score"] >= 85
        assert "CHENJERO" in sc["caimex"]["guidance_sn"] and "QAPHELA" in sc["caimex"]["guidance_nd"]
        passed += 1
        print("[PASS 07/12] Gate 0 PIN scrubbing + Gate 1A phishing catch + Trilingual EN/SN/ND guidance verified.")

        # 8. Genuine Official 151 EcoCash Shortcode Check
        _, raw_clean, _ = auth.req("/api/verify/scam", method="POST", data={
            "sender": "151",
            "message": "EcoCash: Paid USD 6.40 to OK ZIMBABWE. Portal: https://www.ecocash.co.zw"
        })
        cl = json.loads(raw_clean)
        assert cl["gate1"]["verdict"] == "LOW_RISK" and cl["gate1"]["is_official_sender"] is True
        passed += 1
        print("[PASS 08/12] Official EcoCash shortcode 151 verified clean without false positives.")

        # 9. Gate 1B Product Authenticity + Cloned Hologram Velocity + MCAZ Chemical Ban
        _, r_gen, _ = auth.req("/api/verify/product", method="POST", data={
            "barcode": "6001106110116", "batch_code": "MZ26-1104A", "serial_code": "EXR-MZ-100201", "price_usd": 3.20, "location": "Harare"
        })
        _, r_clone, _ = auth.req("/api/verify/product", method="POST", data={
            "barcode": "6001106110116", "batch_code": "MZ26-1104A", "serial_code": "EXR-MZ-998877", "price_usd": 2.90, "location": "Masvingo"
        })
        _, r_mcaz, _ = auth.req("/api/verify/product", method="POST", data={
            "batch_code": "GLOW-MCAZ-77", "category": "cosmetic", "price_usd": 1.00, "notes": "MCAZ Approved cream with hydroquinone"
        })
        assert json.loads(r_gen)["gate1"]["verdict"] == "VERIFIED_AUTHENTIC"
        assert "CLONED_SERIAL_VELOCITY_ALERT" in json.loads(r_clone)["gate1"]["flags"]
        mcaz_flags = json.loads(r_mcaz)["gate1"]["flags"]
        assert "MCAZ_BANNED_TOXIC_INGREDIENT" in mcaz_flags and "DECEPTIVE_MCAZ_LOGO_CLAIM" in mcaz_flags
        passed += 1
        print("[PASS 09/12] Genuine SKU, Multi-City Cloned Hologram Velocity, and MCAZ Hydroquinone checks passed.")

        # 10. Zero-Data *151*9# USSD Stateful Session
        sid = "verify_phone_01"
        _, u1, _ = auth.req("/api/ussd", method="POST", data={"session_id": sid, "input": "*151*9#"})
        _, u2, _ = auth.req("/api/ussd", method="POST", data={"session_id": sid, "input": "2"})
        _, u3, _ = auth.req("/api/ussd", method="POST", data={"session_id": sid, "input": "MZ-FAKE-882"})
        assert "Welcome to EXORNET" in json.loads(u1)["screen"] and "COUNTERFEIT_OR_UNSAFE" in json.loads(u3)["screen"]
        passed += 1
        print("[PASS 10/12] Stateful *151*9# zero-rated USSD feature-phone flow verified.")

        # 11. +263 WhatsApp Bot + Gate 3 Pseudonymous Citizen Report
        _, wa_raw, _ = auth.req("/api/whatsapp", method="POST", data={"message": "MZ-FAKE-882", "lang": "sn"})
        _, rep_raw, _ = auth.req("/api/report", method="POST", data={
            "report_kind": "product", "location": "Mbare", "indicator": "MZ-FAKE-882",
            "subject": "Counterfeit cordial", "details": "Saccharin taste and loose cap seal", "reporter_contact": "0772123456"
        })
        rep = json.loads(rep_raw)
        assert "YAMBIRO" in json.loads(wa_raw)["reply"] and rep["reporter_pseudonym"].startswith("zw_usr_") and rep["credibility_score"] >= 75
        passed += 1
        print("[PASS 11/12] +263 ChiShona WhatsApp bot & Gate 3 anti-sabotage citizen clustering verified.")

        # 12. Judge Instant QR Pass (?qpass=) & Logout Re-Lock
        judge = Client(base)
        _, j_html, _ = judge.req(ov["team_qr_link"])
        assert "Shield Console" in j_html
        _, locked_html, _ = judge.req("/?logout=1")
        assert "Shield Console" not in locked_html and "Nothing for us without us" in locked_html
        passed += 1
        print("[PASS 12/12] Daily HMAC Judge QR Pass (?qpass=) and instant ?logout=1 re-lock verified.")

        # Clean reset so DB stays crisp for user demo
        auth2 = Client(base)
        auth2.req("/", method="POST", data={"gateway_password": "wish2026"}, headers={"Content-Type": "application/x-www-form-urlencoded"})
        auth2.req("/api/reset", method="POST", data={})

        print(f"\nALL {passed}/12 EXORNET SECURITY, ENGINE & UI CHECKS PASSED 100%!")
        return 0
    finally:
        proc.terminate()
        proc.wait(timeout=5)


if __name__ == "__main__":
    sys.exit(main())
