<?php
/**
 * Báo giá: đọc số người dùng gõ, tính tiền, lưu và đọc CSDL.
 * Tiền được tính bằng số nguyên theo đơn vị nhỏ nhất (đồng, cent) nên không lệch do làm tròn số lẻ.
 * assets/js/bao-gia.js tính giống hệt để hiện ngay khi gõ; con số được lưu và in là của file này.
 */

const QUOTE_MAX_ROWS = 150;

function quote_options(): array
{
    static $o = null;
    return $o ??= require __DIR__ . '/../data/bao-gia.php';
}

function currency_decimals(string $code): int
{
    return quote_options()['currencies'][$code][1] ?? 2;
}

/**
 * Đọc số theo cách viết Việt Nam hoặc quốc tế: 12.500.000 | 1.250,50 | 1,250.50 | 1250.5
 * Một dấu duy nhất theo sau đúng 3 chữ số là dấu phân cách nghìn (1.250 = một nghìn hai trăm năm mươi).
 * Trả về dạng "1250.5", null nếu không phải số.
 */
function num_parse(string $s): ?string
{
    $s = preg_replace('/[\s\x{00A0}\x{202F}₫]+/u', '', $s) ?? '';
    if (!preg_match('/^\d[\d.,]*$/D', $s)) {
        return null;
    }
    $at = max((int)strrpos($s, '.'), (int)strrpos($s, ','));
    if ($at > 0) {
        $mark = $s[$at];
        $count = substr_count($s, $mark);
        if (str_contains($s, '.') && str_contains($s, ',')) {
            if ($count > 1) {
                return null;
            }
        } elseif ($count > 1 || (strlen($s) - $at === 4 && $s[0] !== '0')) {
            $at = 0;
        }
    }
    $int = preg_replace('/\D/', '', $at ? substr($s, 0, $at) : $s);
    $dec = $at ? rtrim(substr($s, $at + 1), '0') : '';
    return (ltrim($int, '0') ?: '0') . ($dec === '' ? '' : '.' . $dec);
}

/** "1250.5" → 125050 với 2 chữ số lẻ, làm tròn nửa lên. Null nếu quá lớn. */
function to_minor(string $num, int $dec): ?int
{
    [$i, $f] = explode('.', $num) + [1 => ''];
    $f = str_pad($f, $dec + 1, '0');
    if (strlen($i) + $dec > 15) {
        return null;
    }
    return (int)($i . substr($f, 0, $dec)) + ($f[$dec] >= '5' ? 1 : 0);
}

/** 125050 → "1.250,50" (tiếng Việt) hoặc "1,250.50" (tiếng Anh) */
function minor_format(int $n, int $dec, string $lang = 'vi', bool $trim = false): string
{
    [$th, $pt] = $lang === 'en' ? [',', '.'] : ['.', ','];
    $s = str_pad((string)$n, $dec + 1, '0', STR_PAD_LEFT);
    $f = $dec ? substr($s, -$dec) : '';
    if ($trim) {
        $f = rtrim($f, '0');
    }
    return preg_replace('/\B(?=(\d{3})+$)/', $th, $dec ? substr($s, 0, -$dec) : $s) . ($f === '' ? '' : $pt . $f);
}

/** Số đã chuẩn hoá ("1250.5") → chữ để hiện trong ô nhập hoặc trên báo giá */
function num_show(string $num, int $dec, string $lang = 'vi', bool $trim = false): string
{
    $n = $num === '' ? null : to_minor($num, $dec);
    return $n === null ? $num : minor_format($n, $dec, $lang, $trim);
}

/** Kèm loại tiền. Ngoại tệ ghi mã (USD, CNY…) vì ký hiệu $ và ¥ dùng chung cho nhiều nước. */
function money(int $n, string $currency, string $lang = 'vi'): string
{
    return minor_format($n, currency_decimals($currency), $lang) . "\u{00A0}" . ($currency === 'VND' && $lang === 'vi' ? '₫' : $currency);
}

/** Tổng tiền: ['lines' => [], 'subtotal' => , 'vat' => [mức => tiền thuế], 'total' => ]. Null nếu số quá lớn. */
function quote_calc(array $items, string $currency): ?array
{
    $dec = currency_decimals($currency);
    $lines = $base = $vat = [];
    foreach ($items as $it) {
        $q = to_minor($it['qty'], 2);
        $p = to_minor($it['price'], $dec);
        $x = $q === null || $p === null ? null : $q * $p + 50;
        if (!is_int($x)) {
            return null;
        }
        $lines[] = $line = intdiv($x, 100);
        $base[$it['vat']] = ($base[$it['vat']] ?? 0) + $line;
    }
    uksort($base, fn($a, $b) => ($a === 'x' ? 100 : (int)$a) <=> ($b === 'x' ? 100 : (int)$b));
    foreach ($base as $rate => $sum) {
        $x = $rate === 'x' ? 0 : $sum * (int)$rate + 50;
        if (!is_int($x)) {
            return null;
        }
        $vat[$rate] = intdiv($x, 100);
    }
    $sub = array_sum($lines);
    return ['lines' => $lines, 'subtotal' => $sub, 'vat' => $vat, 'total' => $sub + array_sum($vat)];
}

/** Quy đổi tổng ngoại tệ sang VND theo tỷ giá đã nhập. Null nếu không có tỷ giá. */
function quote_in_vnd(int $total, string $currency, string $rate): ?int
{
    if ($currency === 'VND' || $rate === '') {
        return null;
    }
    $x = $total * (int)to_minor($rate, 2);
    $unit = 100 * 10 ** currency_decimals($currency);
    return is_int($x) ? intdiv($x + intdiv($unit, 2), $unit) : null;
}

/** Thông tin in trên báo giá: nội dung đã lưu, hoặc giá trị ban đầu */
function quote_settings(PDO $pdo): array
{
    global $CONFIG;
    $c = $CONFIG['company'];
    $s = quote_options()['defaults'];
    $s['phone'] = $c['hotline'] ?: $c['phone'];
    $s['email'] = $c['email'];
    foreach (admin_query($pdo, 'SELECT name, value FROM admin_settings') as $r) {
        if (isset($s[$r['name']])) {
            $s[$r['name']] = $r['value'];
        }
    }
    return $s;
}

function quote_find(PDO $pdo, int $id): ?array
{
    $q = admin_query($pdo, 'SELECT q.*, u.full_name AS author FROM quotes q LEFT JOIN admin_users u ON u.id = q.created_by WHERE q.id = ?', [$id])->fetch();
    if (!$q) {
        return null;
    }
    $q['items'] = json_decode($q['items'], true) ?: [];
    return $q;
}

/** Người lập và quản trị chính được sửa; ai cũng xem, in và nhân bản được */
function quote_can_edit(array $q, array $me): bool
{
    return $me['role'] === 'owner' || (int)$q['created_by'] === (int)$me['id'];
}

/** Báo giá trống với các giá trị mặc định */
function quote_blank(array $set): array
{
    return [
        'id' => 0, 'number' => '', 'request_id' => null, 'lang' => 'vi', 'currency' => 'VND', 'rate' => '',
        'quote_date' => date('Y-m-d'), 'valid_until' => date('Y-m-d', strtotime('+' . (int)$set['valid_days'] . ' days')),
        'department' => $set['department_vi'], 'customer' => '', 'address' => '', 'tax_code' => '', 'contact' => '',
        'items' => [], 'terms' => $set['terms_vi'], 'warranty' => $set['warranty_vi'],
    ];
}

/** Đọc form lập báo giá. Trả về [báo giá, danh sách lỗi]; ô số gõ sai giữ nguyên chữ để người dùng sửa. */
function quote_from_post(array $q): array
{
    $o = quote_options();
    $err = [];
    $text = fn(string $k, int $max) => mb_substr(trim(input_str($_POST, $k)), 0, $max);
    foreach (['customer' => 200, 'address' => 255, 'tax_code' => 30, 'contact' => 255, 'department' => 120, 'terms' => 4000, 'warranty' => 2000] as $k => $max) {
        $q[$k] = $text($k, $max);
    }
    $q['lang'] = input_str($_POST, 'lang') === 'en' ? 'en' : 'vi';
    $cur = input_str($_POST, 'currency');
    if (isset($o['currencies'][$cur])) {
        $q['currency'] = $cur;
    }
    if ($q['customer'] === '') {
        $err[] = 'Vui lòng nhập tên khách hàng.';
    }
    foreach (['quote_date' => 'Ngày báo giá', 'valid_until' => 'Ngày hết hạn'] as $k => $label) {
        $d = DateTime::createFromFormat('!Y-m-d', input_str($_POST, $k));
        if ($d && $d->format('Y-m-d') === input_str($_POST, $k)) {
            $q[$k] = $d->format('Y-m-d');
        } else {
            $err[] = "$label chưa đúng.";
        }
    }
    if ($q['valid_until'] < $q['quote_date']) {
        $err[] = 'Ngày hết hạn phải sau ngày báo giá.';
    }
    $rate = $q['currency'] === 'VND' ? '' : trim(input_str($_POST, 'rate'));
    $q['rate'] = $rate === '' ? '' : (num_parse($rate) ?? $rate);
    if ($rate !== '') {
        $m = num_parse($rate) === null ? null : to_minor($q['rate'], 2);
        if ($m) {
            $q['rate'] = num_parse(minor_format($m, 2)); // tỷ giá giữ 2 số lẻ
        } else {
            $err[] = 'Tỷ giá chưa đúng.';
        }
    }

    $col = fn(string $k) => array_values(array_filter(is_array($_POST[$k] ?? null) ? $_POST[$k] : [], 'is_string'));
    [$names, $notes, $qtys, $units, $prices, $vats] = array_map($col, ['name', 'note', 'qty', 'unit', 'price', 'item_vat']);
    $q['items'] = [];
    foreach (array_slice($names, 0, QUOTE_MAX_ROWS) as $i => $name) {
        $it = [
            'name' => mb_substr(trim($name), 0, 255), 'note' => mb_substr(trim($notes[$i] ?? ''), 0, 1000),
            'qty' => trim($qtys[$i] ?? ''), 'unit' => mb_substr(trim($units[$i] ?? ''), 0, 30),
            'price' => trim($prices[$i] ?? ''), 'vat' => $vats[$i] ?? '',
        ];
        if ($it['name'] === '' && $it['note'] === '' && $it['price'] === '') {
            continue; // dòng trống
        }
        $n = count($q['items']) + 1;
        if ($it['name'] === '') {
            $err[] = "Dòng $n: chưa có tên sản phẩm.";
        }
        foreach (['qty' => ['số lượng', 2], 'price' => ['đơn giá', currency_decimals($q['currency'])]] as $k => [$label, $dec]) {
            $v = num_parse($it[$k]);
            $m = $v === null ? null : to_minor($v, $dec);
            if ($m === null || ($k === 'qty' && $m === 0)) {
                $err[] = "Dòng $n: $label chưa đúng.";
            } else {
                $it[$k] = $v;
            }
        }
        if (!isset($o['vat'][$it['vat']])) {
            $it['vat'] = '0';
            $err[] = "Dòng $n: chưa chọn thuế GTGT.";
        }
        $q['items'][] = $it;
    }
    if (!$q['items']) {
        $err[] = 'Báo giá cần ít nhất một sản phẩm.';
    } elseif (!$err && !quote_calc($q['items'], $q['currency'])) {
        $err[] = 'Số tiền quá lớn, vui lòng kiểm tra lại số lượng và đơn giá.';
    }
    return [$q, $err];
}

/** Lưu báo giá (mới hoặc sửa), trả về id */
function quote_save(PDO $pdo, array $q, array $me): int
{
    $cols = ['lang', 'currency', 'rate', 'quote_date', 'valid_until', 'department', 'customer', 'address', 'tax_code', 'contact', 'terms', 'warranty'];
    $vals = array_map(fn($k) => $q[$k], $cols);
    $items = json_encode($q['items'], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    $now = date('Y-m-d H:i:s');
    if ($q['id']) {
        admin_query($pdo, 'UPDATE quotes SET ' . implode(' = ?, ', $cols) . ' = ?, items = ?, updated_at = ? WHERE id = ?', [...$vals, $items, $now, $q['id']]);
        admin_log($pdo, $me['username'], 'quote', 'Sửa báo giá ' . $q['number']);
        return (int)$q['id'];
    }
    // Số báo giá BG-năm-thứ tự. Nhớ số lớn nhất đã cấp để không dùng lại số của báo giá đã xoá.
    $year = date('Y');
    $key = "quote_no_$year";
    for ($try = 1; ; $try++) {
        $used = (int)admin_query($pdo, 'SELECT value FROM admin_settings WHERE name = ?', [$key])->fetchColumn();
        $last = (string)admin_query($pdo, 'SELECT MAX(number) FROM quotes WHERE number LIKE ?', ["BG-$year-%"])->fetchColumn();
        $n = max($used, (int)substr($last, 8)) + 1;
        $number = sprintf('BG-%s-%04d', $year, $n);
        try {
            admin_query($pdo, 'INSERT INTO quotes (number, request_id, created_by, created_at, updated_at, items, ' . implode(', ', $cols) . ')
                               VALUES (?, ?, ?, ?, ?, ?' . str_repeat(', ?', count($cols)) . ')',
                [$number, $q['request_id'], $me['id'], $now, $now, $items, ...$vals]);
            $id = (int)$pdo->lastInsertId();
            break;
        } catch (PDOException $ex) {
            // Hai người lưu cùng lúc trùng số: lấy số kế tiếp
            if ($try >= 5 || !str_starts_with((string)$ex->getCode(), '23')) {
                throw $ex;
            }
        }
    }
    admin_query($pdo, 'REPLACE INTO admin_settings (name, value) VALUES (?, ?)', [$key, (string)$n]);
    admin_log($pdo, $me['username'], 'quote', "Lập báo giá $number cho " . $q['customer']);
    return $id;
}
