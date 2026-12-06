<?php
/**
 * config.example.php  -  TEMPLATE (safe to upload to GitHub)
 *
 * 1. Copy this file and name the copy  config.php
 * 2. Fill in your own database details in config.php
 * 3. NEVER upload config.php to GitHub (it is listed in .gitignore)
 */

// ---- Database ------------------------------------------------------------
define('DB_HOST',    'localhost');            // hosting: use the "MySQL host" shown in your control panel
define('DB_NAME',    'menu_db');              // hosting: free hosts add a prefix, e.g. if0_12345678_menu_db
define('DB_USER',    'your_database_user');   // Laragon default: root
define('DB_PASS',    'your_database_password'); // Laragon default: (empty)
define('DB_CHARSET', 'utf8mb4');

// ---- Restaurant branding -------------------------------------------------
define('RESTAURANT_NAME',    'Orbis Kitchen');
define('RESTAURANT_TAGLINE', 'World flavours, one table.');

// ---- Debug (keep false on a live website) ----------------------------------
define('APP_DEBUG', false);

require_once __DIR__ . '/includes/functions.php';
