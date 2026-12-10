<?php
/**
 * scripts/monitor.php - monitoring script (handout section 14).
 * Run from the command line:   C:\xampp\php\php.exe scripts\monitor.php
 * Reads the last 24 hours of the activity log, finds 4 attack patterns,
 * writes flags to security_flags (no duplicate per pattern + target + day) and prints a report.
 */
declare(strict_types=1);
require __DIR__ . '/../php/bootstrap.php';

if (!IS_CLI) {                              // not reachable from the browser
    http_response_code(404);
    echo 'Page Not Found';
    exit;
}

$s      = seed();
$events = q_all('SELECT event_type, username_typed, user_id, ip_address, created_at FROM activity_log
                 WHERE created_at >= ? ORDER BY created_at', [now_str(time() - 86400)]);

$findings = [];   // each: [severity, pattern, target, details]

// 1. IP over threshold: one IP with failures >= seeded threshold, across any usernames
$byIp = [];
foreach ($events as $ev) {
    if ($ev['event_type'] === 'LOGIN_FAILED') {
        $byIp[$ev['ip_address']]['n'] = ($byIp[$ev['ip_address']]['n'] ?? 0) + 1;
        $byIp[$ev['ip_address']]['names'][mb_strtolower((string)$ev['username_typed'])] = true;
    }
}
foreach ($byIp as $ip => $d) {
    if ($d['n'] >= $s['ip_threshold']) {
        $findings[] = ['HIGH', 'IP over threshold', (string)$ip, $d['n'] . ' failures, ' . count($d['names']) . ' usernames'];
    }
}

// 2. Account targeted: one username with failures from 3 or more different IPs
$byUser = [];
foreach ($events as $ev) {
    if ($ev['event_type'] === 'LOGIN_FAILED') {
        $byUser[mb_strtolower((string)$ev['username_typed'])][$ev['ip_address']] = true;
    }
}
foreach ($byUser as $name => $ips) {
    if ($name !== '' && count($ips) >= 3) {
        $findings[] = ['MED', 'Account targeted', (string)$name, 'failures from ' . count($ips) . ' IPs'];
    }
}

// 3. OTP guessing: 5 or more OTP_FAILED for one account within 10 minutes
$otp = [];
foreach ($events as $ev) {
    if ($ev['event_type'] === 'OTP_FAILED') {
        $otp[(string)($ev['username_typed'] ?? $ev['user_id'])][] = strtotime($ev['created_at']);
    }
}
foreach ($otp as $name => $times) {
    sort($times);
    for ($i = 0; $i + 4 < count($times); $i++) {
        if ($times[$i + 4] - $times[$i] <= 600) {
            $findings[] = ['MED', 'OTP guessing', (string)$name, '5 wrong OTPs in 10 min'];
            break;
        }
    }
}

// 4. Off-hours log-in: LOGIN_SUCCESS between 12:00 AM and 5:00 AM Philippine time
foreach ($events as $ev) {
    if ($ev['event_type'] === 'LOGIN_SUCCESS' && (int)date('G', strtotime($ev['created_at'])) < 5) {
        $findings[] = ['MED', 'Off-hours log-in', (string)$ev['username_typed'], 'log-in at ' . substr($ev['created_at'], 11, 5)];
    }
}

// write flags, skipping duplicates
$new = 0; $old = 0;
foreach ($findings as [$sev, $pattern, $target, $details]) {
    $st = q('INSERT IGNORE INTO security_flags (pattern_name, target, severity, details, flag_date, created_at)
             VALUES (?, ?, ?, ?, ?, ?)', [$pattern, mb_substr($target, 0, 100), $sev, $details, date('Y-m-d'), now_str()]);
    $st->rowCount() > 0 ? $new++ : $old++;
}

echo 'IT 107 Monitoring Report - ' . date('Y-m-d H:i') . " PHT\n";
echo 'Scanned: ' . number_format(count($events)) . " events (last 24 hours)\n\n";
foreach ($findings as [$sev, $pattern, $target, $details]) {
    printf("[%-4s] %-18s %s  %s\n", $sev, $pattern, $target, $details);
}
echo "\nNew flags written: $new   Already flagged today: $old\n";
