<?php
/**
 * php/auth.php - sessions, who is logged in, and page protection.
 */
declare(strict_types=1);

function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_name('DERMASESSID');
    session_set_cookie_params([
        'lifetime' => 0, 'path' => '/', 'secure' => $https,
        'httponly' => true,           // JavaScript cannot read the cookie
        'samesite' => 'Lax',          // the cookie is not sent on cross-site POSTs
    ]);
    session_start();
}

function send_no_cache_headers(): void
{
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('Expires: 0');
}

function find_user_by_username(string $typed): ?array
{
    return q_one('SELECT * FROM users WHERE username = ?', [$typed]);   // collation is case-insensitive
}

function find_user_by_email(string $email): ?array
{
    return q_one('SELECT * FROM users WHERE email = ?', [strtolower($email)]);
}

function find_user_by_id(string $idNumber): ?array
{
    return q_one('SELECT * FROM users WHERE id_number = ?', [$idNumber]);
}

function role_home(string $role): string
{
    return $role === 'admin' ? 'monitor.php' : 'dashboard.php';
}

function current_user(): ?array
{
    $id = $_SESSION['user_id'] ?? null;
    if (!is_string($id) || $id === '') {
        return null;
    }
    $u = find_user_by_id($id);
    if (!$u || $u['status'] !== 'active') {
        return null;
    }
    unset($u['password_hash']);
    return $u;
}

/** Called ONLY after password AND OTP are both correct. */
function login_user(array $user): void
{
    session_regenerate_id(true);          // new session ID: stops session fixation (protection 6)
    $_SESSION = [];                       // forget every step of the log-in flow
    $_SESSION['user_id'] = $user['id_number'];
    auto_logout_start();
}

/** Destroys the session on the server AND removes the cookie. */
function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', ['expires' => time() - 42000, 'path' => $p['path'],
                  'secure' => $p['secure'], 'httponly' => true, 'samesite' => 'Lax']);
    }
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
}

/**
 * Every protected page starts with this.
 *   require_user()           -> any logged-in user
 *   require_user(['admin'])  -> admins only; others see "Access denied" and ADMIN_ACCESS_DENIED is logged
 * The page is checked on the SERVER, so the Back button after log-out cannot show it (no-cache + no session).
 */
function require_user(array $roles = []): array
{
    send_no_cache_headers();

    $user = current_user();
    if (!$user) {
        redirect('login.php');
    }

    auto_logout_enforce($user);

    if ($roles && !in_array($user['role'], $roles, true)) {
        log_event('ADMIN_ACCESS_DENIED', $user['username'], $user['id_number'], 'Tried: ' . basename((string)($_SERVER['SCRIPT_NAME'] ?? '')));
        http_response_code(403);
        page_start('Access denied', 'denied', 'bg-login');
        echo '<div class="card"><h1>Access denied</h1><p>You do not have permission to open this page.</p></div>';
        page_end();
        exit;
    }
    return $user;
}

/**
 * For the dashboard's JSON endpoint: admin only, returns NOTHING otherwise.
 * It does NOT refresh last_activity, or the 60-second auto-refresh would keep the session alive forever.
 */
function require_admin_json(): array
{
    send_no_cache_headers();
    $user = current_user();
    if (!$user || $user['role'] !== 'admin' || auto_logout_is_expired()) {
        http_response_code(403);
        exit;
    }
    return $user;
}
