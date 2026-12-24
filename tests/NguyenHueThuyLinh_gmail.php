<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../NguyenHueThuyLinh_includes/NguyenHueThuyLinh_Gmail.php';

putenv('SMTP_USERNAME');
[$defaultUser] = cauHinhGmail();
assert(filter_var($defaultUser, FILTER_VALIDATE_EMAIL) !== false);
putenv('SMTP_USERNAME=invalid@gmail');
assert(cauHinhGmail()[0] === $defaultUser);
putenv('SMTP_USERNAME= sender@example.invalid ');
assert(cauHinhGmail()[0] === 'sender@example.invalid');

try {
    taoMailGmail('sender@example.invalid', '');
    throw new LogicException('The Gmail transport accepted a missing password.');
} catch (RuntimeException $error) {
    assert($error->getMessage() === 'Chưa cấu hình tài khoản SMTP để gửi mail.');
}

$mail = taoMailGmail('sender@example.invalid', 'test-password');
assert($mail->Mailer === 'smtp');
assert($mail->Host === 'smtp.gmail.com' && $mail->Port === 587 && $mail->SMTPSecure === 'tls');
assert($mail->SMTPAuth && $mail->From === 'sender@example.invalid' && $mail->CharSet === 'UTF-8');

$cart = [
    1 => ['tensach' => 'Sách A & B', 'giaban' => '11000.00', 'soluong' => '2'],
    2 => ['tensach' => 'Sách C', 'giaban' => '7000.00', 'soluong' => '3'],
];
$anhEmail = [1 => 'sach-1@sachonline'];
$chinhSuaGioHang = false;
ob_start();
require __DIR__ . '/../NguyenHueThuyLinh_includes/NguyenHueThuyLinh_BangGioHang.php';
$bangChiTiet = ob_get_clean();
assert(str_contains($bangChiTiet, 'Sách A &amp; B'));
assert(str_contains($bangChiTiet, 'cid:sach-1@sachonline'));
assert(str_contains($bangChiTiet, '22.000') && str_contains($bangChiTiet, '21.000'));
assert(str_contains($bangChiTiet, 'Tổng số lượng: 5 cuốn'));
assert(str_contains($bangChiTiet, 'Tổng số tiền: 43.000 VNĐ'));
