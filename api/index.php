<?php

$root = dirname(__DIR__);
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = rawurldecode($path);

if ($path === '/' || $path === '/index.php') {
    require $root . '/index.php';
    return;
}

$staticMimeTypes = [
    'css' => 'text/css; charset=utf-8',
    'js' => 'application/javascript; charset=utf-8',
    'png' => 'image/png',
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'gif' => 'image/gif',
    'webp' => 'image/webp',
    'svg' => 'image/svg+xml',
    'ico' => 'image/x-icon',
    'xml' => 'application/xml; charset=utf-8',
    'txt' => 'text/plain; charset=utf-8',
];

if (preg_match('#^/(assets|uploads)/#', $path) || in_array($path, ['/robots.txt', '/sitemap.xml'], true)) {
    $file = realpath($root . $path);
    if ($file && str_starts_with($file, $root) && is_file($file)) {
        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        header('Content-Type: ' . ($staticMimeTypes[$extension] ?? 'application/octet-stream'));
        readfile($file);
        return;
    }
}

if (preg_match('#^/property/([a-z0-9-]+)/?$#', $path, $matches)) {
    $_GET['slug'] = $matches[1];
    require $root . '/property/detail.php';
    return;
}

$allowedPages = [
    '/about.php' => '/about.php',
    '/agents.php' => '/agents.php',
    '/contact.php' => '/contact.php',
    '/properties.php' => '/properties.php',
    '/property-detail.php' => '/property-detail.php',
    '/property/detail.php' => '/property/detail.php',
    '/admin/dashboard.php' => '/admin/dashboard.php',
    '/admin/login.php' => '/admin/login.php',
    '/admin/logout.php' => '/admin/logout.php',
    '/admin/properties.php' => '/admin/properties.php',
    '/admin/property-add.php' => '/admin/property-add.php',
    '/admin/property-edit.php' => '/admin/property-edit.php',
    '/admin/agents.php' => '/admin/agents.php',
    '/admin/testimonials.php' => '/admin/testimonials.php',
];

if (isset($allowedPages[$path])) {
    require $root . $allowedPages[$path];
    return;
}

http_response_code(404);
require $root . '/index.php';
