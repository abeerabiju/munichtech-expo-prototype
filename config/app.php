<?php
/**
 * Application-wide configuration.
 * Kept tiny on purpose — a 24h prototype does not need a config service.
 */

declare(strict_types=1);

// Timezone — event is in Munich
date_default_timezone_set('Europe/Berlin');

// Error handling — verbose in dev, quiet in prod
define('APP_ENV', getenv('APP_ENV') ?: 'dev');
if (APP_ENV === 'dev') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

define('APP_ROOT', dirname(__DIR__));
define('DATA_PATH', APP_ROOT . '/data');
define('STORAGE_PATH', APP_ROOT . '/storage');

// Editions — single source of truth used across every page
$EDITIONS = [
    '2026' => [
        'code'        => '2026',
        'label'       => 'Local Edition',
        'tagline'     => 'Hackathon-led · Community-first · Affordable',
        'dates'       => '20–21 September 2026',
        'city'        => 'Munich',
        'venue'       => 'TUM Innovation Hub, Garching',
        'short'       => 'A focused 2-day warm-up: hackathon, selected talks, curated networking.',
        'color'       => 'var(--edition-2026)',
        'accent'      => 'var(--edition-2026-accent)',
        'posture'     => 'local',
        'capacity'    => 1200,
    ],
    '2027' => [
        'code'        => '2027',
        'label'       => 'Flagship Edition',
        'tagline'     => 'Conference · Expo · Sponsors · Research · Talent',
        'dates'       => '3–5 March 2027',
        'city'        => 'Munich',
        'venue'       => 'Messe München, Halls A1–A4',
        'short'       => 'Three days. Full ecosystem: conference, expo, investors, research, talent hub.',
        'color'       => 'var(--edition-2027)',
        'accent'      => 'var(--edition-2027-accent)',
        'posture'     => 'flagship',
        'capacity'    => 12000,
    ],
];

// Persona tracks — drives the matchmaking feel across the site
$PERSONAS = [
    'company'    => ['label' => 'Company',    'verb' => 'Submit a challenge',     'href' => '/hackathon/submit'],
    'startup'    => ['label' => 'Startup',    'verb' => 'Apply as startup',       'href' => '/startups'],
    'investor'   => ['label' => 'Investor',   'verb' => 'Request investor pass',  'href' => '/tickets'],
    'speaker'    => ['label' => 'Speaker',    'verb' => 'Apply to speak',         'href' => '/speakers'],
    'researcher' => ['label' => 'Researcher', 'verb' => 'Submit research',        'href' => '/research'],
    'student'    => ['label' => 'Student',    'verb' => 'Join Talent Hub',        'href' => '/talent'],
    'sponsor'    => ['label' => 'Sponsor',    'verb' => 'Explore packages',       'href' => '/sponsors'],
    'exhibitor'  => ['label' => 'Exhibitor',  'verb' => 'Book a booth',           'href' => '/exhibitors'],
];
