<?php
/** Shared admin layout (top). Expects $pageTitle to be set. */
if (!defined('DB_NAME')) { http_response_code(403); exit('Direct access is not allowed.'); }
$pageTitle = isset($pageTitle) ? $pageTitle : 'Dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($pageTitle) ?> – <?= e(RESTAURANT_NAME) ?> Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin">
<header class="admin-bar">
    <div class="container admin-bar-inner">
        <a class="brand" href="dashboard.php"><?= e(RESTAURANT_NAME) ?> <small>Admin</small></a>
        <nav class="admin-nav" aria-label="Admin navigation">
            <a href="dashboard.php">Dashboard</a>
            <a href="add.php">Add item</a>
            <a href="../index.php" target="_blank" rel="noopener">View menu</a>
            <form method="post" action="logout.php" class="inline-form">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-ghost btn-sm">Logout (<?= e($_SESSION['admin_username'] ?? 'admin') ?>)</button>
            </form>
        </nav>
    </div>
</header>
<main class="container admin-main">
