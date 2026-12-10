<?php
/**
 * auto_logout/session_timer.php - separated server-side auto-logout module.
 * Enforces the 1-minute (configurable) session countdown across the dashboard and all pages.
 */
declare(strict_types=1);

/** Load a configuration value from auto_logout/config.php. */
function auto_logout_config(?string $key = null, $default = null)
{
    static $cfg = null;
    if ($cfg === null) {
        $cfg = require __DIR__ . '/config.php';
    }
    if ($key === null) {
        return $cfg;
    }
    return $cfg[$key] ?? $default;
}

/** Configured session timeout in seconds (minimum 60 seconds). */
function auto_logout_timeout_seconds(): int
{
    return max(60, (int)auto_logout_config('timeout_seconds', 60));
}

/** Warning threshold in seconds before automatic logout. */
function auto_logout_warning_seconds(): int
{
    $warn = max(1, (int)auto_logout_config('warning_seconds', 15));
    return min($warn, auto_logout_timeout_seconds() - 1);
}

/** Urgent alert threshold in seconds before automatic logout (e.g., 5 seconds left). */
function auto_logout_alert_seconds(): int
{
    $alert = max(1, (int)auto_logout_config('alert_seconds', 5));
    return min($alert, auto_logout_warning_seconds());
}

/** Initialize the auto-logout countdown when a user logs in. */
function auto_logout_start(): void
{
    $now = time();
    $_SESSION['auto_logout_started_at'] = $now;
    $_SESSION['auto_logout_expires_at'] = $now + auto_logout_timeout_seconds();
    $_SESSION['last_activity'] = $now;
}

/** Extend the session countdown when the user explicitly clicks "Stay logged in". */
function auto_logout_refresh(): void
{
    $now = time();
    $_SESSION['auto_logout_expires_at'] = $now + auto_logout_timeout_seconds();
    $_SESSION['last_activity'] = $now;
}

/** Seconds remaining before the current logged-in session expires. */
function auto_logout_remaining(): int
{
    if (!isset($_SESSION['auto_logout_expires_at'])) {
        $base = (int)($_SESSION['last_activity'] ?? time());
        $_SESSION['auto_logout_expires_at'] = $base + auto_logout_timeout_seconds();
    }
    return max(0, (int)$_SESSION['auto_logout_expires_at'] - time());
}

/** Whether the current user's auto-logout timer (or seed idle timeout) has expired. */
function auto_logout_is_expired(): bool
{
    if (auto_logout_remaining() <= 0) {
        return true;
    }
    if (function_exists('seed')) {
        $idleMax = seed()['idle_minutes'] * 60;
        if (time() - (int)($_SESSION['last_activity'] ?? time()) > $idleMax) {
            return true;
        }
    }
    return false;
}

/** Destroy the session, log the automatic logout event, and store the login-page alert. */
function auto_logout_terminate(?array $user = null): void
{
    if ($user) {
        log_event('LOGOUT', $user['username'], $user['id_number'], 'Auto-logged out (session time expired)');
    }
    logout_user();
    start_secure_session();
    flash((string)auto_logout_config('expired_message', 'You were automatically logged out. Please log in again.'), 'error');
    send_no_cache_headers();
}

/** Enforce expiration on protected pages (dashboard, monitor, etc.) and redirect to login. */
function auto_logout_enforce(array $user): void
{
    if (auto_logout_is_expired()) {
        auto_logout_terminate($user);
        redirect('login.php');
    }
}

/** Clean up an already-expired session when visiting a public page such as index.php. */
function auto_logout_check_public(): void
{
    $user = current_user();
    if ($user && auto_logout_is_expired()) {
        auto_logout_terminate($user);
    }
}

/** Handle POST logout requests triggered by the client auto-logout script. */
function auto_logout_handle_post(?array $user): void
{
    auto_logout_terminate($user);
    http_response_code(204);
    exit;
}

/** HTML data attributes placed on <body> for auto_logout/auto_logout.js. */
function auto_logout_body_attrs(): string
{
    return ' data-auto-logout-remaining="' . auto_logout_remaining() . '"'
         . ' data-auto-logout-timeout="' . auto_logout_timeout_seconds() . '"'
         . ' data-auto-logout-warn="' . auto_logout_warning_seconds() . '"'
         . ' data-auto-logout-alert="' . auto_logout_alert_seconds() . '"'
         . ' data-csrf="' . e(csrf_token()) . '"';
}

/** Header countdown badge HTML shown to logged-in users. */
function auto_logout_badge_html(): string
{
    $rem = auto_logout_remaining();
    $mm  = str_pad((string)intdiv($rem, 60), 2, '0', STR_PAD_LEFT);
    $ss  = str_pad((string)($rem % 60), 2, '0', STR_PAD_LEFT);
    $warnCls = $rem <= auto_logout_warning_seconds() ? ' session-timer-warn' : '';
    return '<span id="autoLogoutBadge" class="session-timer' . $warnCls . '" aria-live="polite">Auto logout: ' . $mm . ':' . $ss . '</span>';
}

/** Script tag for the separated auto-logout client script. */
function auto_logout_script_tag(): string
{
    $v = @filemtime(__DIR__ . '/auto_logout.js') ?: '1';
    return '<script src="auto_logout/auto_logout.js?v=' . $v . '"></script>';
}
