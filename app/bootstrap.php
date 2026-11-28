<?php

declare(strict_types=1);

// Direct HTTP access is forbidden. Keep the supplied access rules enabled.
if (!defined('COMMUNITY_APP')) {
    http_response_code(404);
    exit;
}
header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store, private, max-age=0');
header('Pragma: no-cache');
header("Content-Security-Policy: default-src 'none'; img-src 'self'; style-src 'self'; script-src https://www.google.com/recaptcha/ https://www.gstatic.com/recaptcha/; frame-src https://www.google.com/recaptcha/ https://recaptcha.google.com/recaptcha/; connect-src https://www.google.com/recaptcha/; form-action 'self'; frame-ancestors 'none'; base-uri 'none'; object-src 'none'");
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: same-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');

// Do not trust forwarded headers: a TLS-terminating proxy must set HTTPS itself.
$isHttps = isset($_SERVER['HTTPS'])
    && $_SERVER['HTTPS'] !== ''
    && strtolower((string) $_SERVER['HTTPS']) !== 'off';
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
ini_set('session.use_trans_sid', '0');
ini_set('session.gc_maxlifetime', '1800');
session_name('participation_session');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);

if (!session_start()) {
    error_log('Participation: session initialization failed.');
    http_response_code(503);
    exit('Ծառայությունը ժամանակավորապես անհասանելի է։ Խնդրում ենք փորձել ավելի ուշ։');
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string
{
    if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])
        || strlen($_SESSION['csrf_token']) !== 64) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/** @return array{errors: array<string, string>, old: array<string, string>, success: string} */
function take_flash(): array
{
    $flash = $_SESSION['participation_flash'] ?? [];
    unset($_SESSION['participation_flash']);

    return [
        'errors' => is_array($flash['errors'] ?? null) ? $flash['errors'] : [],
        'old' => is_array($flash['old'] ?? null) ? $flash['old'] : [],
        'success' => is_string($flash['success'] ?? null) ? $flash['success'] : '',
    ];
}

/**
 * Return Unicode code points, or null for malformed UTF-8.
 * The request body is bounded before this helper is used; mbstring is not needed.
 *
 * @return list<string>|null
 */
function submission_characters(string $value): ?array
{
    $count = preg_match_all('/./us', $value, $matches);
    return $count === false ? null : $matches[0];
}

/** Configuration inspection never opens a database connection. */
function app_config(): array
{
    static $config = null;
    if ($config === null) {
        $config = require __DIR__ . '/config.php';
    }
    return $config;
}

function form_configuration_ready(): bool
{
    $config = app_config();
    $database = $config['database'] ?? [];
    $recaptcha = $config['recaptcha'] ?? [];
    if (!is_array($database) || !is_array($recaptcha)) {
        return false;
    }
    // A blank password is deliberately not accepted for deployment.
    foreach (['host', 'name', 'username', 'password'] as $key) {
        if (!is_string($database[$key] ?? null) || trim($database[$key]) === '') {
            return false;
        }
    }
    foreach (['host', 'name'] as $key) {
        if (preg_match('/[;\x00-\x20\x7F]/', $database[$key]) === 1) {
            return false;
        }
    }
    $port = $database['port'] ?? null;
    if ((!is_int($port) && !(is_string($port) && ctype_digit($port)))
        || (int) $port < 1 || (int) $port > 65535) {
        return false;
    }
    foreach (['site_key', 'secret_key'] as $key) {
        if (!is_string($recaptcha[$key] ?? null) || trim($recaptcha[$key]) === '') {
            return false;
        }
    }
    $hostnames = $recaptcha['allowed_hostnames'] ?? null;
    if (!is_array($hostnames) || $hostnames === []) {
        return false;
    }
    foreach ($hostnames as $hostname) {
        if (!is_string($hostname) || strlen($hostname) > 253
            || preg_match('/\A[a-z0-9](?:[a-z0-9-]*[a-z0-9])?(?:\.[a-z0-9](?:[a-z0-9-]*[a-z0-9])?)*\z/D', $hostname) !== 1) {
            return false;
        }
    }
    return extension_loaded('pdo_mysql') && function_exists('curl_init');
}

require_once __DIR__ . '/recaptcha.php';

/** Only validated values reach this function. Schema is installed separately.
 * @param array<string, string> $values
 */
function save_submission(array $values): void
{
    if (!form_configuration_ready()) {
        throw new RuntimeException('Configuration unavailable.');
    }
    $database = app_config()['database'];
    $dsn = 'mysql:host=' . $database['host'] . ';port=' . (int) $database['port']
        . ';dbname=' . $database['name'] . ';charset=utf8mb4';
    $pdo = new PDO($dsn, $database['username'], $database['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_TIMEOUT => 5,
    ]);
    $pdo->exec("SET SESSION sql_mode = 'STRICT_ALL_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_ZERO_DATE,NO_ZERO_IN_DATE,NO_ENGINE_SUBSTITUTION'");
    $now = gmdate('Y-m-d H:i:s');
    $statement = $pdo->prepare('INSERT INTO submissions
        (created_at, settlement, priority_1, priority_2, priority_3, full_name, consent_at, consent_version)
        VALUES (:created_at, :settlement, :priority_1, :priority_2, :priority_3, :full_name, :consent_at, :consent_version)');
    $statement->execute([
        ':created_at' => $now,
        ':settlement' => $values['settlement'],
        ':priority_1' => $values['priority_1'],
        ':priority_2' => $values['priority_2'],
        ':priority_3' => $values['priority_3'],
        ':full_name' => $values['full_name'],
        ':consent_at' => $now,
        ':consent_version' => '2.0',
    ]);
}
