<?php
/** Change Password (handout 11). Opens ONLY after password question + reset OTP were passed on the server. */
require __DIR__ . '/php/bootstrap.php';
send_no_cache_headers();

$id = $_SESSION['reset_ok'] ?? null;                       // typing this URL directly has no reset_ok -> back to the start
$user = is_string($id) ? find_user_by_id($id) : null;
if (!$user) {
    redirect('login.php');
}
$s = seed();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $pw = post_raw('password');
    $check = password_check($pw, $user['username'], $user['id_number']);
    if ($check['level'] === 0) {
        $errors['password'] = implode(' ', $check['problems']);
    } elseif ($pw !== post_raw('confirm_password')) {
        $errors['confirm_password'] = 'Mismatch Password';
    } else {
        // none of the last 3 passwords may be reused (protection 7)
        foreach (q_all('SELECT password_hash FROM password_history WHERE id_number = ? ORDER BY id DESC LIMIT 3', [$id]) as $old) {
            if (password_verify($pw, $old['password_hash'])) {
                $errors['password'] = 'You cannot reuse a recent password.';
                break;
            }
        }
    }

    if (!$errors) {
        $hash = hash_secret($pw);
        q('UPDATE users SET password_hash = ? WHERE id_number = ?', [$hash, $id]);
        q('INSERT INTO password_history (id_number, password_hash, created_at) VALUES (?, ?, ?)', [$id, $hash, now_str()]);
        unset($_SESSION['reset_ok']);                       // the reset is USED UP: reload or Back cannot use it again
        clear_failures(login_key($user['username']));
        clear_failures(login_key($user['email']));
        log_event('PASSWORD_CHANGED', $user['username'], $id, 'Password changed after reset');
        $ok = mail_password_changed($user);
        log_event('ALERT_EMAIL_SENT', $user['username'], $id, 'password changed' . ($ok ? '' : ' (e-mail failed)'));
        session_regenerate_id(true);
        flash('Successfully Change Password');
        redirect('login.php');
    }
}

page_start('Change Password', 'change', 'bg-login');
?>
<div class="card">
    <h1>Change Password</h1>
    <form method="post" novalidate data-pw-form data-pass-min="<?= (int)$s['pass_min'] ?>" data-username="<?= e($user['username']) ?>" data-id-number="<?= e($user['id_number']) ?>" data-mismatch="Mismatch Password">
        <?= csrf_field() ?>
        <?= input_field('password', 'Enter Password', true, $errors, 'password', ['placeholder' => 'Enter new password', 'autocomplete' => 'new-password']) ?>
        <?= password_meter_html($s['pass_min']) ?>
        <?= input_field('confirm_password', 'Re-enter Password', true, $errors, 'password', ['placeholder' => 'Re-enter new password', 'autocomplete' => 'new-password']) ?>
        <button type="submit" id="submitBtn" class="btn">Change Password</button>
    </form>
</div>
<?php page_end(['password-meter.js']); ?>
