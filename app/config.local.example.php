<?php

declare(strict_types=1);

if (!defined('COMMUNITY_APP')) {
    http_response_code(404);
    exit;
}

// Copy to config.local.php on the host and fill in the private values there.
return [
    'PAPYAN_DB_HOST' => 'localhost',
    'PAPYAN_DB_NAME' => 'saleproa_norhachn',
    'PAPYAN_DB_USER' => 'saleproa_norhachn',
    'PAPYAN_DB_PASSWORD' => '',
    'PAPYAN_RECAPTCHA_SITE_KEY' => '',
    'PAPYAN_RECAPTCHA_SECRET_KEY' => '',
    'PAPYAN_RECAPTCHA_HOSTNAMES' => 'papyan.yota.am',
];
