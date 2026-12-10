<?php
require __DIR__ . '/php/bootstrap.php';
if (current_user()) {
    redirect('dashboard.php');
}
$s = seed();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    // Honeypot (protection 8): a hidden field. People never fill it, bots do. Refuse silently.
    if (post_str('website') !== '') {
        log_event('HONEYPOT_TRIGGERED', post_str('username'), null, 'Hidden field was filled');
        redirect('index.php');
    }

    $add = function (string $field, ?string $msg) use (&$errors): void {
        if ($msg !== null && !isset($errors[$field])) {
            $errors[$field] = $msg;
        }
    };

    $id    = post_str('id_number');
    $first = post_str('first_name');
    $mid   = post_str('middle_name');
    $fam   = post_str('family_name');
    $user  = post_str('username');
    $email = post_str('email');
    $pw    = post_raw('password');

    // ---- core fields ----
    $add('id_number',   validate_id_number($id));
    $add('first_name',  validate_person_name($first, 'First Name', true, $s['name_max']));
    $add('middle_name', validate_person_name($mid, 'Middle Name', false, $s['name_max']));
    $add('family_name', validate_person_name($fam, 'Family Name', true, $s['name_max']));
    [$ext, $extErr] = validate_name_extension(post_str('name_ext'), post_str('name_ext_other'));
    $add('name_ext', $extErr);
    [$age, $ageErr] = validate_birthdate(post_str('birthdate'));      // the server calculates the age itself
    $add('birthdate', $ageErr);

    $add('street',       validate_street(post_str('street')));
    $add('barangay',     validate_place(post_str('barangay'), 'Barangay'));
    $add('municipality', validate_place(post_str('municipality'), 'Municipality / City'));
    $add('province',     validate_place(post_str('province'), 'Province'));
    $add('country',      validate_place(post_str('country'), 'Country'));
    $add('zip',          validate_zip(post_str('zip')));

    $add('email',    validate_email($email));
    $add('username', validate_username($user));

    $check = password_check($pw, $user, $id);
    $add('password', $check['level'] === 0 ? implode(' ', $check['problems']) : null);
    $add('confirm_password', $pw !== post_raw('confirm_password') ? 'Passwords do not match.' : null);

    $answers = [];
    foreach ($s['questions'] as $no => $text) {
        $answers[$no] = post_str("ans_$no");
        $add("ans_$no", validate_answer($answers[$no], 'Answer'));
    }

    // ---- my system fields ----
    $contact = post_str('contact');
    $add('contact',      validate_contact($contact));
    $add('skin_type',    validate_skin_type(post_str('skin_type')));
    $add('allergies',    validate_allergies(post_str('allergies')));
    $add('last_checkup', validate_checkup(post_str('last_checkup')));

    // ---- privacy consent (4.3) ----
    $add('consent', post_str('consent') !== '1' ? 'You must agree to the Privacy Notice to register.' : null);

    // ---- CAPTCHA (checked on the server) ----
    if (!captcha_ok(post_raw('captcha'))) {
        $errors['captcha'] = 'The characters you typed do not match the image.';
        log_event('CAPTCHA_FAILED', $user, null, 'register');
    }

    // ---- unique values ----
    if (!isset($errors['id_number']) && find_user_by_id($id)) {
        $errors['id_number'] = 'This ID Number is already registered.';
    }
    if (!isset($errors['email']) && q_val('SELECT COUNT(*) FROM users WHERE email = ?', [strtolower($email)]) > 0) {
        $errors['email'] = 'This email is already registered.';
    }
    if (!isset($errors['username']) && find_user_by_username($user)) {
        $errors['username'] = 'That username is already taken.';
    }

    if (!$errors) {
        $hash = hash_secret($pw);
        $pdo  = db();
        $pdo->beginTransaction();
        q('INSERT INTO users (id_number, first_name, middle_name, family_name, name_ext, birthdate, age,
                              street, barangay, municipality, province, country, zip, email, username, password_hash,
                              contact_enc, skin_type, allergies, last_checkup, role, status, consent_at, created_at)
           VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
            $id, $first, $mid !== '' ? $mid : null, $fam, $ext, post_str('birthdate'), $age,
            post_str('street'), post_str('barangay'), post_str('municipality'), post_str('province'), post_str('country'), post_str('zip'),
            strtolower($email), $user, $hash,
            encrypt_field($contact),                               // encrypted at rest (protection 13)
            post_str('skin_type'), post_str('allergies') !== '' ? post_str('allergies') : null,
            post_str('last_checkup') !== '' ? post_str('last_checkup') : null,
            'user', 'pending', now_str(), now_str(),
        ]);
        foreach ($answers as $no => $a) {
            q('INSERT INTO security_answers (id_number, q_no, answer_hash) VALUES (?, ?, ?)', [$id, $no, hash_secret(normalize_answer($a))]);
        }
        q('INSERT INTO password_history (id_number, password_hash, created_at) VALUES (?, ?, ?)', [$id, $hash, now_str()]);
        $pdo->commit();

        log_event('REGISTERED', $user, $id, 'Account saved, not yet verified');
        $new = find_user_by_id($id);
        session_regenerate_id(true);
        $_SESSION['pending'] = ['purpose' => 'register', 'id' => $id, 'at' => time()];
        if (!otp_send($new, 'register')) {
            flash('Your account was saved, but we could not send the email. Use Resend OTP.', 'error');
        }
        redirect('verify.php');
    }
}

page_start('Register', 'register', 'bg-register');
?>
<div class="card reg-card">
    <h1>Create a new account</h1>
    <p class="card-sub">It's quick, secure, and protected by email verification.</p>
    <div class="fb-divider"></div>
    <form method="post" id="regForm" novalidate data-validate data-pw-form data-pass-min="<?= (int)$s['pass_min'] ?>">
        <?= csrf_field() ?>
        <?= honeypot_field() ?>

        <h2>Personal details</h2>
        <div class="form-grid">
            <?= input_field('id_number', 'ID Number', true, $errors, 'text', ['placeholder' => 'xxxx-xxxx', 'maxlength' => '9', 'data-rule' => 'idnumber']) ?>
            <?= input_field('first_name', 'First Name', true, $errors, 'text', ['placeholder' => 'e.g. Juan', 'data-rule' => 'name', 'data-label' => 'First Name', 'data-max' => (string)$s['name_max']]) ?>
            <?= input_field('middle_name', 'Middle Name', false, $errors, 'text', ['placeholder' => 'e.g. Santos', 'data-rule' => 'name', 'data-label' => 'Middle Name', 'data-required' => '0', 'data-max' => (string)$s['name_max']]) ?>
            <?= input_field('family_name', 'Family Name', true, $errors, 'text', ['placeholder' => 'e.g. Dela Cruz', 'data-rule' => 'name', 'data-label' => 'Family Name', 'data-max' => (string)$s['name_max']]) ?>
            <?= select_field('name_ext', 'Name Extension', false, $errors, ['Jr.', 'Sr.', 'Other'], 'None') ?>
            <div id="extOtherBox" class="hidden">
                <?= input_field('name_ext_other', 'Type your extension (I to X)', null, $errors, 'text', ['placeholder' => 'e.g. III', 'maxlength' => '4']) ?>
            </div>
            <?= input_field('birthdate', 'Birthdate', true, $errors, 'date', ['data-rule' => 'birthdate']) ?>
            <?= input_field('age', 'Age', null, $errors, 'text', ['placeholder' => 'Auto-calculated', 'readonly' => 'readonly'], (string)($_POST['age'] ?? ''), 'Calculated from your birthdate.') ?>
        </div>

        <h2>Address</h2>
        <div class="form-grid">
            <?= input_field('street', 'Purok / Street', true, $errors, 'text', ['placeholder' => 'e.g. Purok 1 Rizal St', 'data-rule' => 'street']) ?>
            <?= input_field('barangay', 'Barangay', true, $errors, 'text', ['placeholder' => 'e.g. Poblacion', 'data-rule' => 'place', 'data-label' => 'Barangay']) ?>
            <?= input_field('municipality', 'Municipality / City', true, $errors, 'text', ['placeholder' => 'e.g. Cabadbaran City', 'data-rule' => 'place', 'data-label' => 'Municipality / City']) ?>
            <?= input_field('province', 'Province', true, $errors, 'text', ['placeholder' => 'e.g. Metro Manila', 'data-rule' => 'place', 'data-label' => 'Province']) ?>
            <?= input_field('country', 'Country', true, $errors, 'text', ['placeholder' => 'e.g. Philippines', 'data-rule' => 'place', 'data-label' => 'Country']) ?>
            <?= input_field('zip', 'ZIP Code', true, $errors, 'text', ['placeholder' => 'xxxx', 'data-rule' => 'zip', 'maxlength' => '4']) ?>
        </div>

        <h2>Account</h2>
        <div class="form-grid">
            <?= input_field('email', 'Email', true, $errors, 'email', ['placeholder' => 'name@example.com', 'data-rule' => 'email', 'maxlength' => '100']) ?>
            <?= input_field('username', 'Username', true, $errors, 'text', ['placeholder' => 'e.g. juandelacruz', 'data-rule' => 'username', 'data-min' => (string)$s['user_min'], 'data-max' => (string)$s['user_max'], 'data-check' => '1', 'autocomplete' => 'username']) ?>
            <div>
                <?= input_field('password', 'Password', true, $errors, 'password', ['placeholder' => 'Enter a strong password', 'autocomplete' => 'new-password']) ?>
                <?= password_meter_html($s['pass_min']) ?>
            </div>
            <div>
                <?= input_field('confirm_password', 'Re-enter Password', true, $errors, 'password', ['placeholder' => 'Re-enter your password', 'autocomplete' => 'new-password']) ?>
            </div>
        </div>

        <h2>Authentication questions</h2>
        <div class="form-grid">
            <?php foreach ($s['questions'] as $no => $text): ?>
                <?= input_field("ans_$no", $text, true, $errors, 'text', ['placeholder' => 'Enter your answer', 'data-rule' => 'answer', 'autocomplete' => 'off']) ?>
            <?php endforeach; ?>
        </div>

        <h2>About your skin</h2>
        <div class="form-grid">
            <?= input_field('contact', 'Contact Number', true, $errors, 'text', ['placeholder' => '09xxxxxxxxx', 'maxlength' => '11', 'data-rule' => 'contact']) ?>
            <?= select_field('skin_type', 'Skin Type', true, $errors, SKIN_TYPES) ?>
            <?= input_field('allergies', 'Known Allergies', false, $errors, 'text', ['placeholder' => 'e.g. Dust, Pollen', 'data-rule' => 'allergies', 'maxlength' => '100']) ?>
            <?= input_field('last_checkup', 'Last Skin Check-up', false, $errors, 'date', ['data-rule' => 'checkup']) ?>
        </div>

        <div class="field">
            <label class="check"><input type="checkbox" id="consent" name="consent" value="1"<?= post_str('consent') === '1' ? ' checked' : '' ?>>
                I have read the <a href="privacy.php" target="_blank" rel="noopener">Privacy Notice</a> and agree to the collection and
                processing of my personal data in accordance with the Data Privacy Act of 2012 (RA 10173).</label>
            <div class="field-error" id="err_consent"><?= e($errors['consent'] ?? '') ?></div>
        </div>

        <?= captcha_field($errors) ?>
        <button type="submit" id="submitBtn" class="btn btn-green">Create Account</button>
    </form>
    <p class="links">Already have an account? <a href="login.php">Log in</a></p>
</div>
<?php page_end(['validate.js', 'password-meter.js']); ?>
