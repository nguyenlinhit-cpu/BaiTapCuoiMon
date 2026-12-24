<?php
session_start();
$tittle = 'Gửi mail';
$flash = $_SESSION['mailFlash'] ?? null;
unset($_SESSION['mailFlash']);
$_SESSION['mailToken'] ??= bin2hex(random_bytes(32));
require_once __DIR__ . '/NguyenHueThuyLinh_includes/NguyenHueThuyLinh_Gmail.php';
[$from] = cauHinhGmail();
ob_start();
?>
<h2>Gửi mail có đính kèm file</h2>
<?php if ($flash): ?>
    <div class="alert alert-<?= $flash['success'] ? 'success' : 'danger' ?>" role="status">
        <?= htmlspecialchars($flash['message']) ?>
    </div>
<?php endif; ?>
<form action="NguyenHueThuyLinh_XuLyGuiMail.php" method="post" enctype="multipart/form-data">
    <input type="hidden" name="token" value="<?= $_SESSION['mailToken'] ?>">
    <div class="form-group">
        <label for="From">Người gửi</label>
        <input class="form-control" type="email" id="From" name="From"
               value="<?= htmlspecialchars($from) ?>" <?= $from !== '' ? 'readonly' : 'required' ?>>
    </div>
    <div class="form-group">
        <label for="To">Người nhận</label>
        <input class="form-control" type="email" id="To" name="To" required>
    </div>
    <div class="form-group">
        <label for="Subject">Tiêu đề</label>
        <input class="form-control" type="text" id="Subject" name="Subject" required>
    </div>
    <div class="form-group">
        <label for="Notes">Nội dung</label>
        <textarea class="form-control" id="Notes" name="Notes" rows="4"></textarea>
    </div>
    <div class="form-group">
        <label for="Attachment">File đính kèm (tối đa 5 MB)</label>
        <input type="file" id="Attachment" name="Attachment">
    </div>
    <button type="submit" class="btn btn-primary">Gửi</button>
</form>
<?php
$content = ob_get_clean();
require __DIR__ . '/NguyenHueThuyLinh_includes/NguyenHueThuyLinh_Layout.php';
