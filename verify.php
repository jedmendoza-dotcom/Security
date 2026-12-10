<?php
/** One OTP page for all three flows: register, login, reset. It cannot be skipped. */
require __DIR__ . '/php/bootstrap.php';
send_no_cache_headers();

$p = $_SESSION['pending'] ?? null;
if (!is_array($p) || time() - (int)($p['at'] ?? 0) > 1800) {       // no pending step -> back to the start
    unset($_SESSION['pending']);
    redirect('login.php');
}
$user = find_user_by_id((string)$p['id']);
if (!$user || !isset(OTP_PURPOSES[$p['purpose']])) {
    unset($_SESSION['pending']);
    redirect('login.php');
}
$purpose = $p['purpose'];
$msg = '';
$msgType = 'error';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = post_str('action');

    if ($action === 'resend') {
        $st = otp_resend_state($user['id_number'], $purpose);
        if ($st['cooldown'] > 0) {
            $msg = 'Please wait ' . $st['cooldown'] . ' seconds before asking for a new code.';
        } elseif ($st['resends_left'] <= 0) {
            $msg = 'You asked for too many codes. Please try again in a few minutes.';
        } elseif (otp_send($user, $purpose)) {
            $msg = 'A new code was sent. The old code no longer works.';
            $msgType = 'success';
        } else {
            $msg = 'We could not send the email. Please try again.';
        }
    } else {
        $code = post_str('code');
        if (!preg_match('/^\d{6}$/', $code)) {
            $msg = 'Enter the 6-digit code.';
        } else {
            $res = otp_verify($user, $purpose, $code);
            if ($res['ok']) {
                unset($_SESSION['pending']);
                if ($purpose === 'register') {
                    q("UPDATE users SET status = 'active' WHERE id_number = ?", [$user['id_number']]);
                    log_event('ACCOUNT_VERIFIED', $user['username'], $user['id_number'], 'Registration OTP accepted');
                    flash('Your account is verified. You can now log in.');
                    redirect('login.php');
                }
                if ($purpose === 'login') {
                    login_user($user);                                   // the session is created ONLY here
                    clear_failures(login_key($user['username']));
                    clear_failures(login_key($user['email']));
                    log_event('LOGIN_SUCCESS', $user['username'], $user['id_number'], 'Password and OTP correct');
                    redirect(role_home($user['role']));
                }
                // reset: remember on the SERVER that password + question + OTP were all passed
                $_SESSION['reset_ok'] = $user['id_number'];
                redirect('change_password.php');
            }
            $msg = [
                'wrong'     => 'The code is incorrect. ' . $res['attempts_left'] . ' tries left.',
                'cancelled' => 'Too many wrong tries. This code is cancelled. Ask for a new code.',
                'expired'   => 'This code has expired. Ask for a new code.',
                'none'      => 'There is no active code. Ask for a new code.',
            ][$res['reason']];
        }
    }
}

$state  = otp_resend_state($user['id_number'], $purpose);
$expiry = otp_expiry($user['id_number'], $purpose);
page_start(OTP_PURPOSES[$purpose]['title'], 'verify', 'bg-register');
?>
<div class="card">
    <h1><?= e(OTP_PURPOSES[$purpose]['title']) ?></h1>
    <p>We sent a 6-digit code to <strong><?= e(preg_replace('/(?<=.).(?=[^@]*@)/', '*', $user['email'])) ?></strong>.
       <?php if ($expiry > time()): ?>It expires at <?= e(date('g:i A', $expiry)) ?>.<?php endif; ?></p>
    <?php if ($msg !== ''): ?><div class="alert alert-<?= e($msgType) ?>"><?= e($msg) ?></div><?php endif; ?>

    <form method="post" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="verify">
        <div class="field">
            <label for="code">6-digit code<span class="req">*</span></label>
            <input type="text" id="code" name="code" placeholder="xxxxxx" inputmode="numeric" maxlength="6" autocomplete="one-time-code" autofocus>
        </div>
        <button type="submit" class="btn">Verify</button>
    </form>

    <form method="post" class="resend-form">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="resend">
        <?php if ($state['resends_left'] <= 0): ?>
            <button type="submit" class="btn btn-light" disabled>Resend OTP</button>
        <?php elseif ($state['cooldown'] > 0): ?>
            <button type="submit" class="btn btn-light" disabled data-cooldown="<?= (int)$state['cooldown'] ?>">Resend OTP (<?= (int)$state['cooldown'] ?>)</button>
        <?php else: ?>
            <button type="submit" class="btn btn-light">Resend OTP</button>
        <?php endif; ?>
        <span class="hint"><?= (int)$state['resends_left'] ?> resends left in 15 minutes</span>
    </form>
</div>
<?php page_end(); ?>
