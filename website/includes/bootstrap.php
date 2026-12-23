<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

$CONFIG  = require __DIR__ . '/../config.php';
$CATALOG = require __DIR__ . '/../data/catalog.php';
// Cho phép chạy thử không cần MySQL: đặt biến môi trường RYVINA_DB_DRIVER=sqlite
if (getenv('RYVINA_DB_DRIVER')) {
    $CONFIG['db']['driver'] = getenv('RYVINA_DB_DRIVER');
}
$C = $CONFIG['company'];

require_once __DIR__ . '/icons.php';

/** Escape output */
function e(?string $s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** CSRF token */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_check(?string $token): bool
{
    return is_string($token) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

/** Kết nối CSDL (PDO). Trả về null nếu không kết nối được. */
function db(): ?PDO
{
    static $pdo = false;
    if ($pdo !== false) {
        return $pdo;
    }
    global $CONFIG;
    $d = $CONFIG['db'];
    try {
        if ($d['driver'] === 'sqlite') {
            $pdo = new PDO('sqlite:' . $d['sqlite_path']);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->exec('CREATE TABLE IF NOT EXISTS quote_requests (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                full_name TEXT NOT NULL, company TEXT, phone TEXT NOT NULL, email TEXT,
                product TEXT, quantity TEXT, message TEXT,
                status TEXT NOT NULL DEFAULT "new", ip TEXT,
                created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP)');
        } else {
            $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $d['host'], $d['port'], $d['name']);
            $pdo = new PDO($dsn, $d['user'], $d['pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        }
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    } catch (Throwable $ex) {
        error_log('DB connection failed: ' . $ex->getMessage());
        $pdo = null;
    }
    return $pdo;
}

/** Đường dẫn tương đối tới thư mục gốc website (hỗ trợ cả /admin) */
function base_url(string $path = ''): string
{
    $depth = defined('IN_ADMIN') ? '../' : '';
    return $depth . ltrim($path, '/');
}

function years_in_business(): int
{
    global $C;
    return max(1, (int)date('Y') - (int)$C['founded_year']);
}
