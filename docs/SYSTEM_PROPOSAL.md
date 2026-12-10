# System Proposal (Appendix A)

## 1. Project Identification
- **Project Title:** Derma Skin Screening Portal — Secure Registration, Multi-Factor Authentication, and Security Monitoring System
- **Course:** IT 107 — Information Assurance and Security
- **Proponent:** Jed Mendoza
- **Student Number:** 2023-0612 (`D1 = 1`, `D2 = 2`)
- **Submission Date:** December 10, 2026
- **Repository:** https://github.com/jedmendoza-dotcom/Security

## 2. Background and Problem Statement
Online health screening portals collect both personal identifiers and sensitive health details (such as skin conditions, allergies, and check-up histories). When poorly secured, these portals are vulnerable to brute-force password guessing, credential stuffing, automated bot sign-ups, SQL injection, Cross-Site Scripting (XSS), Cross-Site Request Forgery (CSRF), session hijacking, and database leaks.

This project builds **Derma Skin Screening Portal**, a hardened web application designed around defense-in-depth principles. Every user action—from registration and email OTP verification to skin screening submissions and administrative security monitoring—is validated server-side, logged to an append-only audit trail, and protected against common OWASP and authentication threats.

## 3. Objectives
1. Implement a strict **Registration & Input Validation** pipeline (matching both client-side usability checks and authoritative server-side rules seeded by student number `2023-0612`).
2. Enforce **Two-Factor Authentication (2FA)** via 6-digit email OTPs for account verification, login, and password recovery.
3. Defend against brute-force attacks through **progressive account lockout**, **IP-based failure throttling**, **CAPTCHA verification**, and **username enumeration prevention**.
4. Protect sensitive user data at rest using **bcrypt** (cost 12) one-way hashing for passwords, security answers, and OTPs, and **AES-256-GCM** authenticated encryption for contact numbers.
5. Provide a **read-only Security Monitoring Dashboard** (`monitor.php`) and scheduled **CLI intrusion detection script** (`scripts/monitor.php`) backed by an append-only `activity_log` table and least-privilege database grants (`derma_app`).
6. Deliver domain-specific functionality: **DermaSearch** (a 34-condition dermatology reference search) and a **Skin Screening Submission & History Portal** (`dashboard.php`).

## 4. Target Users and Roles
- **Standard User (`role = 'user'`):** Registers with personal, address, account, security-question, and skin-profile details; verifies account via email OTP; logs in with password + CAPTCHA + OTP; searches dermatology topics via DermaSearch; and submits/views personal skin screenings.
- **Security Administrator (`role = 'admin'`):** Provisioned exclusively via CLI (`scripts/create_admin.php`), never through public registration. Authenticates with password + CAPTCHA + email OTP and accesses the read-only Security Monitoring Dashboard (`monitor.php`) to inspect live metrics, hourly attack charts, top failing IPs, automated security flags, and filtered audit logs.

## 5. System Architecture and Technology Stack
- **Backend:** PHP 8.2 (strict types, PDO prepared statements with `ATTR_EMULATE_PREPARES = false`)
- **Database:** MariaDB / MySQL (`derma_ia` database with 10 tables and dedicated least-privilege account `derma_app`)
- **Email / OTP Delivery:** PHPMailer over authenticated SMTP TLS
- **Frontend:** Vanilla HTML5, CSS3, JavaScript (`validate.js`, `password-meter.js`, `derma-search.js`, `monitor.js`, `auto_logout.js`, `chart.umd.js`)
- **Security Controls:** Externalized config (`C:\xampp\derma_config\config.php`), GD image CAPTCHA, CSRF tokens, HTTP security headers (`X-Frame-Options: DENY`, `X-Content-Type-Options: nosniff`), hardened session cookies (`HttpOnly`, `SameSite=Lax`, strict mode), and automatic session timeout.

## 6. Approval and Signatures

| Role | Name | Signature | Date |
|---|---|---|---|
| **Student / Proponent** | Jed Mendoza (`2023-0612`) | _________________________ | December 10, 2026 |
| **Course Instructor** | _________________________ | _________________________ | ___________________ |
