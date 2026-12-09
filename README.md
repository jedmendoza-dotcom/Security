# IT 107 Final Lab - Secure Registration, Authentication and Monitoring System

## Folder structure
```
C:\xampp\derma_config\            <- OUTSIDE the web root (create this folder yourself)
    config.php                    <- real secrets (copy of config.sample.php). NEVER commit.
    logs\error.log                <- PHP/SQL errors go here, never on screen

C:\xampp\htdocs\bruteforce_lab\
    index.php register.php verify.php login.php forgot.php change_password.php
    dashboard.php logout.php privacy.php 404.php
    monitor.php monitor_data.php  <- admin dashboard + its JSON endpoint
    captcha.php username_check.php keepalive.php
    .htaccess  .gitignore  composer.json  config.sample.php
    css/app.css                   <- the only stylesheet
    js/   ui.js validate.js password-meter.js idle.js monitor.js chart.umd.js
    php/  bootstrap.php db.php seed.php crypto.php security.php validation.php
          auth.php throttle.php otp.php mailer.php layout.php monitor_lib.php
    images/  bg-login.jpg bg-register.jpg   <- move your two pictures here
    scripts/ monitor.php create_admin.php   <- command line only, blocked in the browser
    database/ schema.sql grants.sql
    docs/    DESIGN_DECISIONS.md THREAT_MODEL.md PRIVACY_NOTE.md ERROR_MESSAGES.md
```

## Setup (once)
1. Delete the OLD files from your project: Config.php, Login.php, Register.php, AdminLogin.php, Lab_test.php,
   Setup.php, Style.css, Admin_*.php, Layout.php, includes/, assets/ (the old lab code is replaced by this).
2. Copy this folder into `C:\xampp\htdocs\bruteforce_lab\`. Move your two background pictures into `images/`.
3. In phpMyAdmin import `database/schema.sql`. Edit the password in `database/grants.sql`, then run it.
4. Create `C:\xampp\derma_config\`, copy `config.sample.php` there as `config.php`, and fill it in:
   your student number, the DB password from step 3, your Gmail App Password, and an encryption key made with
   `C:\xampp\php\php.exe -r "echo base64_encode(random_bytes(32));"`
5. In the project folder run `composer require phpmailer/phpmailer` (creates vendor/).
6. In `C:\xampp\php\php.ini` make sure `extension=gd` and `extension=openssl` are on (remove the `;`), restart Apache.
7. Create the admin: `C:\xampp\php\php.exe scripts\create_admin.php`
8. Open http://localhost/bruteforce_lab/ and register a user.

## Git (do this BEFORE the first commit)
`.gitignore` is already set. Check with `git status` that config.php and vendor/ do not appear.
If `admin2005` or any password was ever committed in your OLD history, ask your instructor how to start clean.

## Which file does what (for your demo explanation)
| Handout part | File |
|---|---|
| Seed numbers | php/seed.php |
| Registration rules (server) / (browser) | php/validation.php / js/validate.js |
| OTP | php/otp.php, verify.php |
| Lockout tiers + IP block | php/throttle.php, login.php |
| Forgot / Change Password | forgot.php, change_password.php |
| CSRF, escaping, activity log | php/security.php |
| Sessions, idle timeout, Access denied | php/auth.php, js/idle.js |
| Encryption / hashing | php/crypto.php |
| Dashboard / script | monitor.php, monitor_data.php, scripts/monitor.php |

## Run the monitoring script
`C:\xampp\php\php.exe scripts\monitor.php`
"# Security" 
