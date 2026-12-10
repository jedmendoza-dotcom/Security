<?php
/**
 * php/mailer.php - sends e-mail with PHPMailer over SMTP (handout 6.4) and builds the 3 messages.
 * Install once from the project folder:   composer require phpmailer/phpmailer
 * The SMTP password lives in config.php (outside the web root, never in Git).
 * OTP e-mails never contain a password or a log-in link. Alerts never contain any password.
 */
declare(strict_types=1);

function ph_time(?int $ts = null): string
{
    return date('F j, Y g:i A', $ts ?? time()) . ' (Philippine Time)';
}

function send_mail(string $to, string $subject, string $body): bool
{
    $cfg = app_config('mail', []);
    $autoload = APP_ROOT . '/vendor/autoload.php';
    if (!is_file($autoload)) {
        write_error_log('PHPMailer is not installed. Run: composer require phpmailer/phpmailer');
        return false;
    }
    require_once $autoload;

    try {
        $m = new \PHPMailer\PHPMailer\PHPMailer(true);
        $m->isSMTP();
        $m->Host     = $cfg['host'];
        $m->Port     = (int)$cfg['port'];
        $m->SMTPAuth = !empty($cfg['auth']);
        if ($m->SMTPAuth) {
            $m->Username = $cfg['user'];
            $m->Password = $cfg['pass'];
        }
        $secure = $cfg['secure'] ?? 'tls';
        if ($secure === 'ssl') {
            $m->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
        } elseif ($secure === 'tls') {
            $m->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        } else {
            $m->SMTPSecure  = '';          // Mailpit / MailHog (local inbox)
            $m->SMTPAutoTLS = false;
        }
        $m->CharSet = 'UTF-8';
        $m->setFrom($cfg['from'], $cfg['from_name'] ?? (string)app_config('app_name'));
        $m->addAddress($to);
        $m->Subject = $subject;
        $m->Body    = $body;
        $m->isHTML(false);
        $m->send();
        return true;
    } catch (Throwable $ex) {
        write_error_log('Mail failed: ' . $ex->getMessage());      // never shown on screen
        return false;
    }
}

function mail_otp(array $user, string $purpose, string $code, int $expiresAt): bool
{
    $app   = (string)app_config('app_name');
    $title = OTP_PURPOSES[$purpose]['subject'];
    $mins  = seed()['otp_minutes'];
    $body  = "$app - $title\n\n"
           . "Hello {$user['first_name']},\n\n"
           . "Your code is:  $code\n\n"
           . "It expires at " . date('g:i A', $expiresAt) . " Philippine Time ($mins minutes from now).\n"
           . "Never share this code with anyone.\n\n"
           . "If you did not request this code, ignore this email and consider changing your password.\n";
    return send_mail($user['email'], "$app - $title", $body);
}

function mail_alert(array $user, int $failures): bool
{
    $app  = (string)app_config('app_name');
    $link = rtrim((string)app_config('base_url'), '/') . '/forgot.php';
    $subject = "$app - Warning: Someone tried to use your email";
    $body = "$subject\n\n"
          . "Hello {$user['first_name']},\n\n"
          . "Warning: Someone used your email ({$user['email']}) and made $failures failed sign-in attempts on your account.\n"
          . "Date and time: " . ph_time() . "\n"
          . "IP address: " . client_ip() . "\n"
          . "Browser / device: " . client_agent() . "\n\n"
          . "If this was not you, reset your password now:\n$link\n";
    return send_mail($user['email'], $subject, $body);
}

function mail_password_changed(array $user): bool
{
    $app  = (string)app_config('app_name');
    $link = rtrim((string)app_config('base_url'), '/') . '/forgot.php';
    $body = "$app - Your password was changed\n\n"
          . "Hello {$user['first_name']},\n\n"
          . "Your password was changed on " . ph_time() . ".\n"
          . "IP address: " . client_ip() . "\n"
          . "Browser / device: " . client_agent() . "\n\n"
          . "If this was not you, reset your password now:\n$link\n";
    return send_mail($user['email'], "$app - Your password was changed", $body);
}
