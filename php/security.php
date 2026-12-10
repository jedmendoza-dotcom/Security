<?php
/**
 * php/security.php - escaping, redirects, flash messages, CSRF (protection 3),
 * CAPTCHA check, and the activity log (protection 9, handout 13.4).
 */
declare(strict_types=1);

const EVENT_TYPES = [
    'REGISTERED', 'ACCOUNT_VERIFIED', 'LOGIN_SUCCESS', 'LOGIN_FAILED', 'OTP_SENT', 'OTP_FAILED',
    'LOCKOUT_TIER_1', 'LOCKOUT_TIER_2', 'LOCKOUT_TIER_3', 'LOCKOUT_TIER_4', 'IP_BLOCKED', 'ALERT_EMAIL_SENT',
    'RESET_REQUESTED', 'PASSWORD_CHANGED', 'CAPTCHA_FAILED', 'CSRF_REJECTED',
    'ADMIN_VIEWED_DASHBOARD', 'ADMIN_ACCESS_DENIED', 'HONEYPOT_TRIGGERED', 'LOGOUT', 'SCREENING_SUBMITTED', 'DERMA_SEARCH',
];

/** Escape EVERYTHING you print (protection 2). */
function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $to): void
{
    header('Location: ' . $to);
    exit;
}

/** REMOTE_ADDR is the real connection. X-Forwarded-For can be faked, so it is ignored. */
function client_ip(): string
{
    return substr((string)($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'), 0, 45);
}

function client_agent(): string
{
    return substr((string)($_SERVER['HTTP_USER_AGENT'] ?? 'unknown'), 0, 255);
}

/** Trimmed text from $_POST (empty string if missing or not text). */
function post_str(string $key): string
{
    return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
}

/** Untrimmed text from $_POST (for passwords). */
function post_raw(string $key): string
{
    return is_string($_POST[$key] ?? null) ? $_POST[$key] : '';
}

// ---- flash messages (shown once on the next page) ----
function flash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'][] = ['m' => $message, 't' => $type];
}

function pull_flash(): array
{
    $all = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $all;
}

// ---- CSRF (protection 3) ----
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

/** Call at the top of EVERY POST handler. */
function csrf_verify(): void
{
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($sent) || $sent === '' || !hash_equals($_SESSION['csrf'] ?? '', $sent)) {
        log_event('CSRF_REJECTED', null, $_SESSION['user_id'] ?? null, 'Request: ' . substr((string)($_SERVER['REQUEST_URI'] ?? ''), 0, 200));
        fail_page('Your form expired or was not valid. Go back, refresh the page and try again.', 400);
    }
}

/** CAPTCHA is checked on the SERVER. The answer is used up, so every attempt gets a new image. */
function captcha_ok(string $typed): bool
{
    $real = (string)($_SESSION['captcha'] ?? '');
    unset($_SESSION['captcha']);
    return $real !== '' && hash_equals(strtolower($real), strtolower(trim($typed)));
}

// ---- activity log: this project only ever INSERTs and SELECTs here (append-only) ----
function log_event(string $type, ?string $usernameTyped = null, ?string $userId = null, string $details = ''): void
{
    try {
        q('INSERT INTO activity_log (event_type, username_typed, user_id, ip_address, user_agent, details, created_at)
           VALUES (?, ?, ?, ?, ?, ?, ?)', [
            substr($type, 0, 40),
            $usernameTyped === null ? null : mb_substr($usernameTyped, 0, 255),   // stored exactly as typed
            $userId,
            client_ip(),
            client_agent(),
            mb_substr($details, 0, 255),
            now_str(),
        ]);
    } catch (Throwable $ex) {
        write_error_log('log_event failed: ' . $ex->getMessage());
    }
}
