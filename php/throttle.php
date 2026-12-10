<?php
/**
 * php/throttle.php - progressive lockout (handout 8.3) and IP blocking (protection 5).
 * Everything is stored in the DATABASE, so reloading or clearing cookies changes nothing.
 * The counter is kept per TYPED username, even if that username does not exist,
 * so a real name and a made-up name behave exactly the same (no enumeration).
 */
declare(strict_types=1);

function login_key(string $typed): string
{
    return mb_strtolower(mb_substr(trim($typed), 0, 60));
}

function failure_count(string $key): int
{
    return (int)q_val('SELECT failures FROM login_state WHERE login_key = ?', [$key]);
}

/** Seconds left on the lockout (0 = not locked). */
function lock_remaining(string $key): int
{
    $until = (int)q_val('SELECT locked_until FROM login_state WHERE login_key = ?', [$key]);
    return max(0, $until - time());
}

function clear_failures(string $key): void
{
    q('DELETE FROM login_state WHERE login_key = ?', [$key]);
}

/** A wrong password or wrong security answer. Handles the 3 / 6 / 9 tiers and the alert e-mail. */
function register_failure(string $typed, ?array $user): void
{
    $key = login_key($typed);
    q('INSERT INTO login_state (login_key, failures, locked_until) VALUES (?, 1, 0)
       ON DUPLICATE KEY UPDATE failures = failures + 1', [$key]);
    $n = failure_count($key);

    if ($n % 3 === 0) {                                   // 3, 6, 9 (PDF seeded) + 12+ (5-min cooldown)
        $tier = min(4, intdiv($n, 3));
        $secs = seed()['lock' . $tier];
        q('UPDATE login_state SET locked_until = ? WHERE login_key = ?', [time() + $secs, $key]);
        log_event('LOCKOUT_TIER_' . $tier, $typed, $user['id_number'] ?? null, "failures=$n locked={$secs}s");
        if ($user && $n <= 9) {                           // one alert per tier (1-3), never one per attempt
            send_alert($user, $n);
        }
    }
    ip_register_failure();
}

function send_alert(array $user, int $failures): void
{
    $ok = mail_alert($user, $failures);
    log_event('ALERT_EMAIL_SENT', $user['username'], $user['id_number'], 'failures=' . $failures . ($ok ? '' : ' (e-mail failed)'));
}

// ---- IP blocking ----
function ip_register_failure(): void
{
    $ip = client_ip();
    $s  = seed();
    q('INSERT INTO ip_failures (ip, created_at) VALUES (?, ?)', [$ip, time()]);
    $count = (int)q_val('SELECT COUNT(*) FROM ip_failures WHERE ip = ? AND created_at >= ?',
                        [$ip, time() - $s['ip_window_min'] * 60]);
    if ($count >= $s['ip_threshold'] && ip_block_remaining() === 0) {
        q('REPLACE INTO ip_blocks (ip, blocked_until) VALUES (?, ?)', [$ip, time() + $s['ip_block_min'] * 60]);
        log_event('IP_BLOCKED', null, null, "failures=$count in {$s['ip_window_min']} min");
    }
}

function ip_block_remaining(): int
{
    $until = (int)q_val('SELECT blocked_until FROM ip_blocks WHERE ip = ?', [client_ip()]);
    return max(0, $until - time());
}
