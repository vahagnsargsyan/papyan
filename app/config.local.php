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
    'PAPYAN_DB_PASSWORD' => '!;vzK,Ez&JR{GoFI',
    'PAPYAN_RECAPTCHA_SITE_KEY' => '6LfAFDcuAAAAAGdA5kTvB4Cu73fgg_KvAPoZIdDW',
    'PAPYAN_RECAPTCHA_SECRET_KEY' => '6LfAFDcuAAAAAG0gd8oyp0VJ4Rg4z8ifCfFarVCo',
    'PAPYAN_RECAPTCHA_HOSTNAMES' => 'papyan.yota.am',
];
