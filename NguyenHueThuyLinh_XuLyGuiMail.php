<?php
use PHPMailer\PHPMailer\Exception;

session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: NguyenHueThuyLinh_GuiMail.php', true, 303);
    exit;
}

require_once __DIR__ . '/NguyenHueThuyLinh_includes/NguyenHueThuyLinh_Gmail.php';
[$smtpUser, $smtpPassword] = cauHinhGmail();
$token = filter_input(INPUT_POST, 'token');
$from = filter_input(INPUT_POST, 'From', FILTER_VALIDATE_EMAIL);
$to = filter_input(INPUT_POST, 'To', FILTER_VALIDATE_EMAIL);
$subject = trim(filter_input(INPUT_POST, 'Subject') ?? '');
$body = (string) filter_input(INPUT_POST, 'Notes');
$attachment = $_FILES['Attachment'] ?? null;
$attachmentError = $attachment['error'] ?? UPLOAD_ERR_NO_FILE;
$maxSize = 5000000;
$success = false;




if ($attachmentError === UPLOAD_ERR_FORM_SIZE
    || ($attachment['size'] ?? 0) > $maxSize
    || (!$_POST && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > $maxSize)) {
    $message = 'File đính kèm quá lớn. Dung lượng tối đa là 5 MB.';
} elseif ($attachmentError === UPLOAD_ERR_INI_SIZE) {
    $message = 'Máy chủ PHP đang giới hạn mỗi file đính kèm ở mức ' . ini_get('upload_max_filesize') . '.';
} elseif (!$token || !isset($_SESSION['mailToken']) || !hash_equals($_SESSION['mailToken'], $token)) {
    $message = 'Phiên gửi mail không hợp lệ. Vui lòng tải lại trang và thử lại.';
} elseif (!$from || !$to || $subject === '') {
    $message = 'Vui lòng nhập địa chỉ email hợp lệ và điền tiêu đề.';
} elseif ($attachmentError !== UPLOAD_ERR_NO_FILE
    && ($attachmentError !== UPLOAD_ERR_OK || !is_uploaded_file($attachment['tmp_name']))) {
    $message = 'Không thể đọc file đính kèm. Vui lòng chọn lại file.';
} elseif (!$smtpUser || (!$smtpPassword && !(getenv('MAILJET_API_KEY') && getenv('MAILJET_SECRET_KEY')))) {
    $message = 'Chưa cấu hình tài khoản SMTP để gửi mail.';
} elseif (strcasecmp($from, $smtpUser) !== 0) {
    $message = 'Địa chỉ người gửi phải trùng với tài khoản SMTP.';
} else {
    try {
        $mail = taoMailGmail($smtpUser, $smtpPassword);
        $mail->addAddress($to);
        $mail->Subject = $subject;
        $mail->Body = $body;
        $mail->AllowEmpty = true;
        if ($attachmentError === UPLOAD_ERR_OK) {
            $mail->addAttachment($attachment['tmp_name'], $attachment['name']);
        }
        guiMail($mail);
        $success = true;
        $message = 'Gửi mail thành công.';
    } catch (RuntimeException $error) {
        $message = $error->getMessage();
    } catch (Exception $error) {
        error_log('PHPMailer: ' . $error->getMessage());
        $message = 'Gửi mail thất bại. Vui lòng kiểm tra cấu hình SMTP và thử lại.';
    }
}

$_SESSION['mailFlash'] = ['success' => $success, 'message' => $message];
header('Location: NguyenHueThuyLinh_GuiMail.php', true, 303);
exit;
