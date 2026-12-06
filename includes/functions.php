<?php
/**
 * includes/functions.php
 * Shared helpers: sessions, PDO connection, CSRF, validation, flash messages.
 * Loaded automatically by config.php.
 */

if (!defined('DB_NAME')) {
    http_response_code(403);
    exit('Direct access is not allowed.');
}

error_reporting(E_ALL);
ini_set('display_errors', APP_DEBUG ? '1' : '0');
ini_set('log_errors', '1');

/* ---------------------------------------------------------------------------
 * Output escaping
 * ------------------------------------------------------------------------- */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function format_price($price): string
{
    return '€' . number_format((float) $price, 2, '.', ',');
}

/* ---------------------------------------------------------------------------
 * Friendly error pages (never leak technical details)
 * ------------------------------------------------------------------------- */
function fail_page(int $code, string $title, string $message): void
{
    if (!headers_sent()) {
        http_response_code($code);
    }
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1">'
        . '<title>' . e($title) . '</title>'
        . '<style>body{font-family:Georgia,serif;background:#faf6ef;color:#1c1917;display:grid;place-items:center;min-height:100vh;margin:0;padding:1rem}'
        . '.b{max-width:30rem;background:#fff;border:1px solid #eadfce;border-radius:14px;padding:2rem;text-align:center}'
        . 'h1{margin:0 0 .5rem}a{color:#8f6a2a}</style></head><body><div class="b"><h1>' . e($title) . '</h1><p>' . e($message) . '</p>'
        . '<p><a href="javascript:history.back()">&larr; Go back</a></p></div></body></html>';
    exit;
}

set_exception_handler(function ($ex) {
    error_log('[menu_db app] ' . get_class($ex) . ': ' . $ex->getMessage());
    $msg = 'Something went wrong on our side. Please try again in a moment.';
    if (APP_DEBUG) {
        $msg .= ' [' . $ex->getMessage() . ']';
    }
    fail_page(500, 'Service unavailable', $msg);
});

/* ---------------------------------------------------------------------------
 * Security headers + session
 * ------------------------------------------------------------------------- */
function is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
}

if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_name('MENUSESSID');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function send_no_store(): void
{
    if (!headers_sent()) {
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
    }
}

/* ---------------------------------------------------------------------------
 * Database (PDO)
 * ------------------------------------------------------------------------- */
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $host = getenv('DB_HOST') ?: (defined('DB_HOST') ? DB_HOST : 'db.fr-roub1.bengt.wasmernet.com');
        $port = getenv('DB_PORT') ?: (defined('DB_PORT') ? DB_PORT : '20184');
        $name = getenv('DB_NAME') ?: (defined('DB_NAME') ? DB_NAME : 'db_cd849fe8');
        $user = getenv('DB_USERNAME') ?: (defined('DB_USER') ? DB_USER : 'user_0b11f4ed');
        $pass = getenv('DB_PASSWORD') ?: (defined('DB_PASS') ? DB_PASS : '');
        $charset = defined('DB_CHARSET') ? DB_CHARSET : 'utf8mb4';

        $dsn = "mysql:host={$host};port={$port};dbname={$name};charset={$charset}";
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}

function get_categories(): array
{
    $stmt = db()->prepare('SELECT id, name FROM categories ORDER BY id ASC');
    $stmt->execute();
    return $stmt->fetchAll();
}

/* ---------------------------------------------------------------------------
 * Navigation / flash messages
 * ------------------------------------------------------------------------- */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function flash_set(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type === 'error' ? 'error' : 'success', 'message' => $message];
}

function flash_render(): string
{
    if (empty($_SESSION['flash'])) {
        return '';
    }
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return '<div class="alert alert-' . e($f['type']) . '" role="alert">' . e($f['message']) . '</div>';
}

/* ---------------------------------------------------------------------------
 * Authentication
 * ------------------------------------------------------------------------- */
function is_admin_logged_in(): bool
{
    return !empty($_SESSION['admin_id']);
}

/** Call at the top of every protected admin page. */
function require_admin(): void
{
    send_no_store();
    if (!is_admin_logged_in()) {
        redirect('login.php');
    }
}

/* ---------------------------------------------------------------------------
 * CSRF protection
 * ------------------------------------------------------------------------- */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/** Stops the request with HTTP 403 unless a valid token was posted. */
function csrf_verify(): void
{
    $sent = $_POST['csrf_token'] ?? '';
    if (!is_string($sent) || $sent === '' || !hash_equals(csrf_token(), $sent)) {
        fail_page(403, 'Request blocked', 'Your session expired or the security token was invalid. Please go back, refresh the page and try again.');
    }
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

/* ---------------------------------------------------------------------------
 * Input helpers + validation
 * ------------------------------------------------------------------------- */
function input_str(array $source, string $key): string
{
    return (isset($source[$key]) && is_string($source[$key])) ? trim($source[$key]) : '';
}

function str_len(string $s): int
{
    return function_exists('mb_strlen') ? mb_strlen($s, 'UTF-8') : strlen($s);
}

function has_control_chars(string $s): bool
{
    for ($i = 0, $len = strlen($s); $i < $len; $i++) {
        $ord = ord($s[$i]);
        if ($ord < 32 || $ord === 127) {
            return true;
        }
    }
    return false;
}

function is_valid_id($value): bool
{
    return is_string($value) && ctype_digit($value) && (int) $value > 0 && strlen($value) <= 10;
}

/** Returns an error message, or '' when the category name is valid. */
function validate_category_name(string $name): string
{
    if ($name === '') {
        return 'Please enter a category name.';
    }
    if (!preg_match('//u', $name)) {
        return 'The category name contains invalid characters.';
    }
    if (str_len($name) > 60) {
        return 'The category name must be 60 characters or fewer.';
    }
    if (has_control_chars($name)) {
        return 'The category name contains invalid characters.';
    }
    return '';
}

function category_name_exists(string $name, int $excludeId = 0): bool
{
    $stmt = db()->prepare('SELECT COUNT(*) FROM categories WHERE name = :name AND id <> :id');
    $stmt->execute([':name' => $name, ':id' => $excludeId]);
    return (int) $stmt->fetchColumn() > 0;
}

function category_exists(int $id): bool
{
    $stmt = db()->prepare('SELECT COUNT(*) FROM categories WHERE id = :id');
    $stmt->execute([':id' => $id]);
    return (int) $stmt->fetchColumn() > 0;
}

/**
 * Validates a menu item form.
 * Returns ['errors' => [field => message], 'clean' => [name, description, price, category_id]]
 */
function validate_item(array $in): array
{
    $errors = [];

    $name  = input_str($in, 'name');
    $desc  = input_str($in, 'description');
    $price = str_replace(',', '.', input_str($in, 'price'));
    $catId = input_str($in, 'category_id');

    // Name
    if ($name === '') {
        $errors['name'] = 'Please enter the item name.';
    } elseif (!preg_match('//u', $name) || has_control_chars($name)) {
        $errors['name'] = 'The name contains invalid characters.';
    } elseif (str_len($name) > 100) {
        $errors['name'] = 'The name must be 100 characters or fewer.';
    }

    // Description (optional, single paragraph)
    if (!preg_match('//u', $desc)) {
        $errors['description'] = 'The description contains invalid characters.';
    } else {
        $desc = trim((string) preg_replace('/\s+/u', ' ', $desc));
        if (str_len($desc) > 255) {
            $errors['description'] = 'The description must be 255 characters or fewer.';
        }
    }

    // Price
    $priceOut = $price;
    if ($price === '') {
        $errors['price'] = 'Please enter the price.';
    } elseif (!is_numeric($price)) {
        $errors['price'] = 'The price must be a number, for example 9.50.';
    } elseif ((float) $price < 0) {
        $errors['price'] = 'The price cannot be negative.';
    } elseif (!preg_match('/^\d+(\.\d{1,2})?$/', $price)) {
        $errors['price'] = 'Enter the price as a plain number with at most two decimals, for example 9.50.';
    } elseif ((float) $price > 999999.99) {
        $errors['price'] = 'The price is too large.';
    } else {
        $priceOut = number_format((float) $price, 2, '.', '');
    }

    // Category
    if (!is_valid_id($catId) || !category_exists((int) $catId)) {
        $errors['category_id'] = 'Please choose a category from the list.';
    }

    return [
        'errors' => $errors,
        'clean'  => [
            'name'        => $name,
            'description' => $desc,
            'price'       => $priceOut,
            'category_id' => $catId,
        ],
    ];
}
