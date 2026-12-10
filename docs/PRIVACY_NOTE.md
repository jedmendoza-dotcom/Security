# Privacy Note (Republic Act No. 10173 — Data Privacy Act of 2012)

**System:** Derma Skin Screening Portal (`2023-0612`)  
**Data Controller / System Owner:** Jed Mendoza (`mendozajedy9@gmail.com`)

Under the Philippine **Data Privacy Act of 2012 (RA 10173)**, data collected by the portal is classified into **Personal Information** (Sec. 3(g)) and **Sensitive Personal Information** (Sec. 3(l), which covers health information, age/birthdate, government/school-issued identifiers, and privileged records), alongside **System Security & Consent Logs**.

## 1. Field Classification, Purpose, and Protection

| Field(s) | RA 10173 Classification | Why It Is Needed | How It Is Protected |
|---|---|---|---|
| **First Name, Middle Name, Family Name, Name Extension** | Personal Information (Sec. 3(g)) | Identifies the patient/account holder accurately during account verification, emails, and skin screening reviews. | Stored in MariaDB; escaped on output with `e()` (`htmlspecialchars`); accessible only to the authenticated owner. |
| **Address (Purok/Street, Barangay, Municipality/City, Province, Country, ZIP Code)** | Personal Information (Sec. 3(g)) | Provides geographic/environmental context for dermatology reviewers (e.g., regional climate or local clinic referrals). | Stored server-side; accessible only through authenticated session controls. |
| **Email Address** | Personal Information (Sec. 3(g)) | Delivers 6-digit verification, login, and password-reset OTPs as well as brute-force and password-change security alerts. | Validated, normalized lowercase, masked on `verify.php`, and used exclusively for transactional security emails. |
| **Username** | Personal Information (Sec. 3(g)) | Serves as the user's login identifier and audit reference. | Protected against enumeration (`Invalid username or password.`) and SQL injection via prepared statements. |
| **Password** | Authentication Secret (linked to Personal Information) | Authenticates the user before issuing a login OTP. | Never stored in plaintext; hashed with one-way `bcrypt` (`cost = 12`) and checked against the last 3 `password_history` hashes. |
| **Security Answers (`Q3`, `Q6`, `Q8`)** | Personal Information / Recovery Secrets | Supports account verification during account recovery. | Normalized (`trim` + lowercase) and hashed one-way with `bcrypt` (`cost = 12`). |
| **ID Number (`xxxx-xxxx`)** | Sensitive Personal Information (Sec. 3(l)(3) — unique identifier issued by an institution) | Uniquely identifies the student/patient record and prevents duplicate registrations. | Primary key queried only through prepared statements; excluded from passwords (`password_check`). |
| **Birthdate & Calculated Age** | Sensitive Personal Information (Sec. 3(l)(1)) | Enforces the mandatory minimum age policy (18+ years old) to consent to health screening submission. | Age is computed server-side from birthdate (`validate_birthdate()`); never trusted from client input. |
| **Contact Number (`09xxxxxxxxx`)** | Personal / Protected Contact Information | Enables an authorized clinical reviewer to contact the patient for urgent skin screening follow-ups. | Encrypted at rest using **AES-256-GCM** (`contact_enc`) with a random 12-byte IV and authentication tag; `enc_key` is stored outside the web root; decrypted only for the authenticated owner. |
| **Skin Type, Known Allergies, Last Skin Check-up** | Sensitive Personal Information — Health (Sec. 3(l)(1)) | Provides baseline dermatological context so screening submissions are evaluated safely (e.g., avoiding allergen triggers). | Strictly validated (`SKIN_TYPES`, date/character allowlists) and viewable only by the logged-in owner on `dashboard.php`. |
| **Skin Screening Submissions (Description, Itch Level 1–10, Duration)** | Sensitive Personal Information — Health (Sec. 3(l)(1)) | Core purpose of the Derma Skin Screening Portal: records the patient's reported skin concern for review. | Isolated per `id_number`, protected by CSRF tokens and `require_user()`, and escaped via `e()` to block stored XSS. |
| **IP Address, Browser User-Agent, Event Timestamps** | Personal / Technical Security Metadata | Required for brute-force detection, progressive IP blocking, security alert notifications, and forensic audit trails. | Stored in an append-only `activity_log` (`SELECT`/`INSERT` only for `derma_app`) visible solely to authenticated admins on `monitor.php`. |
| **Privacy Consent Timestamp (`consent_at`)** | Compliance Record | Proves explicit, informed consent under RA 10173 prior to account creation (`register.php`). | Recorded automatically on the server (`now_str()`) only when the consent checkbox is checked (`consent = '1'`). |

## 2. Retention and Data Subject Rights
- **Retention:** Account and screening records are retained while the account remains active for the laboratory/screening period. Security audit logs (`activity_log`) are retained in append-only storage for the duration of the academic term for incident review.
- **Data Subject Rights:** In accordance with RA 10173 (Right to be Informed, Right to Access, Right to Rectification, Right to Erasure/Blocking), users may review their stored profile and screenings on `dashboard.php` or request correction/deletion by contacting the system owner (`Jed Mendoza`, `mendozajedy9@gmail.com`), as published on [privacy.php](file:///c:/xampp/htdocs/bruteforce_lab/privacy.php).
