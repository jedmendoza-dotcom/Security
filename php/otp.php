<?php
/**
 * php/otp.php - one-time passwords (handout section 6).
 * 6 digits from random_int(); stored HASHED with purpose, expiry and attempt counter;
 * 3 wrong tries cancel it; single use; a new code cancels the old one;
 * resend: 60 s cool-down and at most 3 resends per 15 minutes.
 */
declare(strict_types=1);

const OTP_MAX_ATTEMPTS  = 3;
const OTP_COOLDOWN_SEC  = 60;
const OTP_RESEND_LIMIT  = 3;
const OTP_RESEND_WINDOW = 15 * 60;

const OTP_PURPOSES = [
    'register' => ['subject' => 'Verify your account', 'title' => 'Verify your account'],
    'login'    => ['subject' => 'Your log-in code',    'title' => 'Log-in code'],
    'reset'    => ['subject' => 'Password reset code', 'title' => 'Password reset code'],
];

/** Creates a new OTP and cancels the old one. Returns the plain code (only to e-mail it; never stored). */
function otp_issue(string $idNumber, string $purpose): array
{
    $code = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    q("UPDATE otps SET status = 'cancelled' WHERE id_number = ? AND purpose = ? AND status = 'active'", [$idNumber, $purpose]);
    $expires = time() + seed()['otp_minutes'] * 60;
    q('INSERT INTO otps (id_number, purpose, code_hash, expires_at, attempts, status, created_at) VALUES (?, ?, ?, ?, 0, ?, ?)',
      [$idNumber, $purpose, password_hash($code, PASSWORD_BCRYPT, ['cost' => 10]), $expires, 'active', time()]);
    return ['code' => $code, 'expires_at' => $expires];
}

/** Issues an OTP, e-mails it, logs OTP_SENT. Returns false if the e-mail could not be sent. */
function otp_send(array $user, string $purpose): bool
{
    $otp = otp_issue($user['id_number'], $purpose);
    $ok  = mail_otp($user, $purpose, $otp['code'], $otp['expires_at']);
    log_event('OTP_SENT', $user['username'], $user['id_number'], "purpose=$purpose" . ($ok ? '' : ' (e-mail failed)'));
    return $ok;
}

/** @return array{cooldown:int, resends_left:int} */
function otp_resend_state(string $idNumber, string $purpose): array
{
    $last = (int)q_val('SELECT MAX(created_at) FROM otps WHERE id_number = ? AND purpose = ?', [$idNumber, $purpose]);
    $cool = $last > 0 ? max(0, OTP_COOLDOWN_SEC - (time() - $last)) : 0;
    $sent = (int)q_val('SELECT COUNT(*) FROM otps WHERE id_number = ? AND purpose = ? AND created_at >= ?',
                       [$idNumber, $purpose, time() - OTP_RESEND_WINDOW]);
    return ['cooldown' => $cool, 'resends_left' => max(0, (1 + OTP_RESEND_LIMIT) - $sent)];
}

function otp_expiry(string $idNumber, string $purpose): int
{
    return (int)q_val("SELECT expires_at FROM otps WHERE id_number = ? AND purpose = ? AND status = 'active' ORDER BY id DESC LIMIT 1",
                      [$idNumber, $purpose]);
}

/**
 * Checks the typed code.
 * @return array{ok:bool, reason:string, attempts_left:int}  reason: ok | wrong | cancelled | expired | none
 */
function otp_verify(array $user, string $purpose, string $code): array
{
    $row = q_one("SELECT * FROM otps WHERE id_number = ? AND purpose = ? AND status = 'active' ORDER BY id DESC LIMIT 1",
                 [$user['id_number'], $purpose]);
    if (!$row) {
        log_event('OTP_FAILED', $user['username'], $user['id_number'], "purpose=$purpose no active code");
        return ['ok' => false, 'reason' => 'none', 'attempts_left' => 0];
    }
    if ((int)$row['expires_at'] < time()) {
        q("UPDATE otps SET status = 'expired' WHERE id = ?", [$row['id']]);
        log_event('OTP_FAILED', $user['username'], $user['id_number'], "purpose=$purpose expired");
        return ['ok' => false, 'reason' => 'expired', 'attempts_left' => 0];
    }
    if (password_verify($code, $row['code_hash'])) {
        q("UPDATE otps SET status = 'used' WHERE id = ?", [$row['id']]);   // single use
        return ['ok' => true, 'reason' => 'ok', 'attempts_left' => OTP_MAX_ATTEMPTS];
    }
    $attempts = (int)$row['attempts'] + 1;
    $status   = $attempts >= OTP_MAX_ATTEMPTS ? 'cancelled' : 'active';
    q('UPDATE otps SET attempts = ?, status = ? WHERE id = ?', [$attempts, $status, $row['id']]);
    log_event('OTP_FAILED', $user['username'], $user['id_number'], "purpose=$purpose wrong code ($attempts)");
    return ['ok' => false, 'reason' => $status === 'cancelled' ? 'cancelled' : 'wrong', 'attempts_left' => OTP_MAX_ATTEMPTS - $attempts];
}
