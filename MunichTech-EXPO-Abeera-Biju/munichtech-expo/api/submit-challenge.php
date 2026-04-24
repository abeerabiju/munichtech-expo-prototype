<?php
/**
 * POST /api/submit-challenge.php
 * Accepts a company challenge submission, validates, persists to JSON.
 * Responds with JSON when called via fetch; redirects otherwise.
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

// Anti-CSRF -------------------------------------------------------------
if (!csrf_valid($_POST['_csrf'] ?? null)) {
    http_response_code(419);
    echo json_encode(['ok' => false, 'message' => 'Session expired. Please refresh the page.']);
    exit;
}

// Validation ------------------------------------------------------------
$required = ['company', 'contact', 'email', 'title', 'description', 'sector', 'edition', 'solution', 'participants', 'mentor', 'prize'];
$errors = [];
foreach ($required as $f) {
    if (trim((string)($_POST[$f] ?? '')) === '') $errors[] = $f;
}
if (!filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'email';
}

if ($errors) {
    http_response_code(422);
    echo json_encode([
        'ok' => false,
        'message' => 'Please check these fields: ' . implode(', ', array_unique($errors)),
    ]);
    exit;
}

// Persist ---------------------------------------------------------------
$record = [
    'type'         => 'challenge',
    'company'      => trim((string)$_POST['company']),
    'website'      => trim((string)($_POST['website'] ?? '')),
    'contact'      => trim((string)$_POST['contact']),
    'email'        => trim((string)$_POST['email']),
    'title'        => trim((string)$_POST['title']),
    'description'  => trim((string)$_POST['description']),
    'sector'       => trim((string)$_POST['sector']),
    'edition'      => trim((string)$_POST['edition']),
    'solution'     => trim((string)$_POST['solution']),
    'participants' => trim((string)$_POST['participants']),
    'mentor'       => trim((string)$_POST['mentor']),
    'prize'        => trim((string)$_POST['prize']),
    'followup'     => trim((string)($_POST['followup'] ?? '')),
];

$ok = store_submission('challenges-received', $record);

// Respond ---------------------------------------------------------------
$isFetch = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch';
if ($isFetch) {
    echo json_encode([
        'ok'      => $ok,
        'message' => $ok
            ? 'Challenge received. We review submissions every Monday — expect a reply within 7 working days.'
            : 'We could not save your submission. Please try again or email hello@munichtechexpo.com.',
    ]);
    exit;
}

// Non-JS fallback
if ($ok) {
    header('Location: ' . url('/thank-you'));
} else {
    header('Location: ' . url('/hackathon/submit') . '?error=1');
}
exit;
