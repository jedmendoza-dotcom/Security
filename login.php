<?php
require __DIR__ . '/php/bootstrap.php';
$me = current_user();
if ($me) {
    redirect(role_home($me['role']));
}
$s = seed();
$errors = [];
$error  = '';
$lockMsg = '';
$typed = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $typed = post_str('username');
    $pw    = post_raw('password');
    $key   = login_key($typed);
    $_SESSION['login_key'] = $key;                        // so the countdown still shows after a reload

    if (ip_block_remaining() > 0) {
        $lockMsg = 'Too many failed attempts from your network.';
        $lockSecs = ip_block_remaining();
    } elseif (lock_remaining($key) > 0) {
        $lockMsg = 'Too many failed attempts.';
        $lockSecs = lock_remaining($key);
    } elseif (!captcha_ok(post_raw('captcha'))) {
        $errors['captcha'] = 'The characters you typed do not match the image.';
        log_event('CAPTCHA_FAILED', $typed, null, 'login');     // a CAPTCHA mistake is NOT counted as a failed log-in
    } else {
        if (str_contains($typed, '@')) {
            $user = validate_email($typed) === null ? find_user_by_email($typed) : null;
        } else {
            $user = preg_match('/^[A-Za-z][A-Za-z0-9]{0,29}$/', $typed) === 1 ? find_user_by_username($typed) : null;
        }
        $formatOk = $user !== null && $pw !== '' && mb_strlen($pw) <= $s['pass_max'];
        // We always run password_verify (against a fake hash if needed) so the time looks the same.
        $passOk = password_verify($pw, $user['password_hash'] ?? dummy_hash()) && $formatOk;

        if ($passOk) {
            $purpose = $user['status'] === 'active' ? 'login' : 'register';   // unverified account: verify first
            $_SESSION['pending'] = ['purpose' => $purpose, 'id' => $user['id_number'], 'at' => time()];
            session_regenerate_id(true);
            if (!otp_send($user, $purpose)) {
                flash('We could not send the email. Use Resend OTP.', 'error');
            }
            redirect('verify.php');                       // NO session yet: that happens after the OTP
        }

        // Same message for a wrong username and a wrong password (protection 4)
        log_event('LOGIN_FAILED', $typed, null, 'Wrong username or password');
        register_failure($typed, $user ?: null);
        $error = 'Invalid username or password.';
        if (ip_block_remaining() > 0) {
            $lockMsg = 'Too many failed attempts from your network.';
            $lockSecs = ip_block_remaining();
        } elseif (lock_remaining($key) > 0) {
            $lockMsg = 'Too many failed attempts.';
            $lockSecs = lock_remaining($key);
        }
    }
} elseif (!empty($_SESSION['login_key'])) {               // GET: show a lockout that is still running
    $key = (string)$_SESSION['login_key'];
    if (ip_block_remaining() > 0) {
        $lockMsg = 'Too many failed attempts from your network.';
        $lockSecs = ip_block_remaining();
    } elseif (lock_remaining($key) > 0) {
        $lockMsg = 'Too many failed attempts.';
        $lockSecs = lock_remaining($key);
    }
}

$locked = $lockMsg !== '';
$showForgot = !empty($_SESSION['login_key']) && failure_count((string)$_SESSION['login_key']) >= max(3, $s['forgot_after']);

page_start('Log-in', 'login', 'bg-login');
?>
<div class="fb-auth-shell">
    <section class="fb-hero">
        <h1 class="fb-wordmark"><?= e(app_config('app_name')) ?></h1>
        <p class="fb-tagline">Sign in securely to submit skin screenings and check your personal review history.</p>
        <ul class="fb-feature-list">
            <li><span class="fb-feature-dot"></span>Two-step verification with email OTP</li>
            <li><span class="fb-feature-dot"></span>Brute-force &amp; IP lockout protection active</li>
        </ul>
    </section>

    <div class="card">
        <h1>Log In</h1>
        <?php if ($locked): echo lock_alert((int)$lockSecs, $lockMsg); endif; ?>
        <?php if ($error !== ''): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

        <form method="post" novalidate>
            <?= csrf_field() ?>
            <?= input_field('username', 'Username or Email', true, [], 'text', ['placeholder' => 'e.g. juandelacruz or name@example.com', 'autocomplete' => 'username', 'autofocus' => 'autofocus'], $typed) ?>
            <?= input_field('password', 'Password', true, [], 'password', ['placeholder' => 'Enter your password', 'autocomplete' => 'current-password']) ?>
            <?= captcha_field($errors) ?>
            <button type="submit" class="btn"<?= $locked ? ' disabled' : '' ?>>Log-in</button>
        </form>

        <?php if ($showForgot): ?>
            <p class="forgot">Forgot Password? <a href="forgot.php?restart=1">Reset Here</a></p>
        <?php endif; ?>

        <div class="fb-divider"></div>
        <div class="center-cta">
            <?php if ($locked): ?>
                <span class="disabled-link">Create New Account</span>
            <?php else: ?>
                <a class="btn btn-green" href="register.php">Create New Account</a>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php page_end(); ?>
