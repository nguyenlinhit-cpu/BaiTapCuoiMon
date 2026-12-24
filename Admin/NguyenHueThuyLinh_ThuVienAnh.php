<?php
require_once __DIR__ . '/NguyenHueThuyLinh_PhienAdmin.php';
require_once __DIR__ . '/NguyenHueThuyLinh_AnhTaiLen.php';
yeuCauAdmin();

$callback = filter_input(INPUT_GET, 'CKEditorFuncNum', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
if ($callback === false || $callback === null) {
    http_response_code(400);
    exit('Mở thư viện ảnh từ hộp thoại chèn ảnh của trình soạn thảo.');
}

$thuMuc = __DIR__ . '/../Uploads/Buoi5';
$url = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/') . '/Uploads/Buoi5/';
$thongBao = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    kiemTraTokenAdmin();
    try {
        if (!is_dir($thuMuc) && !@mkdir($thuMuc, 0755) && !is_dir($thuMuc)) {
            throw new RuntimeException('Không thể tạo thư mục ảnh mô tả.');
        }
        luuAnhAdmin($_FILES['Anh'] ?? [], $thuMuc);
        header('Location: NguyenHueThuyLinh_ThuVienAnh.php?CKEditorFuncNum=' . $callback, true, 303);
        exit;
    } catch (RuntimeException $e) {
        http_response_code(422);
        $thongBao = $e->getMessage();
    }
}

$ds = glob($thuMuc . '/*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE);
$tieuDe = 'Thư viện ảnh';
ob_start();
?>
<form class="admin-panel admin-form" method="post" enctype="multipart/form-data">
    <input type="hidden" name="token" value="<?= adminH(tokenAdmin()) ?>">
    <?php if ($thongBao !== ''): ?><p class="alert alert-danger" role="alert"><?= adminH($thongBao) ?></p><?php endif; ?>
    <div class="form-group">
        <label for="Anh">Tải ảnh lên</label>
        <input type="file" id="Anh" name="Anh" accept="image/jpeg,image/png,image/gif,image/webp" required>
    </div>
    <button class="btn btn-primary" type="submit">Tải lên</button>
</form>
<h2>Ảnh trên máy chủ</h2>
<div class="admin-grid" id="dsAnh" data-callback="<?= $callback ?>">
    <?php foreach ($ds ?: [] as $tep): ?>
        <?php $urlAnh = $url . rawurlencode(basename($tep)); ?>
        <button class="btn btn-default" type="button" data-url="<?= adminH($urlAnh) ?>">
            <img class="admin-cover" src="<?= adminH($urlAnh) ?>" alt="">
            Chọn ảnh <?= adminH(substr(basename($tep), 0, 8)) ?>
        </button>
    <?php endforeach; ?>
    <?php if (!$ds): ?><p>Chưa có ảnh trong thư viện.</p><?php endif; ?>
</div>
<script>
    const gallery = document.getElementById('dsAnh');
    gallery.addEventListener('click', (event) => {
        const image = event.target.closest('button[data-url]');
        if (image && window.opener && window.opener.CKEDITOR) {
            window.opener.CKEDITOR.tools.callFunction(Number(gallery.dataset.callback), image.dataset.url);
            window.close();
        }
    });
</script>
<?php
$noiDung = ob_get_clean();
require __DIR__ . '/NguyenHueThuyLinh_LayoutNguyenHueThuyLinhAdmin.php';
