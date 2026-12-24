<?php
require_once __DIR__ . '/NguyenHueThuyLinh_PhienAdmin.php';
require_once __DIR__ . '/NguyenHueThuyLinh_AnhTaiLen.php';
yeuCauAdmin();
$url = 'NguyenHueThuyLinh_QuanLySlider.php';
$thuMuc = __DIR__ . '/../Images/Slider';
truyVanAdmin('INSERT INTO slider_cauhinh (id, thoigian_giay) VALUES (1, 3) ON CONFLICT (id) DO NOTHING');
$config = pg_fetch_assoc(truyVanAdmin('SELECT thoigian_giay FROM slider_cauhinh WHERE id = 1'));
$loi = [];
$maSua = maAdmin(INPUT_GET, 'sua');
$maXoa = maAdmin(INPUT_GET, 'xoa');
$banGhi = $maSua ? pg_fetch_assoc(truyVanAdmin('SELECT * FROM Slider WHERE MaSlider = $1', [$maSua])) : null;
if ($maSua && !$banGhi) quayLaiAdmin($url, 'Không tìm thấy ảnh slider.', false);
if ($maXoa && !pg_fetch_assoc(truyVanAdmin('SELECT MaSlider FROM Slider WHERE MaSlider = $1', [$maXoa]))) {
    quayLaiAdmin($url, 'Không tìm thấy ảnh slider.', false);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    kiemTraTokenAdmin();
    $action = $_POST['action'] ?? '';
    if ($action === 'interval') {
        $giay = filter_var($_POST['thoigian'] ?? null, FILTER_VALIDATE_INT);
        if ($giay === false || $giay < 1 || $giay > 60) {
            quayLaiAdmin($url, 'Thời gian chuyển ảnh phải từ 1 đến 60 giây.', false);
        }
        truyVanAdmin('UPDATE slider_cauhinh SET thoigian_giay = $1 WHERE id = 1', [$giay]);
        quayLaiAdmin($url, 'Đã cập nhật thời gian chuyển ảnh.');
    }
    if ($action === 'delete') {
        $ma = maAdmin(INPUT_POST, 'xoaId');
        if (!$ma) quayLaiAdmin($url, 'Mã ảnh slider không hợp lệ.', false);
        xoaBanGhiAdmin('DELETE FROM Slider WHERE MaSlider = $1', $ma, $url, 'ảnh slider', 'Không thể xóa ảnh slider.');
    }
    if ($action !== 'save') quayLaiAdmin($url, 'Yêu cầu không hợp lệ.', false);

    $maSua = maAdmin(INPUT_POST, 'maSlider');
    $banGhi = $maSua ? pg_fetch_assoc(truyVanAdmin('SELECT * FROM Slider WHERE MaSlider = $1', [$maSua])) : null;
    if ($maSua && !$banGhi) quayLaiAdmin($url, 'Không tìm thấy ảnh slider.', false);
    $tieuDeAnh = trim((string)($_POST['tieuDe'] ?? ''));
    $thuTu = filter_var($_POST['thuTu'] ?? null, FILTER_VALIDATE_INT);
    $status = $_POST['status'] ?? '';
    if (mb_strlen($tieuDeAnh) > 100) $loi[] = 'Tiêu đề tối đa 100 ký tự.';
    if ($thuTu === false || $thuTu < 0) $loi[] = 'Thứ tự phải là số nguyên từ 0 trở lên.';
    if (!in_array($status, ['0', '1'], true)) $loi[] = 'Trạng thái ảnh không hợp lệ.';
    $tepMoi = null;
    $tepUpload = $_FILES['HinhAnh'] ?? [];
    if (!$maSua || ($tepUpload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        try {
            if (!is_dir($thuMuc) && !@mkdir($thuMuc, 0755, true) && !is_dir($thuMuc)) {
                throw new RuntimeException('Không thể tạo thư mục ảnh slider.');
            }
            $tepMoi = luuAnhAdmin($tepUpload, $thuMuc);
        } catch (RuntimeException $e) {
            $loi[] = $e->getMessage();
        }
    }
    if ($loi) {
        if ($tepMoi) @unlink($thuMuc . '/' . $tepMoi);
        http_response_code(422);
    } else {
        pg_query($conn, 'BEGIN');
        $result = $maSua
            ? @pg_query_params($conn, 'UPDATE Slider SET HinhAnh = COALESCE($1, HinhAnh), TieuDe = $2, ThuTu = $3, Status = $4 WHERE MaSlider = $5', [$tepMoi, $tieuDeAnh ?: null, $thuTu, $status, $maSua])
            : @pg_query_params($conn, 'INSERT INTO Slider (HinhAnh, TieuDe, ThuTu, Status) VALUES ($1, $2, $3, $4)', [$tepMoi, $tieuDeAnh ?: null, $thuTu, $status]);
        if ($result && pg_affected_rows($result) === 1 && pg_query($conn, 'COMMIT')) {
            quayLaiAdmin($url, $maSua ? 'Đã cập nhật ảnh slider.' : 'Đã thêm ảnh slider.');
        }
        pg_query($conn, 'ROLLBACK');
        if ($tepMoi) @unlink($thuMuc . '/' . $tepMoi);
        error_log(pg_last_error($conn));
        $loi[] = 'Không thể lưu ảnh slider. Vui lòng thử lại.';
        http_response_code(422);
    }
}

$duLieu = $banGhi ?: ['tieuDe' => '', 'thutu' => '1', 'status' => '1', 'hinhanh' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save') {
    $duLieu = ['tieuDe' => trim((string)($_POST['tieuDe'] ?? '')), 'thutu' => (string)($_POST['thuTu'] ?? ''), 'status' => (string)($_POST['status'] ?? '1'), 'hinhanh' => $banGhi['hinhanh'] ?? ''];
}
$tieuDe = 'Quản lý slider';
$ds = truyVanAdmin('SELECT * FROM Slider ORDER BY ThuTu, MaSlider');
ob_start();
?>
<section class="admin-panel admin-form">
    <h2><?= $maSua ? 'Sửa ảnh slider' : 'Thêm ảnh slider' ?></h2>
    <?php if ($loi): ?><div class="alert alert-danger" role="alert"><ul><?php foreach ($loi as $msg): ?><li><?= adminH($msg) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="token" value="<?= adminH(tokenAdmin()) ?>"><input type="hidden" name="action" value="save">
        <?php if ($maSua): ?><input type="hidden" name="maSlider" value="<?= $maSua ?>"><?php endif; ?>
        <div class="form-group"><label for="HinhAnh">Ảnh <?= $maSua ? '(để trống để giữ ảnh hiện tại)' : '' ?></label>
            <?php if ($duLieu['hinhanh']): ?><p><img class="admin-cover" src="../Images/Slider/<?= rawurlencode($duLieu['hinhanh']) ?>" alt="Ảnh hiện tại"></p><?php endif; ?>
            <input class="form-control" type="file" id="HinhAnh" name="HinhAnh" accept="image/jpeg,image/png,image/gif,image/webp" <?= $maSua ? '' : 'required' ?>></div>
        <div class="form-group"><label for="tieuDe">Tiêu đề ảnh</label><input class="form-control" id="tieuDe" name="tieuDe" maxlength="100" value="<?= adminH($duLieu['tieuDe'] ?? '') ?>"></div>
        <div class="form-group"><label for="thuTu">Thứ tự (số nhỏ hiện trước)</label><input class="form-control" type="number" id="thuTu" name="thuTu" min="0" step="1" required value="<?= adminH($duLieu['thutu']) ?>"></div>
        <div class="form-group"><label for="status">Hiển thị</label><select class="form-control" id="status" name="status"><option value="1" <?= $duLieu['status'] === '1' ? 'selected' : '' ?>>Có</option><option value="0" <?= $duLieu['status'] === '0' ? 'selected' : '' ?>>Không</option></select></div>
        <div class="admin-actions"><button class="btn btn-primary">Lưu ảnh</button><?php if ($maSua): ?><a class="btn btn-default" href="<?= $url ?>">Hủy sửa</a><?php endif; ?></div>
    </form>
</section>
<section class="admin-panel admin-form">
    <h2>Thời gian chuyển ảnh</h2>
    <form method="post" class="admin-actions"><input type="hidden" name="token" value="<?= adminH(tokenAdmin()) ?>"><input type="hidden" name="action" value="interval">
        <label for="thoigian">Đổi ảnh sau (giây)</label><input class="form-control" type="number" id="thoigian" name="thoigian" min="1" max="60" required value="<?= (int)$config['thoigian_giay'] ?>"><button class="btn btn-primary">Lưu thời gian</button>
    </form>
</section>
<div class="admin-panel admin-table"><table class="table table-striped">
    <thead><tr><th scope="col">Ảnh</th><th scope="col">Tiêu đề</th><th scope="col">Thứ tự</th><th scope="col">Hiển thị</th><th scope="col">Thao tác</th></tr></thead><tbody>
    <?php while ($row = pg_fetch_assoc($ds)): ?><tr>
        <td><img class="admin-cover" src="../Images/Slider/<?= rawurlencode($row['hinhanh']) ?>" alt=""></td><td><?= adminH($row['tieude'] ?? '—') ?></td><td><?= adminH($row['thutu']) ?></td><td><?= $row['status'] === '1' ? 'Có' : 'Không' ?></td>
        <td><div class="admin-row-actions"><a class="btn btn-default btn-sm" href="?sua=<?= (int)$row['maslider'] ?>">Sửa</a><details><summary class="btn btn-danger btn-sm">Xóa</summary><form method="post"><input type="hidden" name="token" value="<?= adminH(tokenAdmin()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="xoaId" value="<?= (int)$row['maslider'] ?>"><button class="btn btn-danger btn-sm">Xác nhận xóa</button></form></details></div></td>
    </tr><?php endwhile; ?>
    <?php if (!pg_num_rows($ds)): ?><tr><td colspan="5">Chưa có ảnh slider.</td></tr><?php endif; ?>
    </tbody>
</table></div>
<?php
$noiDung = ob_get_clean();
require __DIR__ . '/NguyenHueThuyLinh_LayoutNguyenHueThuyLinhAdmin.php';
