<?php
/**
 * Nội dung sửa từ trang quản trị (sản phẩm, thông tin liên hệ), lưu ở data/website.json.
 * Danh mục gốc nằm trong data/hang-chinh.php, catalog.php và catalog.en.php; file JSON chỉ chứa phần
 * đã thêm hoặc sửa và được chồng lên khi hiện website. Nhờ vậy chép đè mã mới không làm mất nội dung,
 * và danh mục sản phẩm vẫn hiện khi CSDL tạm ngưng.
 */

const STORE_FILE = __DIR__ . '/../data/website.json';
const STORE_EMPTY = ['company' => [], 'products' => [], 'order' => []];

/** Đọc file nội dung. Ném lỗi nếu file hỏng, để không ai ghi đè lên dữ liệu còn cứu được. */
function store_read(): array
{
    if (!is_file(STORE_FILE)) {
        return STORE_EMPTY;
    }
    return array_replace(STORE_EMPTY, json_decode((string)file_get_contents(STORE_FILE), true, 32, JSON_THROW_ON_ERROR));
}

/** Nội dung dùng để hiện website. File hỏng thì dùng danh mục gốc. */
function store(): array
{
    static $s = null;
    if ($s === null) {
        try {
            $s = store_read();
        } catch (Throwable $ex) {
            error_log('data/website.json: ' . $ex->getMessage());
            $s = STORE_EMPTY;
        }
    }
    return $s;
}

/** Sửa nội dung: $change nhận mảng theo tham chiếu. Trả về lỗi, hoặc '' nếu đã lưu. */
function store_update(callable $change): string
{
    $lock = @fopen(STORE_FILE . '.lock', 'c');
    if (!$lock || !flock($lock, LOCK_EX)) {
        return 'Không ghi được vào thư mục data. Trên hosting, hãy cho phép ghi thư mục này (quyền 755 hoặc 775).';
    }
    try {
        $s = store_read();
        $change($s);
        $json = json_encode($s, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
        // Ghi ra file tạm rồi đổi tên, để website không bao giờ đọc phải file ghi dở
        $tmp = STORE_FILE . '.tmp';
        if (@file_put_contents($tmp, $json) !== strlen($json)) {
            return 'Không ghi được file nội dung. Có thể hosting đã hết dung lượng.';
        }
        for ($i = 0; !@rename($tmp, STORE_FILE); $i++) {
            if ($i >= 20) {
                return 'Không lưu được file nội dung, vui lòng thử lại.';
            }
            usleep(50000); // Windows không cho đổi tên khi file đang được đọc
        }
        return '';
    } catch (JsonException $ex) {
        return 'File data/website.json bị hỏng nên chưa lưu gì. Hãy khôi phục file này từ bản sao lưu.';
    } finally {
        fclose($lock);
    }
}

/** Danh mục gốc theo ngôn ngữ, mỗi sản phẩm có sẵn 'slug' (mã trên địa chỉ trang) và 'cat' */
function base_catalog(string $lang): array
{
    static $done = [];
    if (isset($done[$lang])) {
        return $done[$lang];
    }
    $GLOBALS['TR_LANG'] = $lang;
    $catalog = require __DIR__ . '/../data/' . ($lang === 'en' ? 'catalog.en.php' : 'catalog.php');
    unset($GLOBALS['TR_LANG']);
    // Mã lấy từ 'slug', tên file ảnh, hoặc mã danh mục + số thứ tự (dao-phay-1)
    $seen = [];
    foreach ($catalog['categories'] as $cid => &$cat) {
        $cat['group'] ??= 'dung-cu';
        foreach ($cat['products'] as $i => &$p) {
            $slug = $p['slug'] ?? (empty($p['image']) ? '' : pathinfo($p['image'], PATHINFO_FILENAME));
            if ($slug === '' || isset($seen[$slug])) {
                $slug = $cid . '-' . ($i + 1);
            }
            $seen[$slug] = true;
            $p['slug'] = $slug;
            $p['cat'] = $cid;
        }
        unset($p);
    }
    unset($cat);
    return $done[$lang] = $catalog;
}

/** Bản dịch có sẵn của tên và giá trị thông số, rút từ danh mục gốc: ['Tải trọng' => 'Payload', …] */
function spec_words(): array
{
    static $w = null;
    if ($w !== null) {
        return $w;
    }
    $w = [];
    $en = base_catalog('en')['categories'];
    foreach (base_catalog('vi')['categories'] as $cid => $cat) {
        foreach ($cat['products'] as $i => $p) {
            $a = $p['specs'] + ($p['more'] ?? []);
            $q = $en[$cid]['products'][$i] ?? [];
            $b = ($q['specs'] ?? []) + ($q['more'] ?? []);
            if (count($a) === count($b)) {
                $w += array_combine(array_keys($a), array_keys($b)) + array_combine($a, $b);
            }
        }
    }
    return $w;
}

/** Sản phẩm đã lưu trong JSON → dạng website dùng. Phần tiếng Anh để trống thì lấy bản dịch có sẵn hoặc bản tiếng Việt. */
function stored_product(string $slug, array $r, string $lang, array $base = []): array
{
    $en = $lang === 'en';
    $specs = [];
    foreach ($r['specs'] as [$k, $v, $kEn, $vEn]) {
        if ($en) {
            $k = $kEn !== '' ? $kEn : (spec_words()[$k] ?? $k);
            $v = $vEn !== '' ? $vEn : (spec_words()[$v] ?? $v);
        }
        $specs[$k] = (string)$v;
    }
    $p = [
        'slug' => $slug, 'cat' => $r['cat'], 'image' => $r['image'], 'specs' => $specs,
        'name' => $en && $r['name_en'] !== '' ? $r['name_en'] : $r['name'],
        'desc' => $en && $r['desc_en'] !== '' ? $r['desc_en'] : $r['desc'],
    ];
    if (isset($base['type']) && $base['cat'] === $r['cat']) {
        $p['type'] = $base['type'];
    }
    return $p;
}

/** Xếp các mã sản phẩm của một danh mục theo thứ tự đã chỉnh; mã chưa có trong thứ tự đứng cuối */
function sort_slugs(array $slugs, string $cat): array
{
    $at = array_flip(store()['order'][$cat] ?? []);
    usort($slugs, fn($a, $b) => ($at[$a] ?? PHP_INT_MAX) <=> ($at[$b] ?? PHP_INT_MAX));
    return $slugs;
}

/** Danh mục hiện trên website: bản gốc chồng thêm phần sửa từ trang quản trị, bỏ sản phẩm ẩn và danh mục trống */
function site_catalog(string $lang): array
{
    $catalog = base_catalog($lang);
    $list = [];
    foreach ($catalog['categories'] as $cat) {
        $list += array_column($cat['products'], null, 'slug');
    }
    foreach (store()['products'] as $slug => $r) {
        if (!empty($r['hidden'])) {
            unset($list[$slug]);
        } elseif (isset($r['name'])) {
            $list[$slug] = stored_product((string)$slug, $r, $lang, $list[$slug] ?? []);
        }
    }
    $by = [];
    foreach ($list as $slug => $p) {
        $by[$p['cat']][] = (string)$slug;
    }
    foreach ($catalog['categories'] as $cid => &$cat) {
        $cat['products'] = array_map(fn($s) => $list[$s], sort_slugs($by[$cid] ?? [], $cid));
    }
    unset($cat);
    $catalog['categories'] = array_filter($catalog['categories'], fn($c) => $c['products']);
    $catalog['groups'] = array_intersect_key($catalog['groups'], array_flip(array_column($catalog['categories'], 'group')));
    return $catalog;
}
