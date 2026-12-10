# Development Journal (Appendix C)

**Student:** Jed Mendoza (`2023-0612`)  
**Project:** Derma Skin Screening Portal  
**Seed Parameters:** `D1 = 1`, `D2 = 2`

---

### Week 1 (November 16 – November 22, 2026): Project Proposal, Seed Calculation, and Database Design
- **Work Completed:**
  - Selected the domain system (**Derma Skin Screening Portal**) and drafted the System Proposal (Appendix A) outlining personal vs. dermatological screening fields.
  - Calculated personal seed parameters from Student No. `2023-0612` (`D1 = 1`, `D2 = 2`): username length `7–18`, password minimum `10`, name max `22`, lockout tiers, 5-minute OTP expiry, 6-minute idle timeout, IP block threshold `10`, and security questions `Q3`, `Q6`, `Q8`.
  - Designed `database/schema.sql` with 10 normalized tables (`users`, `security_answers`, `otps`, `password_history`, `activity_log`, `login_state`, `ip_failures`, `ip_blocks`, `security_flags`, `screenings`) and `database/grants.sql` defining the least-privilege `derma_app` database user (`SELECT`/`INSERT` only on `activity_log` and `security_flags`).
  - Configured external secret storage (`C:\xampp\derma_config\config.php`) outside the XAMPP web root and created `config.sample.php` plus `.gitignore`.
- **Challenges & Resolutions:**
  - Ensured `config.php` and `logs/error.log` stayed outside `htdocs` so neither Apache nor Git could ever expose DB passwords, SMTP App Passwords, or the AES-256-GCM encryption key.

---

### Week 2 (November 23 – November 29, 2026): Core Registration, Server-Side Validation, Crypto, and Admin Setup
- **Work Completed:**
  - Built `php/bootstrap.php`, `php/db.php` (prepared statements with `ATTR_EMULATE_PREPARES = false`), `php/seed.php`, `php/crypto.php` (`bcrypt` cost 12 and `AES-256-GCM`), and `php/security.php` (CSRF tokens, escaping `e()`, CAPTCHA verification, append-only `log_event()`).
  - Implemented all core and dermatology system field validations in `php/validation.php` and mirrored them in `js/validate.js` and `js/password-meter.js` (including live `username_check.php` availability lookup and auto-calculated age).
  - Created `register.php`, `privacy.php`, `captcha.php`, and CLI admin provisioning script `scripts/create_admin.php`.
  - Initialized the database on November 27, 2026 and created the first admin and baseline test accounts (`2023-0001` and `2023-0612`).
- **Challenges & Resolutions:**
  - Fixed edge cases in multi-word Title Case validation for Filipino names and addresses (`validate_person_name()` and `validate_place()`) and verified Roman numeral extension handling (`I`–`X`).

---

### Week 3 (November 30 – December 6, 2026): OTP Verification, Brute-Force Throttling, and Password Recovery
- **Work Completed:**
  - Integrated PHPMailer SMTP TLS (`php/mailer.php`) and built `php/otp.php` + `verify.php` supporting single-use 6-digit hashed OTPs across `register`, `login`, and `reset` flows with 60-second resend cooldown and 3-attempt cancellation.
  - Implemented `php/throttle.php`, `login.php`, `forgot.php`, and `change_password.php` with progressive account lockouts, IP blocking, uniform error messaging (preventing username enumeration), `dummy_hash()` timing equalization, alert emails, and 3-password reuse prevention (`password_history`).
  - Conducted live end-to-end testing on December 1, 2026 (`Jedy2000`): registration OTP, Tier 1 lockout (`61s`) + alert email, Forgot Password OTP reset, password change alert, and login success.
- **Challenges & Resolutions:**
  - Confirmed that mistyped CAPTCHAs log `CAPTCHA_FAILED` without incrementing `login_state` failure counters so bots cannot lock out legitimate accounts via CAPTCHA failures alone.

---

### Week 4 (December 7 – December 10, 2026): DermaSearch Portal, Auto-Logout, Monitoring Dashboard, and Final Packaging
- **Work Completed:**
  - Built the authenticated user portal (`dashboard.php`), `php/derma_library.php` (34 indexed dermatological conditions with relevance ranking and typo suggestions), `derma_search.php`, and `js/derma-search.js`, plus skin screening submission & history display.
  - Added the modular `auto_logout/` session timer (`session_timer.php`, `auto_logout.js`, `keepalive.php`) with countdown badge, warning banner, and automatic server-side termination.
  - Completed `monitor.php`, `monitor_data.php`, `php/monitor_lib.php`, `js/monitor.js` (Chart.js hourly failures, top IPs, live cards, filtered event log), and CLI `scripts/monitor.php` for 4 attack detection patterns.
  - Conducted full security & Threat Model testing on December 9–10, 2026 (lockouts, reset flow, `ADMIN` credentials, simulated brute-force IP block & OTP guessing detection via `scripts/monitor.php`), exported `database/derma_ia_dump.sql`, finalized all documentation (Word `.docx` & Markdown), and organized Git commit history.
- **Challenges & Resolutions:**
  - Updated `login.php` username pre-check so the `ADMIN` account (`ADMIN` / `Admin_123`) authenticates cleanly via prepared statements without relaxing registration's seeded `7`–`18` username length rule.
