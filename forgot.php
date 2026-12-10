<?php
/**
 * Forgot Password:
 *   Step 1: Enter Email OR Username + CAPTCHA.
 *     - Email entered    -> verifies active account exists, sends reset OTP -> verify.php -> change_password.php.
 *     - Username entered -> Step 2 asks for Email -> once matched, sends reset OTP -> verify.php -> change_password.php.
 */
require __DIR__ . '/php/bootstrap.php';
if (current_user()) {
    redirect('dashboard.php');
}
if (isset($_GET['restart'])) {
    unset($_SESSION['forgot']);
    redirect('forgot.php');
}

$f = $_SESSION['forgot'] ?? null;
$step = $f ? 2 : 1;
$errors = [];
$error = '';
$lockMsg = '';
$lockSecs = 0;
$typed = '';
$typedEmail = '';

/** Return [lockMsg, lockSecs] for the current IP and optional account key. */
function check_forgot_lock(?string $key = null): array
{
    $ipSecs = ip_block_remaining();
    if ($ipSecs > 0) {
        return ['Too many failed attempts from your network.', $ipSecs];
    }
    if ($key !== null && ($keySecs = lock_remaining($key)) > 0) {
        return ['Too many failed attempts.', $keySecs];
    }
    return ['', 0];
}

/** Start the reset OTP verification step and redirect to verify.php. */
function start_reset_otp(array $user): void
{
    unset($_SESSION['forgot']);
    $_SESSION['pending'] = ['purpose' => 'reset', 'id' => $user['id_number'], 'at' => time()];
    session_regenerate_id(true);
    if (!otp_send($user, 'reset')) {
        flash('We could not send the email. Use Resend OTP.', 'error');
    }
    redirect('verify.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    [$lockMsg, $lockSecs] = check_forgot_lock();

    if ($lockMsg !== '') {
        // IP is already blocked
    } elseif ($step === 1) {
        $typed = post_str('identifier');
        if (!captcha_ok(post_raw('captcha'))) {
            $errors['captcha'] = 'The characters you typed do not match the image.';
            log_event('CAPTCHA_FAILED', $typed, null, 'forgot');
        } elseif ($typed === '') {
            $errors['identifier'] = 'Email or username is required.';
        } elseif (str_contains($typed, '@')) {
            // Email path: validate, find active account, and send reset OTP directly
            $emailErr = validate_email($typed);
            if ($emailErr !== null) {
                $errors['identifier'] = $emailErr;
            } else {
                $key = login_key($typed);
                [$lockMsg, $lockSecs] = check_forgot_lock($key);
                if ($lockMsg === '') {
                    $user = find_user_by_email($typed);
                    if ($user && $user['status'] !== 'active') {
                        $user = null;
                    }
                    log_event('RESET_REQUESTED', $typed, $user['id_number'] ?? null, 'Forgot Password via email');
                    if ($user) {
                        start_reset_otp($user);
                    }
                    register_failure($typed, null);
                    $error = 'No active account found with that email address.';
                    [$lockMsg, $lockSecs] = check_forgot_lock($key);
                }
            }
        } else {
            // Username path: proceed to Step 2 to confirm the account's email address
            $userErr = validate_username($typed);
            if ($userErr !== null) {
                $errors['identifier'] = $userErr;
            } else {
                $key = login_key($typed);
                [$lockMsg, $lockSecs] = check_forgot_lock($key);
                if ($lockMsg === '') {
                    $user = find_user_by_username($typed);
                    if ($user && $user['status'] !== 'active') {
                        $user = null;
                    }
                    log_event('RESET_REQUESTED', $typed, $user['id_number'] ?? null, 'Forgot Password started (username)');
                    $_SESSION['forgot'] = ['typed' => $typed, 'key' => $key, 'id' => $user['id_number'] ?? null];
                    redirect('forgot.php');
                }
            }
        }
    } else {
        $key = (string)$f['key'];
        [$lockMsg, $lockSecs] = check_forgot_lock($key);
        if ($lockMsg === '') {
            $typedEmail = post_str('email');
            $emailErr = validate_email($typedEmail);
            if ($emailErr !== null) {
                $errors['email'] = $emailErr;
            } else {
                $user = $f['id'] ? find_user_by_id((string)$f['id']) : null;
                $ok   = $user && $user['status'] === 'active' && strtolower($user['email']) === strtolower($typedEmail);
                if ($ok) {
                    start_reset_otp($user);
                }
                register_failure((string)$f['typed'], $user ?: null);
                $error = 'No matching email was found for that account.';
                [$lockMsg, $lockSecs] = check_forgot_lock($key);
            }
        }
    }
} else {
    [$lockMsg, $lockSecs] = check_forgot_lock($step === 2 ? (string)$f['key'] : null);
}
$locked = $lockMsg !== '';

page_start('Forgot Password', 'forgot', 'bg-login');
?>
<div class="card">
    <h1>Forgot Password</h1>
    <?php if ($locked): echo lock_alert($lockSecs, $lockMsg); endif; ?>
    <?php if ($error !== ''): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

    <?php if ($step === 1): ?>
        <p class="card-sub">Find your account using your email address or username.</p>
        <form method="post" novalidate>
            <?= csrf_field() ?>
            <?= input_field('identifier', 'Email or Username', true, $errors, 'text', ['placeholder' => 'name@example.com or juandelacruz', 'autocomplete' => 'username', 'autofocus' => 'autofocus'], $typed) ?>
            <?= captcha_field($errors) ?>
            <button type="submit" class="btn"<?= $locked ? ' disabled' : '' ?>>Continue</button>
        </form>
        <p class="links"><a href="login.php">Back to Log In</a></p>
    <?php else: ?>
        <p class="card-sub">Account: <strong><?= e($f['typed']) ?></strong>. Enter your registered email address to receive a verification code.</p>
        <form method="post" novalidate>
            <?= csrf_field() ?>
            <?= input_field('email', 'Email', true, $errors, 'email', ['placeholder' => 'name@example.com', 'autocomplete' => 'email', 'autofocus' => 'autofocus'], $typedEmail) ?>
            <button type="submit" class="btn"<?= $locked ? ' disabled' : '' ?>>Send Verification Code</button>
        </form>
        <p class="links"><a href="forgot.php?restart=1">Start over</a></p>
    <?php endif; ?>
</div>
<?php page_end(); ?>
