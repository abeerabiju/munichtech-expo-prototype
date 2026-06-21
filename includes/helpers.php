<?php
/**
 * Small helper set used across templates.
 * Kept free of side-effects so templates remain easy to read.
 */

declare(strict_types=1);

/** Safe HTML-escape */
function e(?string $v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Load a JSON data file from /data */
function load_data(string $name): array
{
    $file = DATA_PATH . '/' . basename($name) . '.json';
    if (!is_file($file)) return [];
    $raw = file_get_contents($file);
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

/** Append a submission record to the local JSON store (poor man's DB) */
function store_submission(string $bucket, array $record): bool
{
    if (!is_dir(STORAGE_PATH)) @mkdir(STORAGE_PATH, 0775, true);
    $file = STORAGE_PATH . '/' . basename($bucket) . '.json';
    $existing = [];
    if (is_file($file)) {
        $decoded = json_decode((string)file_get_contents($file), true);
        if (is_array($decoded)) $existing = $decoded;
    }
    $record['_id']         = bin2hex(random_bytes(6));
    $record['_received']   = date(DATE_ATOM);
    $record['_ip']         = $_SERVER['REMOTE_ADDR'] ?? null;
    $existing[] = $record;
    return (bool) file_put_contents($file, json_encode($existing, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

/** Return the active nav item for highlighting */
function is_active(string $slug, string $match): string
{
    return $slug === $match ? 'is-active' : '';
}

/** URL helper — respects subfolder hosting */
function url(string $path = '/'): string
{
    static $base = null;
    if ($base === null) {
        $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
    }
    if ($path === '/') return $base . '/' ?: '/';
    return $base . $path;
}

/** Lightweight CSRF token — one per session */
function csrf_token(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['_csrf'];
}

function csrf_valid(?string $token): bool
{
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    return !empty($_SESSION['_csrf']) && is_string($token) && hash_equals($_SESSION['_csrf'], $token);
}

/** Pretty price */
function price(string $amount): string
{
    if ($amount === 'Free' || $amount === 'FREE') return '<span class="price-free">Free</span>';
    return '<span class="price-value">' . e($amount) . '</span>';
}

/** Render an edition chip */
function edition_chip(string $year): string
{
    $theme = $year === '2026' ? 'chip--2026' : 'chip--2027';
    return '<span class="chip ' . $theme . '">' . e($year) . ' · ' . ($year === '2026' ? 'Local' : 'Flagship') . '</span>';
}
