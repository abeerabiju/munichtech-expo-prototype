<?php
/**
 * MunichTech EXPO — Front Controller
 * Single entry point. Maps clean URLs to page templates.
 * No framework: keeps the mental model small and the deliverable easy to audit.
 */

declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/helpers.php';

// Route resolution --------------------------------------------------------
$request = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$request = rtrim($request, '/') ?: '/';

// Strip base path if hosted in a subfolder (e.g. /munichtech-expo/)
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
if ($basePath && str_starts_with($request, $basePath)) {
    $request = substr($request, strlen($basePath)) ?: '/';
}

$routes = [
    '/'                    => 'home',
    '/about'               => 'about',
    '/event'               => 'event-details',
    '/agenda'              => 'agenda',
    '/speakers'            => 'speakers',
    '/sponsors'            => 'sponsors',
    '/exhibitors'          => 'exhibitors',
    '/tickets'             => 'tickets',
    '/hackathon'           => 'hackathon',
    '/hackathon/submit'    => 'challenge-submission',
    '/startups'            => 'startups',
    '/talent'              => 'talent',
    '/research'            => 'research',
    '/contact'             => 'contact',
    '/thank-you'           => 'thank-you',
];

$page = $routes[$request] ?? null;

if ($page === null) {
    http_response_code(404);
    $page = '404';
}

// Page data — each page can override this via $pageMeta before the header renders.
$pageMeta = [
    'title'       => 'MunichTech EXPO — Europe\'s Applied Innovation Stage',
    'description' => 'A two-step platform for innovators, startups, researchers and enterprises. Local edition Sept 2026. Flagship March 2027.',
    'slug'        => $page,
];

$template = __DIR__ . "/pages/{$page}.php";
if (!is_file($template)) {
    http_response_code(404);
    $template = __DIR__ . '/pages/404.php';
    $pageMeta['slug'] = '404';
}

require __DIR__ . '/includes/header.php';
require $template;
require __DIR__ . '/includes/footer.php';
