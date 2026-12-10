<?php
/**
 * php/layout.php - the layout EVERY page follows (handout section 3):
 *   system name  ->  header (links in the upper-right)  ->  page  ->  footer
 * plus small helpers that print form fields (label ABOVE the box, red *, error UNDER the field).
 */
declare(strict_types=1);

function page_start(string $title, string $current = '', string $bodyClass = ''): void
{
    auto_logout_check_public();
    $user = current_user();
    $name = (string)app_config('app_name');
    $basePath = rtrim((string)parse_url((string)app_config('base_url', '/bruteforce_lab'), PHP_URL_PATH), '/') . '/';

    $attr = $user ? auto_logout_body_attrs() : '';
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <base href="<?= e($basePath) ?>">
    <title><?= e($title) ?> | <?= e($name) ?></title>
    <link rel="stylesheet" href="css/app.css?v=<?= @filemtime(__DIR__ . '/../css/app.css') ?: '1' ?>">
</head>
<body class="<?= e($bodyClass) ?>"<?= $attr ?>>
<div class="page">
    <div class="site-name"><?= e($name) ?></div>
    <header class="site-header">
        <div class="header-brand">
            <span class="fb-logo-mark" aria-hidden="true"><?= e(strtoupper(substr($name, 0, 1) ?: 'D')) ?></span>
            <div class="header-title"><?= e($title) ?></div>
        </div>
        <nav class="header-links">
            <a href="index.php">Home</a>
            <?php if ($user): ?>
                <a href="<?= e(role_home($user['role'])) ?>" class="nav-primary"><?= $user['role'] === 'admin' ? 'Monitor' : 'Dashboard' ?></a>
                <?= auto_logout_badge_html() ?>
                <form method="post" action="logout.php" class="logout-form">
                    <?= csrf_field() ?>
                    <button type="submit" class="link-button">Log-out</button>
                </form>
            <?php else: ?>
                <?php if ($current !== 'register'): ?><a href="register.php">Register</a><?php endif; ?>
                <?php if ($current !== 'login'): ?><a href="login.php" class="nav-primary">Log-in</a><?php endif; ?>
            <?php endif; ?>
        </nav>
    </header>
    <main class="content">
        <?php foreach (pull_flash() as $f): ?>
            <div class="alert alert-<?= e($f['t']) ?>"><?= e($f['m']) ?></div>
        <?php endforeach; ?>
<?php
}

function page_end(array $scripts = []): void
{
    $owner = (string)app_config('owner_name');
    ?>
    </main>
    <footer class="site-footer">&copy; <?= date('Y') ?> <?= e($owner) ?>. All rights reserved.</footer>
</div>
<script src="js/ui.js"></script>
<?php if (current_user()): ?><?= auto_logout_script_tag() ?><?php endif; ?>
<?php foreach ($scripts as $s): ?><script src="js/<?= e($s) ?>"></script>
<?php endforeach; ?>
</body>
</html>
<?php
}

// ---------------------------------------------------------------------
// Form field helpers
// ---------------------------------------------------------------------
/** $required: true = red *, false = red "optional", null = nothing */
function req_mark(?bool $required): string
{
    if ($required === true)  return '<span class="req">*</span>';
    if ($required === false) return ' <span class="opt">optional</span>';
    return '';
}

function attr_string(array $attr): string
{
    $out = '';
    foreach ($attr as $k => $v) {
        $out .= ' ' . e($k) . '="' . e($v) . '"';
    }
    return $out;
}

function input_field(string $name, string $label, ?bool $required, array $errors, string $type = 'text',
                     array $attr = [], ?string $value = null, string $hint = ''): string
{
    if ($value === null) {
        $value = ($type === 'password' || !is_string($_POST[$name] ?? null)) ? '' : $_POST[$name];
    }
    $h  = '<div class="field"><label for="' . e($name) . '">' . e($label) . req_mark($required) . '</label>';
    $h .= '<input type="' . e($type) . '" id="' . e($name) . '" name="' . e($name) . '" value="' . e($value) . '"' . attr_string($attr) . '>';
    if ($type === 'password') {
        $h .= '<label class="show-pw"><input type="checkbox" data-show="' . e($name) . '"> Show Password</label>';
    }
    if ($hint !== '') {
        $h .= '<div class="hint">' . e($hint) . '</div>';
    }
    return $h . '<div class="field-error" id="err_' . e($name) . '">' . e($errors[$name] ?? '') . '</div></div>';
}

function select_field(string $name, string $label, ?bool $required, array $errors, array $options,
                      string $placeholder = 'Select...', array $attr = []): string
{
    $current = is_string($_POST[$name] ?? null) ? $_POST[$name] : '';
    $h  = '<div class="field"><label for="' . e($name) . '">' . e($label) . req_mark($required) . '</label>';
    $h .= '<select id="' . e($name) . '" name="' . e($name) . '"' . attr_string($attr) . '>';
    $h .= '<option value="">' . e($placeholder) . '</option>';
    foreach ($options as $o) {
        $h .= '<option value="' . e($o) . '"' . ($o === $current ? ' selected' : '') . '>' . e($o) . '</option>';
    }
    return $h . '</select><div class="field-error" id="err_' . e($name) . '">' . e($errors[$name] ?? '') . '</div></div>';
}

/** CAPTCHA picture + refresh button + answer box. Checked on the server (captcha_ok). */
function captcha_field(array $errors): string
{
    return '<div class="field"><label for="captcha">Type the characters shown<span class="req">*</span></label>'
         . '<div class="captcha-row"><img id="captchaImg" src="captcha.php" width="160" height="50" alt="CAPTCHA image">'
         . '<button type="button" id="captchaRefresh" class="btn btn-small">Refresh</button></div>'
         . '<input type="text" id="captcha" name="captcha" placeholder="Enter characters" autocomplete="off" maxlength="6">'
         . '<div class="field-error" id="err_captcha">' . e($errors['captcha'] ?? '') . '</div></div>';
}

/** Hidden field that real people never see (protection 8). */
function honeypot_field(): string
{
    return '<div class="hp" aria-hidden="true"><label for="website">Leave this empty</label>'
         . '<input type="text" id="website" name="website" tabindex="-1" autocomplete="off"></div>';
}

function password_meter_html(int $min): string
{
    return '<div class="pw-meter"><div id="pwBar" class="pw-bar" data-level="none"></div></div>'
         . '<div id="pwText" class="pw-text">Type a password</div>'
         . '<ul id="pwRules" class="pw-rules">'
         . '<li data-rule="len">At least <span id="pwMin">' . $min . '</span> characters</li>'
         . '<li data-rule="upper">An uppercase letter</li><li data-rule="lower">A lowercase letter</li>'
         . '<li data-rule="num">A number</li><li data-rule="special">A special character</li>'
         . '<li data-rule="common">Not a common password</li><li data-rule="user">Does not contain your username or ID</li></ul>';
}

/** Alert with a visible countdown (js/ui.js ticks it, then reloads the page). */
function lock_alert(int $seconds, string $text): string
{
    return '<div class="alert alert-warn">' . e($text) . ' Try again in <strong data-seconds="' . $seconds . '">' . $seconds . '</strong> seconds.</div>';
}
