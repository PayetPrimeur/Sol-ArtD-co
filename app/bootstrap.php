<?php
declare(strict_types=1);

define('APP_DIR', __DIR__);
define('ROOT_DIR', dirname(__DIR__));
define('STORAGE_DIR', ROOT_DIR . '/storage');
define('WWW_DIR', ROOT_DIR . '/www');

mb_internal_encoding('UTF-8');
date_default_timezone_set('Europe/Paris');

function config(?string $key = null, mixed $default = null): mixed
{
    static $cfg = null;
    if ($cfg === null) {
        $file = APP_DIR . '/config.php';
        if (!is_file($file)) {
            http_response_code(500);
            exit('Configuration manquante : lancez « php bin/init.php » ou copiez app/config.sample.php en app/config.php.');
        }
        $cfg = require $file;
    }
    if ($key === null) return $cfg;
    $v = $cfg;
    foreach (explode('.', $key) as $part) {
        if (!is_array($v) || !array_key_exists($part, $v)) return $default;
        $v = $v[$part];
    }
    return $v;
}

function is_production(): bool
{
    return config('env') === 'production';
}

$dev = config('env') === 'dev';
error_reporting(E_ALL);
ini_set('display_errors', $dev ? '1' : '0');
ini_set('log_errors', '1');
@mkdir(STORAGE_DIR . '/logs', 0775, true);
ini_set('error_log', STORAGE_DIR . '/logs/php.log');

set_exception_handler(function (Throwable $e) use ($dev): void {
    error_log((string)$e);
    if (PHP_SAPI !== 'cli' && !headers_sent()) http_response_code(500);
    echo $dev ? '<pre>' . htmlspecialchars((string)$e) . '</pre>' : 'Une erreur est survenue. Merci de réessayer plus tard.';
});

if (PHP_SAPI !== 'cli') {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(), usb=()');
    header('Cross-Origin-Opener-Policy: same-origin');
    if (!is_production() || config('noindex', false)) header('X-Robots-Tag: noindex, nofollow');
    define('CSP_NONCE', rtrim(strtr(base64_encode(random_bytes(16)), '+/', '-_'), '='));
    header("Content-Security-Policy: default-src 'self'; script-src 'self' 'nonce-" . CSP_NONCE . "'; style-src 'self' 'unsafe-inline'; font-src 'self'; img-src 'self' data: blob:; media-src 'self'; connect-src 'self'; object-src 'none'; base-uri 'self'; form-action 'self'; frame-src https://www.google.com https://maps.google.com; frame-ancestors 'self'");
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (config('trust_proxy', false) && ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    if ($https) header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
}

require APP_DIR . '/helpers.php';
require APP_DIR . '/site.php';
require APP_DIR . '/services.php';
require APP_DIR . '/content.php';
require APP_DIR . '/routes.php';
require APP_DIR . '/seo.php';
require APP_DIR . '/texts.php';
require APP_DIR . '/images.php';
require APP_DIR . '/media.php';
require APP_DIR . '/social.php';
require APP_DIR . '/legal.php';
require APP_DIR . '/db.php';
require APP_DIR . '/auth.php';
require APP_DIR . '/mail.php';
require APP_DIR . '/captcha.php';
require APP_DIR . '/forms.php';
require APP_DIR . '/contact.php';
require APP_DIR . '/redirects.php';
require APP_DIR . '/editor.php';
