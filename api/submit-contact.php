<?php
/**
 * POST /api/submit-contact.php
 * General-purpose contact + application intake.
 * Handles Contact form, Talent, Research, Speaker categories — all share the same shape.
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/helpers.php';

header('Content-Type: application/json; charset=utf-8');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Method not allowed']);
    exit;
}

if (!csrf_valid($_POST['_csrf'] ?? null)) {
    http_response_code(419);
    echo json_encode(['ok' => false, 'message' => 'Session expired. Please refresh the page.']);
    exit;
}

$errors = [];
$required = ['name', 'email'];
foreach ($required as $f) {
    if (trim((string)($_POST[$f] ?? '')) === '') $errors[] = $f;
}
if (!filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL)) $errors[] = 'email';
if (($_POST['category'] ?? 'General') !== 'Talent' && trim((string)($_POST['message'] ?? '')) === '') {
    $errors[] = 'message';
}

if ($errors) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Please check these fields: ' . implode(', ', array_unique($errors))]);
    exit;
}

$record = [
    'type'        => 'contact',
    'category'    => trim((string)($_POST['category'] ?? 'General')),
    'name'        => trim((string)$_POST['name']),
    'email'       => trim((string)$_POST['email']),
    'company'     => trim((string)($_POST['company']    ?? '')),
    'role'        => trim((string)($_POST['role']       ?? '')),
    'university'  => trim((string)($_POST['university'] ?? '')),
    'looking_for' => trim((string)($_POST['looking_for']?? '')),
    'message'     => trim((string)($_POST['message']    ?? '')),
];

$ok = store_submission('contact-received', $record);

$isFetch = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch';
if ($isFetch) {
    echo json_encode([
        'ok'      => $ok,
        'message' => $ok
            ? 'Thanks — we\'ve got it. We reply from a real account within 48h for sponsors and press, 5 working days otherwise.'
            : 'Could not save your message. Please email hello@munichtechexpo.com directly.',
    ]);
    exit;
}

if ($ok) header('Location: ' . url('/thank-you'));
else    header('Location: ' . url('/contact') . '?error=1');
exit;
