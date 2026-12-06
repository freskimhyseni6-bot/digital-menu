<?php
require_once __DIR__ . '/../config.php';
send_no_store();

// Logout is a POST with a CSRF token (the Logout button in the admin bar).
if (!is_post()) {
    redirect(is_admin_logged_in() ? 'dashboard.php' : 'login.php');
}
csrf_verify();

$_SESSION = [];
session_regenerate_id(true);
flash_set('success', 'You have been signed out.');
redirect('login.php');
