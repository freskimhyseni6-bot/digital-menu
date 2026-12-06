<?php
require_once __DIR__ . '/../config.php';
send_no_store();

if (is_admin_logged_in()) {
    redirect('dashboard.php');
}

$error    = '';
$username = '';
$maxTries = 5;
$lockSecs = 60;

if (is_post()) {
    csrf_verify();

    $username = input_str($_POST, 'username');
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';

    if (!empty($_SESSION['lock_until']) && $_SESSION['lock_until'] > time()) {
        $error = 'Too many failed attempts. Please wait a minute and try again.';
    } elseif ($username === '' || $password === '') {
        $error = 'Please enter your username and password.';
    } elseif (str_len($username) > 50 || strlen($password) > 200) {
        $error = 'Invalid username or password.';
    } else {
        $stmt = db()->prepare('SELECT id, username, password_hash FROM admins WHERE username = :u LIMIT 1');
        $stmt->execute([':u' => $username]);
        $admin = $stmt->fetch();

        // Always run password_verify so response time does not reveal valid usernames
        $hash  = $admin ? $admin['password_hash'] : '$2y$10$TpMNR2smKaby2VP6pDjb8eel4LDuU/nE47lEl.3JoD9EfgLMWN3J6';
        $valid = password_verify($password, $hash);

        if ($admin && $valid) {
            session_regenerate_id(true);
            unset($_SESSION['csrf_token'], $_SESSION['login_fails'], $_SESSION['lock_until']);
            $_SESSION['admin_id']       = (int) $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];

            if (password_needs_rehash($admin['password_hash'], PASSWORD_DEFAULT)) {
                $upd = db()->prepare('UPDATE admins SET password_hash = :h WHERE id = :id');
                $upd->execute([':h' => password_hash($password, PASSWORD_DEFAULT), ':id' => $admin['id']]);
            }
            redirect('dashboard.php');
        }

        usleep(300000);
        $_SESSION['login_fails'] = (isset($_SESSION['login_fails']) ? (int) $_SESSION['login_fails'] : 0) + 1;
        if ($_SESSION['login_fails'] >= $maxTries) {
            $_SESSION['lock_until']  = time() + $lockSecs;
            $_SESSION['login_fails'] = 0;
        }
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin login – <?= e(RESTAURANT_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="login-page">
<main class="login-card">
    <p class="eyebrow">Staff area</p>
    <h1><?= e(RESTAURANT_NAME) ?></h1>
    <p class="muted">Sign in to manage the menu.</p>

    <?= flash_render() ?>
    <?php if ($error !== ''): ?>
        <div class="alert alert-error" role="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="login.php" class="form" autocomplete="off">
        <?= csrf_field() ?>
        <div class="field">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" maxlength="50" required autofocus value="<?= e($username) ?>">
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required autocomplete="current-password">
        </div>
        <button type="submit" class="btn btn-gold btn-block">Sign in</button>
    </form>
    <p class="back-link"><a href="../index.php">&larr; Back to the menu</a></p>
</main>
</body>
</html>
