<?php
/**
 * php/monitor_lib.php - data for the monitoring dashboard (handout section 13).
 * READ-ONLY: this file only runs SELECT on the log tables.
 */
declare(strict_types=1);

function monitor_filters(): array
{
    $date = fn($k) => (isset($_GET[$k]) && is_string($_GET[$k]) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET[$k])) ? $_GET[$k] : '';
    $type = (isset($_GET['type']) && is_string($_GET['type']) && in_array($_GET['type'], EVENT_TYPES, true)) ? $_GET['type'] : '';
    return [
        'from' => $date('from'), 'to' => $date('to'), 'type' => $type,
        'user' => is_string($_GET['user'] ?? null) ? mb_substr(trim($_GET['user']), 0, 60) : '',
        'ip'   => is_string($_GET['ip'] ?? null)   ? mb_substr(trim($_GET['ip']), 0, 45)  : '',
    ];
}

function monitor_data(array $f): array
{
    $today = date('Y-m-d 00:00:00');
    $count = fn(string $types) => (int)q_val("SELECT COUNT(*) FROM activity_log WHERE event_type IN ($types) AND created_at >= ?", [$today]);

    $cards = [
        'success'    => $count("'LOGIN_SUCCESS'"),
        'failed'     => $count("'LOGIN_FAILED'"),
        'locked_now' => (int)q_val('SELECT COUNT(*) FROM login_state WHERE locked_until > ?', [time()]),
        'ips_now'    => (int)q_val('SELECT COUNT(*) FROM ip_blocks WHERE blocked_until > ?', [time()]),
        'otp_sent'   => $count("'OTP_SENT'"),
        'otp_failed' => $count("'OTP_FAILED'"),
        'alerts'     => $count("'ALERT_EMAIL_SENT'"),
    ];

    // failed log-ins per hour, last 24 hours
    $hours = [];
    for ($i = 23; $i >= 0; $i--) {
        $hours[date('Y-m-d H', time() - $i * 3600)] = 0;
    }
    foreach (q_all("SELECT created_at FROM activity_log WHERE event_type = 'LOGIN_FAILED' AND created_at >= ?", [now_str(time() - 86400)]) as $r) {
        $k = substr($r['created_at'], 0, 13);
        if (isset($hours[$k])) {
            $hours[$k]++;
        }
    }
    $hourly = ['labels' => [], 'values' => []];
    foreach ($hours as $k => $n) {
        $hourly['labels'][] = substr($k, 11) . ':00';
        $hourly['values'][] = $n;
    }

    // top 5 IPs
    $top = [];
    foreach (q_all("SELECT ip_address, COUNT(*) AS n FROM activity_log WHERE event_type = 'LOGIN_FAILED' AND created_at >= ?
                    GROUP BY ip_address ORDER BY n DESC LIMIT 5", [now_str(time() - 86400)]) as $r) {
        $blocked = (int)q_val('SELECT COUNT(*) FROM ip_blocks WHERE ip = ? AND blocked_until > ?', [$r['ip_address'], time()]) > 0;
        $top[] = ['ip' => $r['ip_address'], 'failures' => (int)$r['n'], 'blocked' => $blocked];
    }

    // flags written by scripts/monitor.php
    $flags = q_all('SELECT severity, pattern_name, target, details FROM security_flags ORDER BY id DESC LIMIT 10');

    // latest 50 events with filters
    $where = []; $p = [];
    if ($f['from'] !== '') { $where[] = 'created_at >= ?'; $p[] = $f['from'] . ' 00:00:00'; }
    if ($f['to'] !== '')   { $where[] = 'created_at <= ?'; $p[] = $f['to'] . ' 23:59:59'; }
    if ($f['type'] !== '') { $where[] = 'event_type = ?';  $p[] = $f['type']; }
    if ($f['user'] !== '') { $where[] = 'username_typed LIKE ?'; $p[] = '%' . addcslashes($f['user'], '%_\\') . '%'; }
    if ($f['ip'] !== '')   { $where[] = 'ip_address LIKE ?';     $p[] = '%' . addcslashes($f['ip'], '%_\\') . '%'; }
    $sql = 'SELECT created_at, event_type, username_typed, ip_address, user_agent FROM activity_log'
         . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY id DESC LIMIT 50';
    $events = q_all($sql, $p);

    return ['cards' => $cards, 'hourly' => $hourly, 'top_ips' => $top, 'flags' => $flags, 'events' => $events];
}
