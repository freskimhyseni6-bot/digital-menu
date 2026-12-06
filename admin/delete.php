<?php
require_once __DIR__ . '/../config.php';
require_admin();

// Deleting is only allowed through a POST request carrying a valid CSRF token.
if (!is_post()) {
    flash_set('error', 'Items can only be deleted from the dashboard.');
    redirect('dashboard.php');
}
csrf_verify();

$idRaw = input_str($_POST, 'id');
if (!is_valid_id($idRaw)) {
    flash_set('error', 'Invalid item.');
    redirect('dashboard.php');
}

$sel = db()->prepare('SELECT name FROM menu_items WHERE id = :id');
$sel->execute([':id' => (int) $idRaw]);
$item = $sel->fetch();

if (!$item) {
    flash_set('error', 'That item no longer exists.');
    redirect('dashboard.php');
}

$del = db()->prepare('DELETE FROM menu_items WHERE id = :id');
$del->execute([':id' => (int) $idRaw]);

flash_set('success', '“' . $item['name'] . '” was deleted.');
redirect('dashboard.php');
