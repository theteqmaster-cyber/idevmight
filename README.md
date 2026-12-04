# EXORNET — Zimbabwe National Consumer Trust & Quality Shield

**Exornet** is a sovereign consumer protection and verification platform built for Zimbabwe (**Econet E-Novate Hackathon 2026**).

> *"Want to check if an EcoCash/Econet SMS, link, or caller is a scam? Use Exornet. Want to check if the drink, cosmetic, or medicine you bought is genuine or fake? Use Exornet."*

---

## Core Architecture (Pure Server-Side PHP + SQLite WAL + Cassava AI `CAIMEx`)

1. **Server-Side Gateway Firewall (`includes/_guard.php`)**
   - Unauthenticated visitors receive **only** a clean Teqmaster Cyber-Abyss decoy surface (zero pitch slides, schema details, or API responses are ever sent client-side before server-side HMAC cookie verification).
   - Supports instant daily HMAC QR pass (`/?qpass=...`) for stage judges and 1-click re-lock (`/?logout=1`).
2. **Gate 0 — CDPA On-Edge PII Redactor (`includes/_engine.php`)**
   - Scrubs 4–6 digit EcoCash PINs/OTPs, Zimbabwean National IDs, and wallet balances before AI inference; hashes citizen reporter numbers with salted SHA-256 (`zw_usr_...`).
3. **Gate 1A & 1B — Deterministic Scam & Supply-Chain Forensics (`<10ms`)**
   - **Scams:** Official Econet/EcoCash shortcodes (`151`, `114`, `111`) vs personal `+263` SIM Cash-In spoofing, disguised `*151*` USSD debit strings, lookalike domains, and Shona/Ndebele social-engineering markers.
   - **Products:** GS1 Modulo-10 EAN-13 barcode verification, manufacturer batch-code regexes, wholesale floor-price checks, MCAZ banned-chemical (`hydroquinone`, `mercury`) & unauthorized `"MCAZ Approved"` stamp checks, and **Multi-City Hologram Scan-Velocity** clone detection.
4. **Gate 2 — Cassava AI `CAIMEx` Sovereign Router**
   - OpenAI-compatible multi-model routing (`cassava/llama-3.1-8b-instruct` & `cassava/nemotron-70b-instruct`) generating trilingual citizen guidance (**English**, **ChiShona**, **IsiNdebele**) with offline-resilient HICC failsafe.
5. **Gate 3 — Anti-Sabotage Crowd Credibility & Omni-Channel Inclusion**
   - Stateful zero-rated `*151*9#` USSD feature-phone dialer, `+263` WhatsApp forward-to-verify bot, logarithmic multi-reporter clustering (`CPC`, `MCAZ`, `SAZ`, `Econet Fraud Ops`), 5-slide interactive stage deck (`/deck`), and team war-room (`/warroom`).

---

## Quick Start (Local PHP or Vercel Serverless)

```bash
chmod +x run.sh
./run.sh
# Runs on http://127.0.0.1:8090
```

### Run End-to-End Security & API Verification Suite

```bash
python3 tests/verify_exornet.py
```

### Vercel Deployment (`idevmight.mphathisi.com`)

Configured natively via `vercel.json` (`vercel-php@0.9.0`) with stateless HMAC `HttpOnly` cookies and automatic `/tmp/exornet_zw.sqlite` storage on serverless containers.
