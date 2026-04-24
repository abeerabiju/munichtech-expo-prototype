<?php
/**
 * Dev router for PHP's built-in server.
 * Usage:   php -S localhost:8000 router.php
 *
 * Real files in /assets, /data and /api are served verbatim.
 * Everything else is routed through index.php.
 */

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = __DIR__ . $path;

if ($path !== '/' && is_file($file)) {
    return false; // let the built-in server serve the static file
}

require __DIR__ . '/index.php';
