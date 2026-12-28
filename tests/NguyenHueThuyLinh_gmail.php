<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../NguyenHueThuyLinh_includes/NguyenHueThuyLinh_Gmail.php';

putenv('MAILJET_API_KEY');
putenv('MAILJET_SECRET_KEY');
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

putenv('MAILJET_API_KEY=test-api-key');
putenv('MAILJET_SECRET_KEY=test-secret-key');
$mail = taoMailGmail('sender@example.invalid', '');
$mail->addAddress('buyer@example.invalid');
$mail->Subject = 'Đơn hàng #1';
$mail->isHTML();
$mail->Body = '<p>Tổng tiền: 43.000 VNĐ</p><img src="cid:book-image">';
$mail->AltBody = 'Tổng tiền: 43.000 VNĐ';
$mail->addEmbeddedImage(__DIR__ . '/../Images/Slider/02.jpg', 'book-image');
$mail->addStringAttachment('Nội dung hóa đơn', 'hoadon.txt');
$mail->addAttachment(__FILE__, 'kiemtra.txt');
$payload = duLieuEmailMailjet($mail);
assert(count($payload['Messages']) === 1);
$data = $payload['Messages'][0];
assert($data['From']['Email'] === 'sender@example.invalid');
assert($data['To'] === [['Email' => 'buyer@example.invalid']]);
assert($data['Subject'] === 'Đơn hàng #1');
assert($data['TextPart'] === 'Tổng tiền: 43.000 VNĐ');
assert(str_contains($data['HTMLPart'], 'cid:book-image'));
assert(count($data['InlinedAttachments']) === 1);
assert($data['InlinedAttachments'][0]['ContentID'] === 'book-image');
assert($data['InlinedAttachments'][0]['ContentType'] === 'image/jpeg');
assert(base64_decode($data['InlinedAttachments'][0]['Base64Content']) === file_get_contents(__DIR__ . '/../Images/Slider/02.jpg'));
assert(count($data['Attachments']) === 2);
assert(base64_decode($data['Attachments'][0]['Base64Content']) === 'Nội dung hóa đơn');
assert(base64_decode($data['Attachments'][1]['Base64Content']) === file_get_contents(__FILE__));

$plain = taoMailGmail('sender@example.invalid', '');
$plain->addAddress('buyer@example.invalid');
$plain->Subject = 'Liên hệ';
$plain->Body = 'Nội dung liên hệ';
assert(duLieuEmailMailjet($plain)['Messages'][0]['TextPart'] === 'Nội dung liên hệ');
assert(!isset(duLieuEmailMailjet($plain)['Messages'][0]['HTMLPart']));
$plain->Body = '';
$plain->AllowEmpty = true;
assert(duLieuEmailMailjet($plain)['Messages'][0]['TextPart'] === ' ');

putenv('MAILJET_SECRET_KEY');
try {
    guiMail($mail);
    throw new LogicException('Accepted a missing Mailjet secret.');
} catch (RuntimeException $error) {
    assert(str_contains($error->getMessage(), 'MAILJET_SECRET_KEY'));
}
putenv('MAILJET_SECRET_KEY=test-secret-key');
putenv("MAILJET_API_KEY=invalid\r\nheader");
try {
    guiMail($mail);
    throw new LogicException('Accepted an API key containing a newline.');
} catch (RuntimeException $error) {
    assert($error->getMessage() === 'API key email không hợp lệ.');
}
putenv('MAILJET_API_KEY');
putenv('MAILJET_SECRET_KEY');
putenv('RENDER=true');
try {
    guiMail($mail);
    throw new LogicException('Attempted SMTP on Render without an API key.');
} catch (RuntimeException $error) {
    assert(str_contains($error->getMessage(), 'MAILJET_API_KEY'));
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
