<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

date_default_timezone_set('Asia/Ho_Chi_Minh');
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
// $PRODUCTS: mọi sản phẩm theo mã. Mã lấy từ 'slug', tên file ảnh, hoặc mã danh mục + số thứ tự (dao-phay-1).
$PRODUCTS = [];
foreach ($CATALOG['categories'] as $cid => &$cat) {
    $cat['group'] ??= 'dung-cu';
    foreach ($cat['products'] as $i => &$p) {
        $slug = $p['slug'] ?? (empty($p['image']) ? '' : pathinfo($p['image'], PATHINFO_FILENAME));
        if ($slug === '' || isset($PRODUCTS[$slug])) {
            $slug = $cid . '-' . ($i + 1);
        }
        $p['slug'] = $slug;
        $p['cat'] = $cid;
        $PRODUCTS[$slug] = $p;
    }
    unset($p);
}
unset($cid, $cat, $slug, $i);
$USES = require __DIR__ . '/../data/ung-dung.php';

$C = $CONFIG['company'];
if (LANG === 'en') {
    foreach (['address', 'working_hours'] as $k) {
        if (!empty($C[$k . '_en'])) {
            $C[$k] = $C[$k . '_en'];
        }
    }
}

require_once __DIR__ . '/icons.php';
require_once __DIR__ . '/parts.php';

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

/** Link trang chi tiết của một sản phẩm */
function product_url(array $p): string
{
    return url('chi-tiet.php?sp=' . urlencode($p['slug']));
}

/** Link tới form báo giá, điền sẵn tên sản phẩm hoặc nhu cầu */
function quote_url(string $about = ''): string
{
    return url('lien-he.php' . ($about === '' ? '' : '?san-pham=' . urlencode($about)) . '#bao-gia');
}

/** Đường dẫn ảnh sản phẩm ('' nếu không có). $large: ảnh lớn trong products/lg/ nếu có. */
function product_img(array $p, bool $large = false): string
{
    if (empty($p['image'])) {
        return '';
    }
    $lg = 'assets/img/products/lg/' . $p['image'];
    return $large && is_file(__DIR__ . '/../' . $lg) ? $lg : 'assets/img/products/' . $p['image'];
}

/** Tên sản phẩm bỏ tên hãng ở đầu: "Dobot CR10A" → "CR10A" */
function short_name(string $name): string
{
    return preg_replace('/^(Dobot|FAIRINO|SmartMore)\s+/i', '', $name);
}

/**
 * Các robot có đủ tải trọng và tầm với, xếp từ nhỏ đến lớn (bảng chọn robot).
 * Sản phẩm gồm nhiều cỡ ("5 / 10 / 20 kg") được tách thành từng dòng.
 */
function robot_list(): array
{
    global $CATALOG;
    $nums = function (string $s): array {
        $s = preg_replace('/\(.*$/', '', $s);
        preg_match_all('/\d+(?:\.\d+)?/', $s, $m);
        $g = (bool)preg_match('/\d\s*g\b/', $s);
        return array_map(fn($n) => $g ? $n / 1000 : (float)$n, $m[0]);
    };
    $list = [];
    foreach ($CATALOG['categories'] as $cat) {
        if (empty($cat['chon'])) {
            continue;
        }
        foreach ($cat['products'] as $p) {
            $kg = $nums($p['specs'][tr('Tải trọng', 'Payload')] ?? '');
            $mm = $nums($p['specs'][tr('Tầm với', 'Reach')] ?? '');
            $lap = explode(' / ', $p['specs'][tr('Độ lặp lại', 'Repeatability')] ?? '');
            if (!$kg || count($kg) !== count($mm)) {
                continue;
            }
            $names = explode(' / ', preg_match('/\((.+ \/ .+)\)/', $p['name'], $m) ? $m[1] : $p['name']);
            foreach ($kg as $i => $n) {
                $list[] = ['p' => $p, 'brand' => $cat['group'], 'kg' => $n, 'mm' => $mm[$i],
                           'name' => short_name(count($names) === count($kg) ? $names[$i] : $p['name']),
                           'lap' => count($lap) === count($kg) && $lap[$i] !== '' ? str_replace(' mm', '', $lap[$i]) . ' mm' : ''];
            }
        }
    }
    usort($list, fn($a, $b) => [$a['kg'], $a['mm']] <=> [$b['kg'], $b['mm']]);
    return $list;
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
            $pdo->exec("SET time_zone = '+07:00'"); // ghi giờ Việt Nam dù hosting ở nước nào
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
