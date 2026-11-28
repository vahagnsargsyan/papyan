<?php

declare(strict_types=1);

if (!defined('COMMUNITY_APP')) {
    http_response_code(404);
    exit;
}

$localFile = __DIR__ . '/config.local.php';
$localValues = is_file($localFile) ? require $localFile : [];

$environmentValue = static function (string $name, string $default = '') use ($localValues): string {
    $value = getenv($name);
    if ($value !== false) {
        return $value;
    }

    $local = $localValues[$name] ?? null;
    return is_string($local) ? $local : $default;
};

$recaptchaHostnames = array_values(array_filter(
    array_map('trim', explode(',', $environmentValue('PAPYAN_RECAPTCHA_HOSTNAMES', 'papyan.yota.am'))),
    static fn (string $hostname): bool => $hostname !== ''
));

return [
    'database' => [
        'host' => $environmentValue('PAPYAN_DB_HOST', '127.0.0.1'),
        'port' => $environmentValue('PAPYAN_DB_PORT', '3306'),
        'name' => $environmentValue('PAPYAN_DB_NAME'),
        'username' => $environmentValue('PAPYAN_DB_USER'),
        'password' => $environmentValue('PAPYAN_DB_PASSWORD'),
    ],
    'recaptcha' => [
        'site_key' => $environmentValue('PAPYAN_RECAPTCHA_SITE_KEY'),
        'secret_key' => $environmentValue('PAPYAN_RECAPTCHA_SECRET_KEY'),
        'allowed_hostnames' => $recaptchaHostnames,
    ],
];
