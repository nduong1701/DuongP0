<?php
/** Quản lý sản phẩm trong trang quản trị: danh sách, đọc form, lưu, ảnh */

const PRODUCT_IMG = 'assets/img/products/'; // ảnh 480x360; ảnh lớn 960x720 cùng tên trong lg/
const UPLOAD_DIR = 'tai-len/';              // ảnh tải lên để riêng, chép đè mã mới không đụng tới
const MAX_SPECS = 40;

/** Mọi sản phẩm kể cả đang ẩn: mã => bản ghi để sửa, kèm 'hidden', 'base' (có trong danh mục gốc), 'edited' */
function all_products(): array
{
    $list = [];
    $en = base_catalog('en')['categories'];
    foreach (base_catalog('vi')['categories'] as $cid => $cat) {
        foreach ($cat['products'] as $i => $p) {
            $list[$p['slug']] = base_record($p, $en[$cid]['products'][$i] ?? $p) + ['hidden' => false, 'base' => true, 'edited' => false];
        }
    }
    foreach (store()['products'] as $slug => $r) {
        $slug = (string)$slug;
        if (isset($r['name'])) {
            $list[$slug] = $r + ['hidden' => false, 'base' => isset($list[$slug]), 'edited' => true];
        } elseif (isset($list[$slug])) {
            $list[$slug]['hidden'] = !empty($r['hidden']);
        }
    }
    return $list;
}

/** Sản phẩm gốc → bản ghi. Phần tiếng Anh trùng với bản tự dịch thì để trống, để sửa tiếng Việt là tiếng Anh đổi theo. */
function base_record(array $vi, array $en): array
{
    $a = $vi['specs'] + ($vi['more'] ?? []);
    $b = $en['specs'] + ($en['more'] ?? []);
    $auto = fn(string $v, string $e): string => $e === (spec_words()[$v] ?? $v) ? '' : $e;
    $specs = [];
    foreach (array_keys($a) as $i => $k) {
        $kEn = (string)(array_keys($b)[$i] ?? '');
        $specs[] = [(string)$k, $a[$k], $auto((string)$k, $kEn), $auto($a[$k], $b[$kEn] ?? $a[$k])];
    }
    return [
        'cat' => $vi['cat'], 'image' => $vi['image'] ?? '', 'specs' => $specs,
        'name' => $vi['name'], 'name_en' => $en['name'] === $vi['name'] ? '' : $en['name'],
        'desc' => $vi['desc'], 'desc_en' => $en['desc'] === $vi['desc'] ? '' : $en['desc'],
    ];
}

/** "Tay kẹp điện Ø50" → "tay-kep-dien-o50" */
function slugify(string $s): string
{
    $s = preg_replace('/\p{Mn}+/u', '', mb_strtolower($s));
    foreach (['a' => 'àáạảãâầấậẩẫăằắặẳẵ', 'e' => 'èéẹẻẽêềếệểễ', 'i' => 'ìíịỉĩ', 'o' => 'òóọỏõôồốộổỗơờớợởỡø', 'u' => 'ùúụủũưừứựửữ', 'y' => 'ỳýỵỷỹ', 'd' => 'đ'] as $to => $from) {
        $s = preg_replace("/[$from]/u", $to, $s);
    }
    return trim(substr(trim(preg_replace('/[^a-z0-9]+/', '-', $s), '-'), 0, 60), '-') ?: 'san-pham';
}

/** Chữ người dùng gõ: bỏ ký tự hỏng, khoảng trắng thừa, cắt theo độ dài tối đa */
function clean_text(mixed $v, int $max): string
{
    return is_string($v) ? mb_substr(trim(preg_replace('/\s+/u', ' ', mb_scrub($v))), 0, $max) : '';
}

/** Đọc form sản phẩm. Trả về [bản ghi, danh sách lỗi]. */
function product_from_post(array $r): array
{
    $err = [];
    foreach (['name' => 160, 'name_en' => 160, 'desc' => 600, 'desc_en' => 600] as $k => $max) {
        $r[$k] = clean_text($_POST[$k] ?? '', $max);
    }
    $r['name_en'] = $r['name_en'] === $r['name'] ? '' : $r['name_en'];
    if ($r['name'] === '') {
        $err[] = 'Vui lòng nhập tên sản phẩm.';
    }
    $cat = input_str($_POST, 'cat');
    if (isset(base_catalog('vi')['categories'][$cat])) {
        $r['cat'] = $cat;
    } else {
        $err[] = 'Vui lòng chọn danh mục.';
    }
    $r['hidden'] = !isset($_POST['show']);

    $col = fn(string $k) => array_values(is_array($_POST[$k] ?? null) ? $_POST[$k] : []);
    [$k, $v, $ke, $ve] = array_map($col, ['k', 'v', 'k_en', 'v_en']);
    $r['specs'] = [];
    $seen = $seenEn = [];
    foreach (array_slice(array_keys($k), 0, MAX_SPECS) as $i) {
        $row = [clean_text($k[$i], 80), clean_text($v[$i] ?? '', 200), clean_text($ke[$i] ?? '', 80), clean_text($ve[$i] ?? '', 200)];
        if ($row[1] === '') {
            continue; // tên gợi ý sẵn mà không điền giá trị thì bỏ qua
        }
        $label = $row[0];
        if ($label === '') {
            $err[] = "Thông số có giá trị “{$row[1]}” chưa có tên.";
        } elseif (isset($seen[mb_strtolower($row[0])])) {
            $err[] = "Thông số “{$label}” bị ghi hai lần.";
        } else {
            $seen[mb_strtolower($row[0])] = true;
            $en = mb_strtolower($row[2] !== '' ? $row[2] : (spec_words()[$row[0]] ?? $row[0]));
            if (isset($seenEn[$en])) {
                $err[] = "Thông số “{$label}”: tên tiếng Anh trùng với một dòng khác.";
            }
            $seenEn[$en] = true;
        }
        $r['specs'][] = $row;
    }
    return [$r, $err];
}

/**
 * Ảnh do trình duyệt đã thu nhỏ, gửi dạng "data:image/webp;base64,…". Trả về [nội dung, đuôi file] hoặc null.
 * Đuôi file đặt theo nội dung thật của ảnh, không theo tên người dùng gửi.
 */
function decode_image(string $data, int $w, int $h): ?array
{
    if (!preg_match('~^data:image/(?:webp|jpeg|png);base64,([A-Za-z0-9+/=]+)$~D', $data, $m) || strlen($m[1]) > 4000000) {
        return null;
    }
    $bin = base64_decode($m[1], true);
    $info = $bin ? @getimagesizefromstring($bin) : false;
    $ext = [IMAGETYPE_WEBP => 'webp', IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png'][$info[2] ?? 0] ?? null;
    return $ext && $info[0] === $w && $info[1] === $h ? [$bin, $ext] : null;
}

/** Lưu ảnh nhỏ và ảnh lớn. Trả về [tên ảnh, lỗi]. */
function save_product_image(string $slug, string $small, string $large): array
{
    $a = decode_image($small, 480, 360);
    $b = decode_image($large, 960, 720);
    if (!$a || !$b || $a[1] !== $b[1]) {
        return ['', 'Ảnh chưa đọc được. Hãy chọn lại ảnh JPG, PNG hoặc WebP.'];
    }
    $name = UPLOAD_DIR . $slug . '-' . bin2hex(random_bytes(4)) . '.' . $a[1];
    foreach (['' => $a[0], 'lg/' => $b[0]] as $dir => $bin) {
        $file = __DIR__ . '/../' . PRODUCT_IMG . $dir . $name;
        if ((!is_dir(dirname($file)) && !@mkdir(dirname($file), 0755, true) && !is_dir(dirname($file))) || @file_put_contents($file, $bin) !== strlen($bin)) {
            return ['', 'Không lưu được ảnh. Trên hosting, hãy cho phép ghi thư mục ' . PRODUCT_IMG . ' (quyền 755 hoặc 775).'];
        }
    }
    return [$name, ''];
}

/** Xoá ảnh tải lên không còn sản phẩm nào dùng. Ảnh gốc của website không bao giờ bị xoá. */
function drop_unused_image(array $store, string $image): void
{
    if (!preg_match('~^' . UPLOAD_DIR . '[a-z0-9-]+\.(webp|jpg|png)$~D', $image) || in_array($image, array_column($store['products'], 'image'), true)) {
        return;
    }
    foreach (['', 'lg/'] as $dir) {
        @unlink(__DIR__ . '/../' . PRODUCT_IMG . $dir . $image);
    }
}
