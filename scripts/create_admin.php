<?php
/**
 * scripts/create_admin.php - creates the ADMIN account from the command line.
 * The handout says the admin is created by you in the database, never through the registration form.
 * Run:  C:\xampp\php\php.exe scripts\create_admin.php
 * The password is typed when asked, so it is never saved in any file or in Git.
 */
declare(strict_types=1);
require __DIR__ . '/../php/bootstrap.php';
if (!IS_CLI) { http_response_code(404); exit('Page Not Found'); }

function ask(string $label): string
{
    echo $label . ': ';
    return trim((string)fgets(STDIN));
}

$id    = ask('Admin ID Number (xxxx-xxxx)');
$user  = ask('Admin username');
$email = ask('Admin email (a real inbox: the OTP goes here)');
$pw    = ask('Admin password');

$errors = array_filter([validate_id_number($id), validate_username($user), validate_email($email)]);
$check  = password_check($pw, $user, $id);
if ($check['level'] === 0) {
    $errors = array_merge($errors, $check['problems']);
}
if ($errors) {
    echo "\nNot created:\n - " . implode("\n - ", $errors) . "\n";
    exit(1);
}

$hash = hash_secret($pw);
q("INSERT INTO users (id_number, first_name, family_name, birthdate, age, street, barangay, municipality, province, country, zip,
                      email, username, password_hash, contact_enc, skin_type, role, status, consent_at, created_at)
   VALUES (?, 'Admin', 'Monitor', '1990-01-01', 30, 'Office', 'Poblacion', 'Cabadbaran City', 'Agusan Del Norte', 'Philippines', '8605',
           ?, ?, ?, ?, 'Normal', 'admin', 'active', ?, ?)",
  [$id, strtolower($email), $user, $hash, encrypt_field('09000000000'), now_str(), now_str()]);
q('INSERT INTO password_history (id_number, password_hash, created_at) VALUES (?, ?, ?)', [$id, $hash, now_str()]);
foreach (seed()['questions'] as $no => $text) {
    q('INSERT INTO security_answers (id_number, q_no, answer_hash) VALUES (?, ?, ?)', [$id, $no, hash_secret('admin')]);
}
echo "\nAdmin '$user' created. Log in at login.php (an OTP will be e-mailed).\n";
