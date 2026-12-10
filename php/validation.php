<?php
/**
 * php/validation.php - every validation rule, checked on the SERVER.
 * js/validate.js repeats the same rules only to be friendly; the browser can be bypassed.
 * Each validate_* function returns an error message, or null when the value is fine.
 */
declare(strict_types=1);

const NAME_EXTENSIONS  = ['Jr.', 'Sr.'];
const ROMAN_EXTENSIONS = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X'];
const SKIN_TYPES       = ['Normal', 'Dry', 'Oily', 'Combination', 'Sensitive'];
const DURATIONS        = ['Less than a week', '1-4 weeks', '1-3 months', 'More than 3 months'];
const COMMON_PASSWORDS = ['password', 'password1', 'password123', 'p@ssw0rd', '12345678', '123456789', 'qwerty123',
                          'qwertyuiop', 'admin123', 'letmein1', 'welcome1', 'iloveyou1', 'student123', 'abc12345'];

// ---- names (4.5) ----
function validate_person_name(string $v, string $label, bool $required, int $max): ?string
{
    if ($v === '') {
        return $required ? "$label is required." : null;
    }
    if (mb_strlen($v) < 2)    return "$label must be at least 2 characters.";
    if (mb_strlen($v) > $max) return "$label must be at most $max characters.";
    if (str_contains($v, '  '))             return 'Double space is not allowed.';
    if (preg_match('/\d/u', $v))            return "Numbers are not allowed in $label.";
    if (preg_match('/[^\p{L} ]/u', $v))     return "Special characters are not allowed in $label.";
    if (preg_match('/(\p{L})\1\1/iu', $v))  return 'Three consecutive identical letters are not allowed.';
    if (mb_strtoupper($v) === $v)           return 'Do not use all capital letters.';

    foreach (explode(' ', $v) as $i => $word) {
        if (!preg_match('/^\p{Lu}/u', $word)) {
            return $i === 0 ? 'First letter of your name must be capital.' : 'First letter of each word must be capital.';
        }
        if (preg_match('/\p{Lu}/u', mb_substr($word, 1))) {
            return 'Only the first letter of each word may be capital.';
        }
    }
    return null;
}

/** Dropdown Jr. / Sr. / Other (typed Roman numeral). Returns [value|null, error|null]. */
function validate_name_extension(string $choice, string $other): array
{
    if ($choice === '') {
        return [null, null];
    }
    if (in_array($choice, NAME_EXTENSIONS, true)) {
        return [$choice, null];
    }
    if ($choice === 'Other') {
        if (!in_array($other, ROMAN_EXTENSIONS, true)) {
            return [null, 'Name Extension must be a Roman numeral from I to X.'];
        }
        return [$other, null];            // saved exactly as typed, NOT added to any list
    }
    return [null, 'Please select a valid name extension.'];
}

// ---- ID, e-mail, birthdate (4.4, 4.6, 4.8) ----
function validate_id_number(string $v): ?string
{
    if ($v === '') return 'ID Number is required.';
    return preg_match('/^\d{4}-\d{4}$/', $v) ? null : 'ID Number must follow the format xxxx-xxxx.';
}

function validate_email(string $v): ?string
{
    if ($v === '')                  return 'Email is required.';
    if (preg_match('/\s/', $v))     return 'Email must not contain spaces.';
    if (strlen($v) > 100)           return 'Email must be at most 100 characters.';
    if (!filter_var($v, FILTER_VALIDATE_EMAIL)) return 'Please enter a valid email address.';
    return null;
}

function age_from(string $iso): int
{
    return (new DateTime($iso))->diff(new DateTime('today'))->y;
}

/** Returns [age|null, error|null]. The server calculates the age itself. */
function validate_birthdate(string $v): array
{
    if ($v === '') return [null, 'Birthdate is required.'];
    $d = DateTime::createFromFormat('Y-m-d', $v);
    if (!$d || $d->format('Y-m-d') !== $v) return [null, 'Birthdate is not a valid date.'];
    if ($d > new DateTime('today'))        return [null, 'Birthdate cannot be in the future.'];
    $age = age_from($v);
    if ($age < 18) return [null, 'You must be at least 18 years old to register.'];
    return [$age, null];
}

// ---- address (4.7) ----
function validate_street(string $v): ?string
{
    if ($v === '') return 'Purok / Street is required.';
    if (str_contains($v, '  '))                 return 'Double space is not allowed.';
    if (!preg_match('/^[A-Za-z0-9 ]+$/', $v))   return 'Purok / Street may contain letters, digits and spaces only.';
    if (mb_strlen($v) < 3 || mb_strlen($v) > 50) return 'Purok / Street must be 3 to 50 characters.';
    return null;
}

function validate_place(string $v, string $label): ?string
{
    if ($v === '') return "$label is required.";
    if (str_contains($v, '  '))                  return 'Double space is not allowed.';
    if (!preg_match('/^[\p{L} ]+$/u', $v))       return "$label may contain letters and spaces only.";
    if (mb_strlen($v) < 2 || mb_strlen($v) > 50) return "$label must be 2 to 50 characters.";
    foreach (explode(' ', $v) as $word) {
        if (!preg_match('/^\p{Lu}\p{Ll}*$/u', $word)) {
            return "$label must be in Title Case (for example Cabadbaran City).";
        }
    }
    return null;
}

function validate_zip(string $v): ?string
{
    if ($v === '') return 'ZIP Code is required.';
    return preg_match('/^\d{4}$/', $v) ? null : 'ZIP Code must be exactly 4 digits.';
}

// ---- username and password (4.9) ----
function validate_username(string $v): ?string
{
    $s = seed();
    if ($v === '') return 'Username is required.';
    if (!preg_match('/^[A-Za-z]/', $v))        return 'Username must start with a letter.';
    if (!preg_match('/^[A-Za-z0-9]+$/', $v))   return 'Username may contain letters and digits only.';
    if (strlen($v) < $s['user_min'])           return "Username must be at least {$s['user_min']} characters.";
    if (strlen($v) > $s['user_max'])           return "Username must be at most {$s['user_max']} characters.";
    return null;
}

/**
 * Password strength. My rules (explained in docs/DESIGN_DECISIONS.md):
 *   Weak   = breaks ANY rule below  -> cannot be submitted
 *   Medium = passes every rule
 *   Strong = passes every rule AND is 4+ characters longer than the minimum
 * Returns ['level' => 0|1|2, 'problems' => [messages]]
 */
function password_check(string $pw, string $username = '', string $idNumber = ''): array
{
    $s = seed();
    $len = mb_strlen($pw);
    $p = [];
    if ($len < $s['pass_min']) $p[] = "Password must be at least {$s['pass_min']} characters.";
    if ($len > $s['pass_max']) $p[] = 'Password must be at most 64 characters.';
    if (!preg_match('/[A-Z]/', $pw))        $p[] = 'Password needs an uppercase letter.';
    if (!preg_match('/[a-z]/', $pw))        $p[] = 'Password needs a lowercase letter.';
    if (!preg_match('/\d/', $pw))           $p[] = 'Password needs a number.';
    if (!preg_match('/[^A-Za-z0-9]/', $pw)) $p[] = 'Password needs a special character.';
    if (in_array(strtolower($pw), COMMON_PASSWORDS, true)) $p[] = 'Password is too common.';
    if (strlen($username) >= 3 && stripos($pw, $username) !== false) $p[] = 'Password must not contain your username.';
    if ($idNumber !== '' && str_contains($pw, $idNumber))            $p[] = 'Password must not contain your ID number.';

    $level = $p ? 0 : ($len >= $s['pass_min'] + 4 ? 2 : 1);
    return ['level' => $level, 'problems' => $p];
}

// ---- security answers (section 5) ----
function validate_answer(string $v, string $label = 'Answer'): ?string
{
    if ($v === '') return "$label is required.";
    if (str_contains($v, '  '))                    return 'Double space is not allowed.';
    if (!preg_match('/^[\p{L} ]+$/u', $v))         return "$label may contain letters and spaces only.";
    if (mb_strlen($v) < 2 || mb_strlen($v) > 50)   return "$label must be 2 to 50 characters.";
    return null;
}

// ---- my system fields (Derma Skin portal) ----
function validate_contact(string $v): ?string
{
    if ($v === '') return 'Contact Number is required.';
    return preg_match('/^09\d{9}$/', $v) ? null : 'Contact number must be 11 digits and start with 09.';
}

function validate_skin_type(string $v): ?string
{
    return in_array($v, SKIN_TYPES, true) ? null : 'Please select a valid skin type.';
}

function validate_allergies(string $v): ?string
{
    if ($v === '') return null;                       // optional
    if (mb_strlen($v) > 100) return 'Allergies must be at most 100 characters.';
    return preg_match('/^[A-Za-z, ]+$/', $v) ? null : 'Allergies may contain letters, commas and spaces only.';
}

function validate_checkup(string $v): ?string
{
    if ($v === '') return null;                       // optional
    $d = DateTime::createFromFormat('Y-m-d', $v);
    if (!$d || $d->format('Y-m-d') !== $v || $d > new DateTime('today')) {
        return 'Last check-up must be a valid date that is not in the future.';
    }
    return null;
}
