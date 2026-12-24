<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/NguyenHueThuyLinh_PhienAdmin.php';

$tenDN = $argv[1] ?? '';
$hoTen = trim($argv[2] ?? '');
$matKhau = rtrim((string)fgets(STDIN), "\r\n");
if (!preg_match('/\A[a-zA-Z0-9_.-]{1,15}\z/', $tenDN) || $hoTen === '' || mb_strlen($hoTen) > 50 || strlen($matKhau) < 8) {
    fwrite(STDERR, "Dùng php Admin/NguyenHueThuyLinh_TaoTaiKhoan.php <tên-đăng-nhập> '<họ tên>' và truyền mật khẩu dài ít nhất 8 ký tự qua stdin.\n");
    exit(1);
}

$result = truyVanAdmin(
    'INSERT INTO Admin (TenDN, HoTen, MatKhau) VALUES ($1, $2, $3) ON CONFLICT (TenDN) DO NOTHING RETURNING MaAd',
    [$tenDN, $hoTen, GetMD5($matKhau)]
);
if (pg_num_rows($result) === 0) {
    fwrite(STDERR, "Tên đăng nhập đã tồn tại.\n");
    exit(1);
}
echo "Đã tạo tài khoản quản trị.\n";
