<?php
// Application configuration
define('APP_NAME', 'Sistema de Gestión Territorial Educativa');
define('APP_VERSION', '2.0');
define('APP_URL', 'http://localhost:5000');

// Database configuration from environment
$DATABASE_CONFIG = [
    'host' => $_ENV['PGHOST'] ?? 'localhost',
    'port' => $_ENV['PGPORT'] ?? '5432',
    'database' => $_ENV['PGDATABASE'] ?? 'bootcamp',
    'username' => $_ENV['PGUSER'] ?? 'estudiante',
    'password' => $_ENV['PGPASSWORD'] ?? 'bootcamp2025'
];

// Default admin credentials - REMOVED: Now using database authentication
// define('DEFAULT_ADMIN_USER', 'admin');
// define('DEFAULT_ADMIN_PASS', 'admin123');

// Development mode
define('DEVELOPMENT_MODE', true);


// Error reporting
if (DEVELOPMENT_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Timezone
date_default_timezone_set('America/El_Salvador');

// Google OAuth (if needed)
define('GOOGLE_CLIENT_ID', $_ENV['GOOGLE_CLIENT_ID'] ?? '');
define('GOOGLE_CLIENT_SECRET', $_ENV['GOOGLE_CLIENT_SECRET'] ?? '');
?>
