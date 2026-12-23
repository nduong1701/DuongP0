<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

$CONFIG  = require __DIR__ . '/../config.php';
// Cho phép chạy thử không cần MySQL: đặt biến môi trường RYVINA_DB_DRIVER=sqlite
if (getenv('RYVINA_DB_DRIVER')) {
    $CONFIG['db']['driver'] = getenv('RYVINA_DB_DRIVER');
}

/* ---------------- Ngôn ngữ (Tiếng Việt / English) ----------------
 * ?lang=en hoặc ?lang=vi trên URL; lựa chọn được ghi nhớ bằng cookie.
 * Trang quản trị luôn dùng tiếng Việt.
 */
const LANGS = ['vi' => 'Tiếng Việt', 'en' => 'English'];
$lang = 'vi';
if (!defined('IN_ADMIN')) {
    if (isset($_GET['lang']) && is_string($_GET['lang']) && isset(LANGS[$_GET['lang']])) {
        $lang = $_GET['lang'];
        setcookie('lang', $lang, ['expires' => time() + 31536000, 'path' => '/', 'samesite' => 'Lax']);
    } elseif (isset($_COOKIE['lang']) && is_string($_COOKIE['lang']) && isset(LANGS[$_COOKIE['lang']])) {
        $lang = $_COOKIE['lang'];
    }
}
define('LANG', $lang);

$CATALOG = require __DIR__ . '/../data/' . (LANG === 'en' ? 'catalog.en.php' : 'catalog.php');
foreach ($CATALOG['categories'] as $slug => $cat) {
    $CATALOG['categories'][$slug]['group'] = $cat['group'] ?? 'dung-cu';
}
unset($slug, $cat);

$C = $CONFIG['company'];
if (LANG === 'en') {
    foreach (['address', 'working_hours'] as $k) {
        if (!empty($C[$k . '_en'])) {
            $C[$k] = $C[$k . '_en'];
        }
    }
}

require_once __DIR__ . '/icons.php';

/** Chọn chuỗi theo ngôn ngữ hiện tại: tr('Tiếng Việt', 'English') */
function tr(string $vi, string $en): string
{
    return LANG === 'en' ? $en : $vi;
}

/**
 * Tạo link nội bộ giữ nguyên ngôn ngữ đang xem.
 * url('san-pham.php?danh-muc=x#top') → 'san-pham.php?danh-muc=x&lang=en#top' khi đang ở bản tiếng Anh.
 * Tham số $forLang để tạo link sang ngôn ngữ khác (nút chuyển ngôn ngữ, hreflang).
 */
function url(string $path, ?string $forLang = null): string
{
    $l = $forLang ?? LANG;
    $frag = '';
    if (($p = strpos($path, '#')) !== false) {
        $frag = substr($path, $p);
        $path = substr($path, 0, $p);
    }
    if ($l === 'en' || $forLang !== null) {
        $path .= (str_contains($path, '?') ? '&' : '?') . 'lang=' . $l;
    }
    return base_url($path) . $frag;
}

/** Biến link tương đối thành tuyệt đối (dùng cho thẻ hreflang) */
function abs_url(string $rel): string
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    $host  = preg_replace('/[^A-Za-z0-9.\-:\[\]]/', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
    $dir   = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    return ($https ? 'https' : 'http') . '://' . $host . $dir . '/' . $rel;
}

/** URL trang hiện tại ở ngôn ngữ khác (giữ các tham số khác như danh-muc) */
function current_url_for(string $l): string
{
    $q = $_GET;
    unset($q['lang']);
    $q['lang'] = $l;
    return basename($_SERVER['SCRIPT_NAME'] ?? 'index.php') . '?' . http_build_query($q);
}

/** Các danh mục thuộc một nhóm hãng (dobot, fairino, smartmore, dung-cu) */
function group_cats(string $group): array
{
    global $CATALOG;
    return array_filter($CATALOG['categories'], fn($c) => $c['group'] === $group);
}

/** Escape output */
function e(?string $s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Lấy chuỗi từ $_GET/$_POST; trả về '' nếu thiếu hoặc bị gửi dạng mảng (vd. ten[]=x) */
function input_str(array $src, string $key): string
{
    $v = $src[$key] ?? '';
    return is_string($v) ? $v : '';
}

/** CSRF token */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_check(string $token): bool
{
    return !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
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
                product TEXT, quantity TEXT, message TEXT, lang TEXT NOT NULL DEFAULT "vi",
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

/** Link tới file tĩnh kèm phiên bản, để trình duyệt tải lại ngay khi file thay đổi */
function asset(string $path): string
{
    return base_url($path) . '?v=' . (int)@filemtime(__DIR__ . '/../' . $path);
}

function years_in_business(): int
{
    global $C;
    return max(1, (int)date('Y') - (int)$C['founded_year']);
}
