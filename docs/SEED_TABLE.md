# Personal Seed Table (Section 2.2)

- **Name:** Jed Mendoza
- **Student No.:** `2023-0612`
- **D1 / D2:** `D1 = 1`, `D2 = 2`

| Parameter | Formula | Value |
|---|---|---|
| Min username length | `6 + (D1 mod 3)` | `7` |
| Max username length | `16 + (D2 mod 5)` | `18` |
| Min password length | `8 + (D2 mod 4)` | `10` |
| Max length of each name field | `20 + D2` | `22` |
| Failed log-ins before "Forgot Password?" appears | `2 + (D1 mod 2)` | `3` |
| Lockout tier 1 (seconds) | `15 + D1` | `16` |
| Lockout tier 2 (seconds) | `30 + (2 × D1)` | `32` |
| Lockout tier 3 (seconds) | `60 + (4 × D1)` | `64` |
| OTP expiry (minutes) | `3 + (D2 mod 3)` | `5` |
| Idle session timeout (minutes) | `5 + (D1 mod 5)` | `6` |
| IP block threshold (failures in 10 min, any account) | `8 + D2` | `10` |
| Auth question A | `Q[(D2 mod 8) + 1]` | `Q3` — Who was your favorite teacher in high school? |
| Auth question B | `Q[((D2 + 3) mod 8) + 1]` | `Q6` — What was the first song you learned by heart? |
| Auth question C | `Q[((D2 + 5) mod 8) + 1]` | `Q8` — What dish did you cook for the first time? |
