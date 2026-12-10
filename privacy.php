<?php
require __DIR__ . '/php/bootstrap.php';
page_start('Privacy Notice', 'privacy', 'bg-register');
?>
<div class="card wide">
    <h1>Privacy Notice (Data Privacy Act of 2012, RA 10173)</h1>
    <h2>What we collect, and why</h2>
    <ul>
        <li><strong>ID Number, name, birthdate, age:</strong> to identify you and confirm you are 18 or older.</li>
        <li><strong>Address:</strong> so a reviewer knows the area where you live.</li>
        <li><strong>Email:</strong> to send your one-time codes and security alerts.</li>
        <li><strong>Username and password:</strong> to log you in. The password is stored hashed, never as text.</li>
        <li><strong>Three security answers:</strong> to recover your account. They are stored hashed.</li>
        <li><strong>Contact number (sensitive):</strong> so a reviewer can reach you. It is encrypted in the database.</li>
        <li><strong>Skin type, allergies, last check-up (health information):</strong> so the reviewer understands your skin concern.</li>
        <li><strong>Log data (IP address, browser, time):</strong> to detect attacks on your account.</li>
    </ul>
    <h2>How it is protected</h2>
    <p>Passwords, answers and codes are hashed. The contact number is encrypted (AES-256). All database queries are
       prepared statements. Secrets are kept outside the web folder. Only the account owner and authorised staff can see your data.</p>
    <h2>How long we keep it</h2>
    <p>Account data is kept while your account is active. Log data is kept for the school year for security review.</p>
    <h2>Your rights and who to contact</h2>
    <p>You may ask to see, correct or delete your data. Contact the system owner:
       <?= e(app_config('owner_name')) ?> (<?= e(app_config('mail.from')) ?>).</p>
    <a class="btn btn-light" href="register.php">Back to Register</a>
</div>
<?php page_end(); ?>
