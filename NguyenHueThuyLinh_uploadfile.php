<?php
session_start();
$tittle = 'Tải ảnh lên';
$maxSize = 5000000;
$allowedTypes = [
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png' => 'image/png',
    'gif' => 'image/gif',
    'pdf' => 'application/pdf',
];
$message = '';
$storedName = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $file = $_FILES['userfile'] ?? null;
    $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($error === UPLOAD_ERR_NO_FILE) {
        $message = !$file && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > $maxSize
            ? 'File quá lớn. Dung lượng tối đa là 5 MB.'
            : 'Chưa chọn file để tải lên.';
    } elseif (in_array($error, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) || ($file['size'] ?? 0) > $maxSize) {
        $message = 'File quá lớn. Dung lượng tối đa là 5 MB.';
    } elseif ($error !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        $message = 'Có lỗi khi tải file lên. Vui lòng thử lại.';
    } else {
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset($allowedTypes[$extension]) || $allowedTypes[$extension] !== $mime) {
            $message = 'Chỉ chấp nhận file JPG, JPEG, PNG, GIF và PDF.';
        } else {
            $name = bin2hex(random_bytes(16)) . '.' . $extension;
            if (move_uploaded_file($file['tmp_name'], __DIR__ . '/Uploads/' . $name)) {
                $storedName = $name;
                $message = 'Đã tải lên thành công: ' . $file['name'];
            } else {
                $message = 'Không thể lưu file vào thư mục Uploads.';
            }
        }
    }
}
ob_start();
?>
<h2>Tải ảnh lên</h2>
<?php if ($message !== ''): ?>
    <div class="alert alert-<?= $storedName ? 'success' : 'danger' ?>" role="status">
        <?= htmlspecialchars($message) ?>
        <?php if ($storedName): ?>
            <a href="Uploads/<?= $storedName ?>">Mở file đã tải lên</a>
        <?php endif; ?>
    </div>
<?php endif; ?>
<form method="post" action="NguyenHueThuyLinh_uploadfile.php" enctype="multipart/form-data">
    <div class="form-group">
        <label for="userfile">Chọn file (JPG, JPEG, PNG, GIF hoặc PDF, tối đa 5 MB)</label>
        <input id="userfile" type="file" name="userfile" accept=".jpg,.jpeg,.png,.gif,.pdf">
    </div>
    <button type="submit" class="btn btn-primary">Tải lên</button>
</form>
<?php
$content = ob_get_clean();
require __DIR__ . '/NguyenHueThuyLinh_includes/NguyenHueThuyLinh_Layout.php';
