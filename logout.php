<?php
require __DIR__ . '/php/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}
csrf_verify();
$user = current_user();
if (post_str('auto_logout') === '1' || post_str('idle') === '1') {
    auto_logout_handle_post($user);
}
if ($user) {
    log_event('LOGOUT', $user['username'], $user['id_number'], 'Signed out');
}
logout_user();                 // destroys the session on the server and removes the cookie
start_secure_session();        // new empty session just for the message
flash('You have been logged out.', 'success');
send_no_cache_headers();
redirect('login.php');
