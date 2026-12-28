<?php
use PHPMailer\PHPMailer\PHPMailer;

function cauHinhGmail(): array
{
    $smtpUser = trim(getenv('SMTP_USERNAME') ?: '');
    $smtpUser = filter_var($smtpUser, FILTER_VALIDATE_EMAIL) ?: 'linh.it.dev@gmail.com';
    return [$smtpUser, getenv('SMTP_PASSWORD') ?: ''];
}

function taoMailGmail(string $smtpUser, string $smtpPassword): PHPMailer
{
    if (!$smtpUser || (!$smtpPassword && !getenv('BREVO_API_KEY'))) {
        throw new RuntimeException('Chưa cấu hình tài khoản SMTP để gửi mail.');
    }

    $autoload = dirname(__DIR__) . '/vendor/autoload.php';
    $library = dirname(__DIR__) . '/PHPMailer';
    if (is_dir($library . '/src')) {
        $library .= '/src';
    }
    if (is_file($autoload)) {
        require_once $autoload;
    } elseif (is_file($library . '/PHPMailer.php') && is_file($library . '/SMTP.php')
        && is_file($library . '/Exception.php')) {
        require_once $library . '/Exception.php';
        require_once $library . '/PHPMailer.php';
        require_once $library . '/SMTP.php';
    }
    if (!class_exists(PHPMailer::class)) {
        throw new RuntimeException('Thiếu thư viện PHPMailer. Hãy chạy composer install trong thư mục website.');
    }

    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->Port = 587;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->SMTPAuth = true;
    $mail->Username = $smtpUser;
    $mail->Password = $smtpPassword;
    $mail->Timeout = 10;
    $mail->CharSet = 'UTF-8';
    $mail->setFrom($smtpUser);

    return $mail;
}

function duLieuEmailBrevo(PHPMailer $mail): array
{
    $mail->preSend();
    $data = [
        'sender' => ['email' => $mail->From, 'name' => $mail->FromName ?: 'SachOnline'],
        'to' => array_map(static fn($to) => ['email' => $to[0]], $mail->getToAddresses()),
        'subject' => $mail->Subject,
        'textContent' => $mail->AltBody ?: ($mail->ContentType === 'text/plain' ? $mail->Body : strip_tags($mail->Body)) ?: ' ',
    ];
    if ($mail->ContentType === 'text/html') {
        $data['htmlContent'] = $mail->Body;
    }
    foreach ($mail->getAttachments() as $attachment) {
        [$path, , $name, , , $isString, $disposition, $cid] = $attachment;
        if ($disposition === 'inline') {
            // Brevo không hỗ trợ ảnh CID, dùng ảnh công khai của website.
            $baseUrl = rtrim(getenv('RENDER_EXTERNAL_URL') ?: '', '/');
            $imageRoot = realpath(dirname(__DIR__) . '/Images') . DIRECTORY_SEPARATOR;
            $imagePath = realpath($path);
            if (!filter_var($baseUrl, FILTER_VALIDATE_URL) || parse_url($baseUrl, PHP_URL_SCHEME) !== 'https'
                || !$imagePath || !str_starts_with($imagePath, $imageRoot)) {
                throw new RuntimeException('Chưa cấu hình địa chỉ HTTPS cho ảnh trong email.');
            }
            $url = $baseUrl . '/Images/' . implode('/', array_map('rawurlencode', explode('/', substr($imagePath, strlen($imageRoot)))));
            $data['htmlContent'] = str_replace('cid:' . $cid, htmlspecialchars($url, ENT_QUOTES), $data['htmlContent']);
        } else {
            $content = $isString ? $path : file_get_contents($path);
            if ($content === false) {
                throw new RuntimeException('Không thể đọc file đính kèm email.');
            }
            $data['attachment'][] = ['name' => $name, 'content' => base64_encode($content)];
        }
    }
    return $data;
}

function guiMail(PHPMailer $mail): bool
{
    $apiKey = getenv('BREVO_API_KEY') ?: '';
    if ($apiKey === '') {
        if (getenv('RENDER')) {
            throw new RuntimeException('Chưa cấu hình BREVO_API_KEY để gửi email qua HTTPS.');
        }
        return $mail->send();
    }
    if (strpbrk($apiKey, "\r\n") !== false) {
        throw new RuntimeException('API key email không hợp lệ.');
    }
    $context = stream_context_create(['http' => [
        'method' => 'POST',
        'header' => "Content-Type: application/json\r\nAccept: application/json\r\napi-key: $apiKey\r\n",
        'content' => json_encode(duLieuEmailBrevo($mail), JSON_THROW_ON_ERROR),
        'timeout' => 15,
        'ignore_errors' => true,
        'follow_location' => 0,
    ]]);
    $response = @file_get_contents('https://api.brevo.com/v3/smtp/email', false, $context);
    if ($response === false || !preg_match('/^HTTP\/\S+ 201\b/', $http_response_header[0] ?? '')
        || empty(json_decode($response, true)['messageId'])) {
        error_log('Brevo gửi email thất bại: ' . ($http_response_header[0] ?? 'không kết nối được'));
        throw new RuntimeException('Chưa gửi được email. Vui lòng kiểm tra API key và người gửi đã xác minh trên Brevo.');
    }
    return true;
}

function guiEmailXacNhanDonHang(int $maDonHang, array $chiTiet): bool
{
    require_once __DIR__ . '/NguyenHueThuyLinh_ThanhToan.php';
    $donHang = $chiTiet[0] ?? [];
    if (empty($donHang['emailnguoinhan']) || empty($donHang['ngaygiao'])) {
        return false;
    }

    try {
        $mail = taoMailGmail(...cauHinhGmail());
        $mail->addAddress($donHang['emailnguoinhan']);
        $cart = array_column($chiTiet, null, 'masach');
        $anhEmail = [];
        $thuMucAnh = dirname(__DIR__) . '/Images/';
        foreach ($cart as $id => $sach) {
            $duongDan = realpath($thuMucAnh . ($sach['anhbia'] ?: '100X125.gif'));
            if ($duongDan !== false && str_starts_with($duongDan, $thuMucAnh) && is_file($duongDan)
                && is_readable($duongDan)) {
                $thongTinAnh = @getimagesize($duongDan);
                $loaiAnh = $thongTinAnh['mime'] ?? '';
                if (in_array($loaiAnh, ['image/jpeg', 'image/png', 'image/gif'], true)) {
                    $anhEmail[$id] = "sach-$id@sachonline";
                    $mail->addEmbeddedImage($duongDan, $anhEmail[$id], '', 'base64', $loaiAnh);
                }
            }
        }

        $chinhSuaGioHang = false;
        ob_start();
        include __DIR__ . '/NguyenHueThuyLinh_BangGioHang.php';
        $bangChiTiet = ob_get_clean();

        $ngayGiaoHang = htmlspecialchars($donHang['ngaygiao']);
        $phuongThuc = PHUONG_THUC_THANH_TOAN[$donHang['phuongthucthanhtoan']];
        $mail->Subject = "SachOnline - Xác nhận đơn hàng #$maDonHang";
        $mail->isHTML();
        $mail->Body = "<p>SachOnline đã ghi nhận đơn hàng #$maDonHang.</p>"
            . "<p>Ngày giao hàng dự kiến: $ngayGiaoHang.</p>"
            . "<p>Phương thức thanh toán: $phuongThuc.</p>"
            . '<h2>Chi tiết đơn hàng</h2>' . $bangChiTiet
            . '<p>Cảm ơn bạn đã đặt mua tại SachOnline.</p>';
        $mail->AltBody = "SachOnline đã ghi nhận đơn hàng #$maDonHang.\n"
            . "Ngày giao hàng dự kiến: {$donHang['ngaygiao']}.\n"
            . "Phương thức thanh toán: $phuongThuc.\n"
            . implode("\n", array_map(
                static fn($sach) => "{$sach['tensach']} × {$sach['soluong']} ("
                    . number_format((float) $sach['giaban'], 0, ',', '.') . ' VNĐ/cuốn)',
                $cart
            ))
            . "\nTổng số lượng: $tongSoLuong cuốn"
            . "\nTổng số tiền: " . number_format($tongTien, 0, ',', '.') . ' VNĐ.';
        return guiMail($mail);
    } catch (Throwable $error) {
        error_log("Email xác nhận đơn #$maDonHang: " . $error->getMessage());
        return false;
    }
}
