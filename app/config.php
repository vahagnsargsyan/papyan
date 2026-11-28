<?php

declare(strict_types=1);

if (!defined('COMMUNITY_APP')) {
    http_response_code(404);
    exit;
}

// Deployment placeholders only. Keep this file protected by the app access rules.
return [
    'database' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => '',
        'username' => '',
        'password' => '',
    ],
    'recaptcha' => [
        'site_key' => '6LfD_y8uAAAAAItMzMQ2CVFOB-HIC0AstI5Lalwl',
        'secret_key' => '6LfD_y8uAAAAAOilhMAOofufY-MpJ2WqeXY1o6ru',
        'allowed_hostnames' => ['norhachn.yota.am'],
    ],
];
