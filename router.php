<?php

declare(strict_types=1);

// Local development only: .htaccess is ignored by PHP's built-in server.
if (PHP_SAPI !== 'cli-server') {
    http_response_code(404);
    exit;
}

$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
if (in_array($path, ['/', '/index.php'], true)) {
    require __DIR__ . '/index.php';
    return true;
}
if ($path === '/submit.php') {
    require __DIR__ . '/submit.php';
    return true;
}

// Only public image/CSS assets may bypass the router. Resolve before checking
// containment so encoded traversal and symlinks cannot expose private files.
$assetRoot = realpath(__DIR__ . '/assets');
$file = realpath(__DIR__ . $path);
if (str_starts_with($path, '/assets/') && $assetRoot !== false && $file !== false
    && str_starts_with($file, $assetRoot . DIRECTORY_SEPARATOR) && is_file($file)
    && in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['css', 'jpg', 'jpeg', 'png', 'webp', 'svg', 'ico'], true)) {
    $types = ['css' => 'text/css; charset=UTF-8', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg',
        'png' => 'image/png', 'webp' => 'image/webp', 'svg' => 'image/svg+xml', 'ico' => 'image/x-icon'];
    header('Content-Type: ' . $types[strtolower(pathinfo($file, PATHINFO_EXTENSION))]);
    header('X-Content-Type-Options: nosniff');
    readfile($file);
    return true;
}

http_response_code(404);
header('Content-Type: text/plain; charset=UTF-8');
echo 'Not found';
return true;
