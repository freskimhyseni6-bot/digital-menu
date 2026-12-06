<?php
/**
 * config.php  -  local settings (Laragon defaults, no real credentials)
 *
 * This file is listed in .gitignore and must NEVER be uploaded to GitHub.
 * On a live host, edit the values below with your hosting database details.
 */

// ---- Database ------------------------------------------------------------
define('DB_HOST',    'localhost');
define('DB_NAME',    'menu_db');
define('DB_USER',    'root');     // Laragon default user
define('DB_PASS',    '');         // Laragon default: empty password
define('DB_CHARSET', 'utf8mb4');

// ---- Restaurant branding -------------------------------------------------
define('RESTAURANT_NAME',    'Orbis Kitchen');
define('RESTAURANT_TAGLINE', 'World flavours, one table.');

// ---- Debug (keep false on a live website) ----------------------------------
define('APP_DEBUG', false);

require_once __DIR__ . '/includes/functions.php';
