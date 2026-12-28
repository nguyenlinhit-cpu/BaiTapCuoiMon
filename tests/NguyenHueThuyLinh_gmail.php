<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../NguyenHueThuyLinh_includes/NguyenHueThuyLinh_Gmail.php';

putenv('BREVO_API_KEY');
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

putenv('BREVO_API_KEY=test-api-key');
putenv('RENDER_EXTERNAL_URL=https://books.example.invalid');
$mail = taoMailGmail('sender@example.invalid', '');
$mail->addAddress('buyer@example.invalid');
$mail->Subject = 'Đơn hàng #1';
$mail->isHTML();
$mail->Body = '<p>Tổng tiền: 43.000 VNĐ</p><img src="cid:book-image">';
$mail->AltBody = 'Tổng tiền: 43.000 VNĐ';
$mail->addEmbeddedImage(__DIR__ . '/../Images/Slider/02.jpg', 'book-image');
$mail->addStringAttachment('Nội dung hóa đơn', 'hoadon.txt');
$mail->addAttachment(__FILE__, 'kiemtra.txt');
$data = duLieuEmailBrevo($mail);
assert($data['sender']['email'] === 'sender@example.invalid');
assert($data['to'] === [['email' => 'buyer@example.invalid']]);
assert($data['subject'] === 'Đơn hàng #1');
assert($data['textContent'] === 'Tổng tiền: 43.000 VNĐ');
assert(str_contains($data['htmlContent'], 'https://books.example.invalid/Images/Slider/02.jpg'));
assert(!str_contains($data['htmlContent'], 'cid:'));
assert(count($data['attachment']) === 2);
assert(base64_decode($data['attachment'][0]['content']) === 'Nội dung hóa đơn');
assert(base64_decode($data['attachment'][1]['content']) === file_get_contents(__FILE__));

$plain = taoMailGmail('sender@example.invalid', '');
$plain->addAddress('buyer@example.invalid');
$plain->Subject = 'Liên hệ';
$plain->Body = 'Nội dung liên hệ';
assert(duLieuEmailBrevo($plain)['textContent'] === 'Nội dung liên hệ');
assert(!isset(duLieuEmailBrevo($plain)['htmlContent']));
$plain->Body = '';
$plain->AllowEmpty = true;
assert(duLieuEmailBrevo($plain)['textContent'] === ' ');

putenv('RENDER_EXTERNAL_URL=http://books.example.invalid');
try {
    duLieuEmailBrevo($mail);
    throw new LogicException('Accepted insecure image URL.');
} catch (RuntimeException $error) {
    assert(str_contains($error->getMessage(), 'HTTPS'));
}
putenv("BREVO_API_KEY=invalid\r\nheader");
try {
    guiMail($mail);
    throw new LogicException('Accepted an API key containing a newline.');
} catch (RuntimeException $error) {
    assert($error->getMessage() === 'API key email không hợp lệ.');
}
putenv('BREVO_API_KEY');
putenv('RENDER=true');
try {
    guiMail($mail);
    throw new LogicException('Attempted SMTP on Render without an API key.');
} catch (RuntimeException $error) {
    assert(str_contains($error->getMessage(), 'BREVO_API_KEY'));
}
putenv('RENDER');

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
