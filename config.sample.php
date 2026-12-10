<?php
/**
 * config.sample.php - the SAME file as the real config but with FAKE values. This one IS committed to Git.
 * Copy it to  C:\xampp\derma_config\config.php  (OUTSIDE htdocs) and fill in the real values there.
 * The real config.php is listed in .gitignore and must NEVER be committed.
 *
 * Make the encryption key (run once):  php -r "echo base64_encode(random_bytes(32));"
 */
return [
    'app_name'   => 'Derma Skin Screening Portal',      // your approved system name (shown above the header)
    'owner_name' => 'Your Full Name',                   // footer: (c) 2026 Your Full Name. All rights reserved.
    'student_no' => '2023-00147',                       // YOUR student number: the last two digits make your seed
    'base_url'   => 'http://localhost/bruteforce_lab',  // used in e-mail links
    'enc_key'    => 'BASE64_OF_32_RANDOM_BYTES',

    'db' => [
        'host' => 'localhost',
        'name' => 'derma_ia',
        'user' => 'derma_app',                          // NOT root. See database/grants.sql
        'pass' => 'CHANGE_ME',
    ],

    'mail' => [
        'host'      => 'smtp.gmail.com',                // Mailpit/MailHog: 'localhost', port 1025, secure '', auth false
        'port'      => 587,
        'secure'    => 'tls',                           // 'tls', 'ssl' or '' (local inbox)
        'auth'      => true,
        'user'      => 'you@gmail.com',
        'pass'      => 'GMAIL_APP_PASSWORD',            // Google App Password (needs 2-Step Verification)
        'from'      => 'you@gmail.com',
        'from_name' => 'Derma Skin Portal',
    ],

    'error_log' => 'C:/xampp/derma_config/logs/error.log',   // outside the web root
];
