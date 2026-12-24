<?php

const PHUONG_THUC_THANH_TOAN = [
    'cod' => 'Tiền mặt khi nhận hàng',
    'bank' => 'Chuyển khoản ngân hàng (QR Code)',
    'momo' => 'MoMo',
    'zalopay' => 'ZaloPay',
];

function cauHinhNganHang(): array
{
    $nganHang = trim(getenv('BANK_NAME') ?: '');
    $soTaiKhoan = trim(getenv('BANK_ACCOUNT') ?: '');
    $chuTaiKhoan = trim(getenv('BANK_ACCOUNT_NAME') ?: '');
    $bin = trim(getenv('BANK_BIN') ?: '');
    return $nganHang && $soTaiKhoan && $chuTaiKhoan ? compact('nganHang', 'soTaiKhoan', 'chuTaiKhoan', 'bin') : [];
}

function duLieuVietQr(array $nganHang, int $soTien, string $noiDung): ?string
{
    $bin = $nganHang['bin'] ?? '';
    $taiKhoan = $nganHang['soTaiKhoan'] ?? '';
    if (!preg_match('/\A[0-9]{6}\z/', $bin) || !preg_match('/\A[0-9A-Za-z]{1,19}\z/', $taiKhoan)
        || $soTien <= 0 || $soTien >= 500000000 || !preg_match('/\A[0-9A-Za-z ]{1,25}\z/', $noiDung)) {
        return null;
    }

    $truong = static fn(string $ma, string $giaTri): string => $ma . sprintf('%02d', strlen($giaTri)) . $giaTri;
    $benNhan = $truong('00', $bin) . $truong('01', $taiKhoan);
    $thongTinNapas = $truong('00', 'A000000727') . $truong('01', $benNhan) . $truong('02', 'QRIBFTTA');
    $duLieu = '000201010212' . $truong('38', $thongTinNapas)
        . '5303704' . $truong('54', (string) $soTien) . '5802VN' . $truong('62', $truong('08', $noiDung)) . '6304';

    // VietQR dùng CRC-16/CCITT-FALSE, tính cả phần đầu của trường 63.
    $crc = 0xFFFF;
    foreach (str_split($duLieu) as $byte) {
        $crc ^= ord($byte) << 8;
        for ($bit = 0; $bit < 8; $bit++) {
            $crc = (($crc << 1) ^ (($crc & 0x8000) ? 0x1021 : 0)) & 0xFFFF;
        }
    }
    return $duLieu . sprintf('%04X', $crc);
}

function cauHinhCongThanhToan(string $phuongThuc): array
{
    $moiTruong = getenv('PAYMENT_MODE') ?: 'sandbox';
    $url = rtrim(getenv('PAYMENT_BASE_URL') ?: '', '/');
    $diaChi = parse_url($url);
    $localhost = in_array($diaChi['host'] ?? '', ['localhost', '127.0.0.1', '[::1]'], true);
    $https = ($diaChi['scheme'] ?? '') === 'https';
    if (!in_array($moiTruong, ['sandbox', 'production'], true)
        || !filter_var($url, FILTER_VALIDATE_URL)
        || !is_array($diaChi) || array_intersect_key($diaChi, array_flip(['user', 'pass', 'query', 'fragment']))
        || (!$https && !($moiTruong === 'sandbox' && $localhost && $diaChi['scheme'] === 'http'))
        || ($moiTruong === 'production' && $localhost)) {
        return [];
    }

    if ($phuongThuc === 'momo') {
        $partnerCode = getenv('MOMO_PARTNER_CODE');
        $accessKey = getenv('MOMO_ACCESS_KEY');
        $secretKey = getenv('MOMO_SECRET_KEY');
        $api = $moiTruong === 'production' ? 'https://payment.momo.vn' : 'https://test-payment.momo.vn';
        return $partnerCode && $accessKey && $secretKey
            ? compact('moiTruong', 'url', 'partnerCode', 'accessKey', 'secretKey', 'api') : [];
    }
    if ($phuongThuc === 'zalopay') {
        $appId = filter_var(getenv('ZALOPAY_APP_ID'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $key1 = getenv('ZALOPAY_KEY1');
        $key2 = getenv('ZALOPAY_KEY2');
        $api = $moiTruong === 'production' ? 'https://openapi.zalopay.vn' : 'https://sb-openapi.zalopay.vn';
        return $appId && $key1 && $key2 ? compact('moiTruong', 'url', 'appId', 'key1', 'key2', 'api') : [];
    }
    return [];
}

function loiPhuongThucThanhToan(string $phuongThuc, int $soTien): string
{
    if (!isset(PHUONG_THUC_THANH_TOAN[$phuongThuc])) {
        return 'Phương thức thanh toán không hợp lệ.';
    }
    if ($phuongThuc === 'cod') {
        return '';
    }
    $chuaCauHinh = $phuongThuc === 'bank'
        ? getenv('PAYMENT_MODE') === 'production' && !cauHinhNganHang()
        : !cauHinhCongThanhToan($phuongThuc);
    if ($chuaCauHinh) {
        return 'Cửa hàng chưa cấu hình phương thức này.';
    }
    if ($soTien <= 0 || ($phuongThuc === 'momo' && ($soTien < 1000 || $soTien > 50000000))) {
        return 'Giá trị đơn hàng nằm ngoài mức hỗ trợ của phương thức này.';
    }
    return '';
}

function guiYeuCauThanhToan(string $url, array $duLieu): array
{
    $curl = curl_init($url);
    curl_setopt_array($curl, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($duLieu, JSON_THROW_ON_ERROR),
        CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Accept: application/json'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 30,
    ]);
    $phanHoi = curl_exec($curl);
    $maHttp = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
    if (!is_string($phanHoi) || $maHttp < 200 || $maHttp >= 300) {
        return [];
    }
    $ketQua = json_decode($phanHoi, true, 32, JSON_BIGINT_AS_STRING);
    return is_array($ketQua) ? $ketQua : [];
}

function chuKyMoMo(array $cauHinh, array $duLieu, array $truong): ?string
{
    $cap = ['accessKey=' . $cauHinh['accessKey']];
    foreach ($truong as $ten) {
        $giaTri = $duLieu[$ten] ?? null;
        if (!is_int($giaTri) && !is_string($giaTri)) {
            return null;
        }
        $cap[] = "$ten=$giaTri";
    }
    return hash_hmac('sha256', implode('&', $cap), $cauHinh['secretKey']);
}

function taoYeuCauThanhToan(array $don, array $cauHinh): array
{
    $maDon = $don['madonhang'];
    $maYeuCau = $don['mayeucauthanhtoan'];
    $veWeb = $cauHinh['url'] . "/NguyenHueThuyLinh_thanhtoan.php?don=$maDon&kiemtra=1";
    $thongBao = $cauHinh['url'] . '/thongbaoNguyenHueThuyLinh_NguyenHueThuyLinh_NguyenHueThuyLinh_thanhtoan.php?cong=' . $don['phuongthucthanhtoan'];
    $moTa = "SachOnline - Đơn hàng $maDon";

    if ($don['phuongthucthanhtoan'] === 'momo') {
        $duLieu = [
            'partnerCode' => $cauHinh['partnerCode'], 'requestId' => $maYeuCau, 'orderId' => $maYeuCau,
            'amount' => (int) $don['sotien'], 'orderInfo' => $moTa, 'redirectUrl' => $veWeb, 'ipnUrl' => $thongBao,
            'requestType' => 'captureWallet', 'extraData' => '', 'autoCapture' => true, 'lang' => 'vi',
        ];
        $duLieu['signature'] = chuKyMoMo($cauHinh, $duLieu, [
            'amount', 'extraData', 'ipnUrl', 'orderId', 'orderInfo', 'partnerCode', 'redirectUrl', 'requestId', 'requestType',
        ]);
        return $duLieu;
    }

    $duLieu = [
        'app_id' => $cauHinh['appId'], 'app_user' => 'khach' . $don['makh'], 'app_trans_id' => $maYeuCau,
        'app_time' => (int) $don['thoigianthanhtoan'], 'amount' => (int) $don['sotien'],
        'description' => $moTa, 'callback_url' => $thongBao, 'item' => '[]',
        'embed_data' => json_encode(['redirecturl' => $veWeb, 'preferred_payment_method' => ['zalopay_wallet']], JSON_THROW_ON_ERROR),
        'bank_code' => '',
    ];
    $duLieu['mac'] = hash_hmac('sha256', implode('|', [
        $duLieu['app_id'], $duLieu['app_trans_id'], $duLieu['app_user'], $duLieu['amount'],
        $duLieu['app_time'], $duLieu['embed_data'], $duLieu['item'],
    ]), $cauHinh['key1']);
    return $duLieu;
}

function lienKetViHopLe(string $phuongThuc, mixed $lienKet): bool
{
    if (!is_string($lienKet) || !filter_var($lienKet, FILTER_VALIDATE_URL)) {
        return false;
    }
    $url = parse_url($lienKet);
    $tenMien = $phuongThuc === 'momo' ? '.momo.vn' : '.zalopay.vn';
    return ($url['scheme'] ?? '') === 'https' && !isset($url['user']) && !isset($url['pass'])
        && str_ends_with(strtolower($url['host'] ?? ''), $tenMien);
}

function duLieuQrThanhToan(string $phuongThuc, mixed $qr, mixed $lienKet): ?string
{
    if ($phuongThuc === 'momo' && is_string($qr) && strlen($qr) <= 2300
        && (preg_match('~\Amomo://[\x21-\x7E]+\z~', $qr) || lienKetViHopLe($phuongThuc, $qr))) {
        return $qr;
    }
    return in_array($phuongThuc, ['momo', 'zalopay'], true)
        && lienKetViHopLe($phuongThuc, $lienKet) && strlen($lienKet) <= 2300 ? $lienKet : null;
}

function traCuuGiaoDich(array $don, array $cauHinh): array
{
    $ma = $don['mayeucauthanhtoan'];
    if ($don['phuongthucthanhtoan'] === 'momo') {
        $duLieu = [
            'partnerCode' => $cauHinh['partnerCode'], 'orderId' => $ma,
            'requestId' => bin2hex(random_bytes(16)), 'lang' => 'vi',
        ];
        $duLieu['signature'] = chuKyMoMo($cauHinh, $duLieu, ['orderId', 'partnerCode', 'requestId']);
        $phanHoi = guiYeuCauThanhToan($cauHinh['api'] . '/v2/gateway/api/query', $duLieu);
        if (($phanHoi['resultCode'] ?? null) === 0 && ($phanHoi['orderId'] ?? null) === $ma
            && ($phanHoi['partnerCode'] ?? null) === $cauHinh['partnerCode']
            && ($phanHoi['requestId'] ?? null) === $duLieu['requestId']) {
            return [$phanHoi['amount'] ?? null, $phanHoi['transId'] ?? null];
        }
        return [];
    }

    $appId = $cauHinh['appId'];
    $key = $cauHinh['key1'];
    $phanHoi = guiYeuCauThanhToan($cauHinh['api'] . '/v2/query', [
        'app_id' => $appId, 'app_trans_id' => $ma, 'mac' => hash_hmac('sha256', "$appId|$ma|$key", $key),
    ]);
    return ($phanHoi['return_code'] ?? null) === 1
        ? [$phanHoi['amount'] ?? null, $phanHoi['zp_trans_id'] ?? null] : [];
}

function docThongBaoThanhToan(string $phuongThuc, array $cauHinh, array $duLieu): ?array
{
    if ($phuongThuc === 'momo') {
        $chuKy = chuKyMoMo($cauHinh, $duLieu, [
            'amount', 'extraData', 'message', 'orderId', 'orderInfo', 'orderType',
            'partnerCode', 'payType', 'requestId', 'responseTime', 'resultCode', 'transId',
        ]);
        if ($chuKy === null || !is_string($duLieu['signature'] ?? null) || !hash_equals($chuKy, $duLieu['signature'])
            || $duLieu['partnerCode'] !== $cauHinh['partnerCode'] || $duLieu['orderId'] !== $duLieu['requestId']) {
            return null;
        }
        return (string) $duLieu['resultCode'] === '0' ? [$duLieu['orderId'], $duLieu['amount'], $duLieu['transId']] : [];
    }

    if (!in_array($duLieu['type'] ?? 1, [1, '1'], true)
        || !is_string($duLieu['data'] ?? null) || !is_string($duLieu['mac'] ?? null)
        || !hash_equals(hash_hmac('sha256', $duLieu['data'], $cauHinh['key2']), $duLieu['mac'])) {
        return null;
    }
    $giaoDich = json_decode($duLieu['data'], true, 16, JSON_BIGINT_AS_STRING);
    return ($giaoDich['app_id'] ?? null) === $cauHinh['appId']
        ? [$giaoDich['app_trans_id'] ?? null, $giaoDich['amount'] ?? null, $giaoDich['zp_trans_id'] ?? null] : null;
}

function timDonThanhToan(PgSql\Connection $conn, int $maDon, int $maKhach): array
{
    $ketQua = pg_query_params($conn, <<<'SQL'
        SELECT don.*, (SELECT COALESCE(ROUND(SUM(soluong * dongia)), 0)::bigint
                    FROM chitietdathang WHERE madonhang = don.madonhang) AS sotien
        FROM dondathang AS don
        WHERE don.madonhang = $1 AND don.makh = $2
        SQL, [$maDon, $maKhach]);
    return ($ketQua ? pg_fetch_assoc($ketQua) : false) ?: [];
}

function ghiNhanThanhToan(PgSql\Connection $conn, string $phuongThuc, string $moiTruong, mixed $ma,
    mixed $soTien, mixed $giaoDich): bool
{
    $soTien = filter_var($soTien, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $giaoDich = filter_var($giaoDich, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if (!is_string($ma) || !preg_match('/\A[0-9]{6}_[a-f0-9]{24}\z/', $ma) || !$soTien || !$giaoDich) {
        return false;
    }
    $ketQua = pg_query_params($conn, <<<'SQL'
        UPDATE dondathang AS don
        SET magiaodichthanhtoan = $4,
            dathanhtoan = CASE WHEN $2 = 'production' THEN 1 ELSE dathanhtoan END
        WHERE phuongthucthanhtoan = $1 AND moitruongthanhtoan = $2 AND mayeucauthanhtoan = $3
          AND (magiaodichthanhtoan IS NULL OR magiaodichthanhtoan = $4)
          AND (SELECT ROUND(SUM(soluong * dongia)) FROM chitietdathang WHERE madonhang = don.madonhang) = $5::bigint
        SQL, [$phuongThuc, $moiTruong, $ma, $giaoDich, $soTien]);
    return $ketQua && pg_affected_rows($ketQua) === 1;
}
