<?php
if (!isset($maXoa, $nhanXoa, $tenXoa, $urlTroVe)) {
    http_response_code(404);
    exit;
}
?>
<section class="admin-panel admin-form admin-edit-panel" aria-labelledby="xacNhanXoa">
    <h2 id="xacNhanXoa">Xác nhận xóa</h2>
    <p>Bạn có muốn xóa <?= adminH($nhanXoa) ?> <strong><?= adminH($tenXoa) ?></strong>?</p>
    <form class="admin-actions" method="post">
        <input type="hidden" name="token" value="<?= adminH(tokenAdmin()) ?>">
        <input type="hidden" name="xoaId" value="<?= (int)$maXoa ?>">
        <button type="submit" class="btn btn-danger">Xóa</button>
        <a href="<?= adminH($urlTroVe) ?>" class="btn btn-default">Hủy</a>
    </form>
</section>
