# Error Message Mapping

All validation rules below are enforced on the **server** (`php/validation.php` and page handlers) and mirrored on the **client** (`js/validate.js` and `js/password-meter.js`) for immediate user feedback. Seeded parameters use Student No. `2023-0612` (`D1 = 1`, `D2 = 2`):
- Username length: `7` to `18` characters
- Password minimum length: `10` characters (max `64`)
- Name fields maximum length: `22` characters

## 1. Core Registration Fields (`register.php` & `php/validation.php`)

| Field | Validation Rule | Exact Error Message |
|---|---|---|
| **ID Number** | Blank / empty | `ID Number is required.` |
| **ID Number** | Does not match `^\d{4}-\d{4}$` | `ID Number must follow the format xxxx-xxxx.` |
| **ID Number** | Already exists in `users` | `This ID Number is already registered.` |
| **First Name / Middle Name / Family Name** | Blank (when required: First Name, Family Name; Middle Name is optional) | `{Label} is required.` (e.g., `First Name is required.`, `Family Name is required.`) |
| **First / Middle / Family Name** | Fewer than 2 characters | `{Label} must be at least 2 characters.` |
| **First / Middle / Family Name** | More than 22 characters (`20 + D2`) | `{Label} must be at most 22 characters.` |
| **First / Middle / Family Name** | Contains consecutive spaces (`  `) | `Double space is not allowed.` |
| **First / Middle / Family Name** | Contains any digit (`0-9`) | `Numbers are not allowed in {Label}.` |
| **First / Middle / Family Name** | Contains non-letter / special characters | `Special characters are not allowed in {Label}.` |
| **First / Middle / Family Name** | Three identical consecutive letters (e.g. `aaa`) | `Three consecutive identical letters are not allowed.` |
| **First / Middle / Family Name** | All uppercase characters | `Do not use all capital letters.` |
| **First / Middle / Family Name** | First word does not begin with uppercase | `First letter of your name must be capital.` |
| **First / Middle / Family Name** | Subsequent word does not begin with uppercase | `First letter of each word must be capital.` |
| **First / Middle / Family Name** | Uppercase letter appears after index 0 of a word | `Only the first letter of each word may be capital.` |
| **Name Extension** | Choice is `'Other'` and value not in Roman numerals `I`..`X` | `Name Extension must be a Roman numeral from I to X.` |
| **Name Extension** | Dropdown choice not `''`, `'Jr.'`, `'Sr.'`, or `'Other'` | `Please select a valid name extension.` |
| **Birthdate** | Blank / empty | `Birthdate is required.` |
| **Birthdate** | Invalid `Y-m-d` calendar date | `Birthdate is not a valid date.` |
| **Birthdate** | Date is after today | `Birthdate cannot be in the future.` |
| **Birthdate** | Computed server-side age `< 18` | `You must be at least 18 years old to register.` |
| **Purok / Street** | Blank / empty | `Purok / Street is required.` |
| **Purok / Street** | Contains consecutive spaces (`  `) | `Double space is not allowed.` |
| **Purok / Street** | Contains characters other than `A-Z`, `a-z`, `0-9`, space | `Purok / Street may contain letters, digits and spaces only.` |
| **Purok / Street** | Length `< 3` or `> 50` | `Purok / Street must be 3 to 50 characters.` |
| **Barangay / Municipality / City / Province / Country** | Blank / empty | `{Label} is required.` |
| **Barangay / Municipality / City / Province / Country** | Contains consecutive spaces (`  `) | `Double space is not allowed.` |
| **Barangay / Municipality / City / Province / Country** | Contains non-letter / non-space characters | `{Label} may contain letters and spaces only.` |
| **Barangay / Municipality / City / Province / Country** | Length `< 2` or `> 50` | `{Label} must be 2 to 50 characters.` |
| **Barangay / Municipality / City / Province / Country** | Any word not in Title Case | `{Label} must be in Title Case (for example Cabadbaran City).` |
| **ZIP Code** | Blank / empty | `ZIP Code is required.` |
| **ZIP Code** | Does not match `^\d{4}$` | `ZIP Code must be exactly 4 digits.` |
| **Email** | Blank / empty | `Email is required.` |
| **Email** | Contains whitespace | `Email must not contain spaces.` |
| **Email** | Exceeds 100 characters | `Email must be at most 100 characters.` |
| **Email** | Fails `FILTER_VALIDATE_EMAIL` | `Please enter a valid email address.` |
| **Email** | Already exists in `users` | `This email is already registered.` |
| **Username** | Blank / empty | `Username is required.` |
| **Username** | Does not start with an ASCII letter | `Username must start with a letter.` |
| **Username** | Contains non-alphanumeric characters | `Username may contain letters and digits only.` |
| **Username** | Fewer than 7 characters (`6 + (D1 mod 3)`) | `Username must be at least 7 characters.` |
| **Username** | More than 18 characters (`16 + (D2 mod 5)`) | `Username must be at most 18 characters.` |
| **Username** | Already exists in `users` (or live `username_check.php`) | `That username is already taken.` (live check: `Username is available.` when free) |
| **Password** | Fewer than 10 characters (`8 + (D2 mod 4)`) | `Password must be at least 10 characters.` |
| **Password** | Exceeds 64 characters | `Password must be at most 64 characters.` |
| **Password** | Missing uppercase letter (`A-Z`) | `Password needs an uppercase letter.` |
| **Password** | Missing lowercase letter (`a-z`) | `Password needs a lowercase letter.` |
| **Password** | Missing digit (`0-9`) | `Password needs a number.` |
| **Password** | Missing special character | `Password needs a special character.` |
| **Password** | Matches `COMMON_PASSWORDS` list | `Password is too common.` |
| **Password** | Contains username (case-insensitive, `len >= 3`) | `Password must not contain your username.` |
| **Password** | Contains ID number | `Password must not contain your ID number.` |
| **Re-enter Password (Register)** | Does not match `password` | `Passwords do not match.` |
| **Security Answers (`Q3`, `Q6`, `Q8`)** | Blank / empty | `Answer is required.` |
| **Security Answers (`Q3`, `Q6`, `Q8`)** | Contains consecutive spaces (`  `) | `Double space is not allowed.` |
| **Security Answers (`Q3`, `Q6`, `Q8`)** | Contains non-letter / non-space characters | `Answer may contain letters and spaces only.` |
| **Security Answers (`Q3`, `Q6`, `Q8`)** | Length `< 2` or `> 50` | `Answer must be 2 to 50 characters.` |
| **Privacy Consent** | Checkbox not checked (`consent !== '1'`) | `You must agree to the Privacy Notice to register.` |
| **CAPTCHA** | Empty or does not match `$_SESSION['captcha']` | `The characters you typed do not match the image.` |

## 2. System-Specific Fields (Derma Skin Screening Portal)

| Field / Form | Validation Rule | Exact Error Message |
|---|---|---|
| **Contact Number** (`register.php`) | Blank / empty | `Contact Number is required.` |
| **Contact Number** (`register.php`) | Does not match `^09\d{9}$` | `Contact number must be 11 digits and start with 09.` |
| **Skin Type** (`register.php`) | Not in `['Normal','Dry','Oily','Combination','Sensitive']` | `Please select a valid skin type.` |
| **Known Allergies** (`register.php`, optional) | Exceeds 100 characters | `Allergies must be at most 100 characters.` |
| **Known Allergies** (`register.php`, optional) | Contains characters outside `[A-Za-z, ]` | `Allergies may contain letters, commas and spaces only.` |
| **Last Skin Check-up** (`register.php`, optional) | Invalid `Y-m-d` date or future date | `Last check-up must be a valid date that is not in the future.` |
| **Screening Description** (`dashboard.php`) | Length `< 10` or `> 1000` characters | `Describe what you see in 10 to 1000 characters.` |
| **Itch Level** (`dashboard.php`) | Integer `< 1` or `> 10` | `Itch level must be a number from 1 to 10.` |
| **Duration** (`dashboard.php`) | Not in `DURATIONS` list | `Please select how long you have had it.` |

## 3. Authentication, OTP, Password Reset, and Security Flows

| Flow / Page | Condition / Rule | Exact Error Message |
|---|---|---|
| **Log-in** (`login.php`) | Wrong username, non-existent account, or wrong password | `Invalid username or password.` |
| **Log-in / Forgot** | Account-key lockout active (tiers 1–4: 61s, 92s, 124s, 300s) | `Too many failed attempts. Try again in {N} seconds.` |
| **Log-in / Forgot** | IP address blocked (10 failures in 10 min) | `Too many failed attempts from your network. Try again in {N} seconds.` |
| **Log-in / Forgot** | Wrong or empty CAPTCHA | `The characters you typed do not match the image.` |
| **OTP Verify** (`verify.php`) | Code not exactly 6 digits (`^\d{6}$`) | `Enter the 6-digit code.` |
| **OTP Verify** | Wrong 6-digit code (`1` or `2` attempts used) | `The code is incorrect. {N} tries left.` |
| **OTP Verify** | 3rd wrong OTP attempt (`cancelled`) | `Too many wrong tries. This code is cancelled. Ask for a new code.` |
| **OTP Verify** | OTP past 5-minute expiry (`3 + (D2 mod 3)`) | `This code has expired. Ask for a new code.` |
| **OTP Verify** | No active OTP found | `There is no active code. Ask for a new code.` |
| **OTP Resend** (`verify.php`) | Requested within 60-second cooldown | `Please wait {N} seconds before asking for a new code.` |
| **OTP Resend** | Exceeded 3 resends per 15-minute window | `You asked for too many codes. Please try again in a few minutes.` |
| **OTP Resend** | SMTP mail send failure | `We could not send the email. Please try again.` |
| **Forgot Password** (`forgot.php`) | Step 1 blank identifier | `Email or username is required.` |
| **Forgot Password** (`forgot.php`) | Step 1 email not linked to an active account | `No active account found with that email address.` |
| **Forgot Password** (`forgot.php`) | Step 2 email does not match selected username | `No matching email was found for that account.` |
| **Change Password** (`change_password.php`) | Password confirmation mismatch | `Mismatch Password` |
| **Change Password** (`change_password.php`) | Matches any of the last 3 `password_history` hashes | `You cannot reuse a recent password.` |
| **CSRF Check** (`php/security.php`) | Missing or mismatched `csrf` POST token | `Your form expired or was not valid. Go back, refresh the page and try again.` |
| **Admin Access** (`php/auth.php`) | Logged-in standard user accesses `monitor.php` | `You do not have permission to open this page.` |
| **Idle / Auto-Logout** (`auto_logout/config.php`) | Session timer expires before activity/refresh | `You were automatically logged out because your session time ran out. Please log in again.` |
