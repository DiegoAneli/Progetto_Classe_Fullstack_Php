<?php

/*
 * Template di configurazione — Mentoring_Platform
 *
 * Copia questo file in config/config.php e popola i valori reali.
 * config.php NON deve mai essere committato: è escluso da .gitignore.
 */

// --- Credenziali database ---
define('DB_HOST',    'localhost');
define('DB_NAME',    'mentoring_platform');
define('DB_USER',    'CHANGE_ME');
define('DB_PASS',    'CHANGE_ME');
define('DB_CHARSET', 'utf8mb4');

// --- URL base dell'applicazione (senza slash finale) ---
// Scenario A (subfolder, niente vhost): '/Layout_Website/public'
// Scenario B (vhost mentoring.local):   '' (stringa vuota)
if (!defined('BASE_URL')) {
    define('BASE_URL', '/Layout_Website/public');
}

// --- Ambiente ---
// 'dev' mostra stack trace; 'prod' mostra "Internal Server Error"
if (!defined('APP_ENV')) {
    define('APP_ENV', 'dev');
}

// --- Directory log (fuori dal document root public/) ---
if (!defined('LOG_DIR')) {
    define('LOG_DIR', __DIR__ . '/../logs');
}

// --- Content Security Policy ---
// 'report-only' logga violazioni senza bloccare (default sicuro per primo deploy)
// 'enforce' blocca attivamente le violazioni (dopo verifica log)
if (!defined('CSP_ENFORCE')) {
    define('CSP_ENFORCE', 'report-only');
}

// --- Rate limiting ---
// Impostare false per disabilitare in ambienti di test/sviluppo
if (!defined('RATE_LIMIT_ENABLED')) {
    define('RATE_LIMIT_ENABLED', true);
}
