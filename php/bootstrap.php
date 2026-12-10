<?php
/**
 * php/bootstrap.php - loaded first by EVERY page.
 * 1. loads config.php from OUTSIDE the web root   (protection 11)
 * 2. hides PHP errors and writes them to a log     (protection 10)
 * 3. sends security headers                        (protection 12)
 * 4. loads the helper files and starts a hardened session (protection 6)
 */
declare(strict_types=1);

define('APP_ROOT', dirname(__DIR__));
define('IS_CLI', PHP_SAPI === 'cli');

date_default_timezone_set('Asia/Manila');

// ---- config lives at C:\xampp\derma_config\config.php (two folders above the project) ----
function config_path(): string
{
    $env = getenv('DERMA_CONFIG');
    if ($env !== false && $env !== '') {
        return $env;
    }
    return dirname(APP_ROOT, 2) . '/derma_config/config.php';
}

function app_config(?string $key = null, $default = null)
{
    static $cfg = null;
    if ($cfg === null) {
        $path = config_path();
        if (!is_file($path)) {
            fail_page('The system is not configured yet.', 503, "Missing config file: $path");
        }
        $cfg = require $path;
    }
    if ($key === null) {
        return $cfg;
    }
    $node = $cfg;
    foreach (explode('.', $key) as $part) {          // "db.host" style lookup
        if (!is_array($node) || !array_key_exists($part, $node)) {
            return $default;
        }
        $node = $node[$part];
    }
    return $node;
}

// ---- errors: visitors never see PHP or SQL errors ----
function error_log_path(): string
{
    $cfg = config_path();
    if (is_file($cfg)) {
        $c = @include $cfg;
        if (is_array($c) && !empty($c['error_log'])) {
            return (string)$c['error_log'];
        }
    }
    return dirname($cfg) . '/logs/error.log';
}

function write_error_log(string $message): void
{
    $file = error_log_path();
    if (!is_dir(dirname($file))) {
        @mkdir(dirname($file), 0775, true);
    }
    @file_put_contents($file, '[' . date('Y-m-d H:i:s') . '] ' . $message . PHP_EOL, FILE_APPEND | LOCK_EX);
}

/** Shows a plain safe page. The real reason goes to the log only. */
function fail_page(string $publicMessage, int $status = 500, string $logMessage = ''): void
{
    if ($logMessage !== '') {
        write_error_log($logMessage);
    }
    if (IS_CLI) {
        fwrite(STDERR, $publicMessage . PHP_EOL);
        exit(1);
    }
    http_response_code($status);
    header('Content-Type: text/html; charset=UTF-8');
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Error</title>'
       . '<link rel="stylesheet" href="css/app.css"></head><body class="plain bg-login"><div class="card"><h1>Sorry</h1><p>'
       . htmlspecialchars($publicMessage, ENT_QUOTES, 'UTF-8') . '</p></div></body></html>';
    exit;
}

ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);
@mkdir(dirname(error_log_path()), 0775, true);
ini_set('error_log', error_log_path());

set_exception_handler(function (Throwable $ex): void {
    fail_page('Something went wrong. Please try again later.', 500,
        get_class($ex) . ': ' . $ex->getMessage() . ' in ' . $ex->getFile() . ':' . $ex->getLine());
});

// ---- security headers (protection 12) ----
if (!IS_CLI) {
    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
}

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/seed.php';
require_once __DIR__ . '/crypto.php';
require_once __DIR__ . '/validation.php';
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/auth.php';
require_once APP_ROOT . '/auto_logout/session_timer.php';
require_once __DIR__ . '/throttle.php';
require_once __DIR__ . '/otp.php';
require_once __DIR__ . '/mailer.php';
require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/derma_library.php';
require_once __DIR__ . '/monitor_lib.php';

if (!IS_CLI) {
    start_secure_session();
}
