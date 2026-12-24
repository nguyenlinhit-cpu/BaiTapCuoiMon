<?php
require_once __DIR__ . '/NguyenHueThuyLinh_PhienAdmin.php';
yeuCauAdmin();

if (!isset($trangDanhMuc, $nhanDanhMuc, $bang, $cotMa, $truong)) {
    http_response_code(404);
    exit;
}

$cotTen = array_key_first($truong);
$cacCot = array_keys($truong);
$chonCot = implode(', ', [$cotMa, ...$cacCot]);
$maSua = maAdmin(INPUT_GET, 'sua');
$maXoa = maAdmin(INPUT_GET, 'xoa');
$urlTroVe = $trangDanhMuc;
$dangThem = isset($_GET['them']);
$duLieu = array_fill_keys($cacCot, '');
$loi = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    kiemTraTokenAdmin();
    if (isset($_POST['xoaId'])) {
        $maXoa = maAdmin(INPUT_POST, 'xoaId');
        if (!$maXoa) {
            quayLaiAdmin($urlTroVe, 'Mã ' . $nhanDanhMuc . ' không hợp lệ.', false);
        }
        xoaBanGhiAdmin("DELETE FROM $bang WHERE $cotMa = $1", $maXoa, $urlTroVe, $nhanDanhMuc,
            'Không thể xóa ' . $nhanDanhMuc . ' đang được sách sử dụng.');
    }

    foreach ($truong as $cot => [$nhan, $doDai]) {
        $giaTri = trim((string)filter_input(INPUT_POST, $cot));
        if (($cot === $cotTen && $giaTri === '') || mb_strlen($giaTri) > $doDai) {
            $loi[] = $nhan . ' phải có ' . ($cot === $cotTen ? 'từ 1 đến ' : 'tối đa ') . $doDai . ' ký tự.';
        }
        $duLieu[$cot] = $giaTri;
    }
    if (!$loi) {
        $thamSo = array_map(static fn(string $giaTri) => $giaTri === '' ? null : $giaTri, array_values($duLieu));
        $viTri = array_map(static fn(int $i) => '$' . ($i + 1), array_keys($thamSo));
        if ($maSua) {
            $capNhat = implode(', ', array_map(static fn(string $cot, string $so) => "$cot = $so", $cacCot, $viTri));
            $dieuKien = '$' . (count($thamSo) + 1);
            $ketQua = truyVanAdmin("UPDATE $bang SET $capNhat WHERE $cotMa = $dieuKien", [...$thamSo, $maSua]);
            if (pg_affected_rows($ketQua) === 0) {
                quayLaiAdmin($urlTroVe, 'Không tìm thấy ' . $nhanDanhMuc . '.', false);
            }
            quayLaiAdmin($urlTroVe, 'Đã cập nhật ' . $nhanDanhMuc . ' ' . $duLieu[$cotTen] . '.');
        }
        if (!$dangThem) {
            quayLaiAdmin($urlTroVe, 'Biểu mẫu không hợp lệ.', false);
        }
        $cotThem = implode(', ', $cacCot);
        $giaTriThem = implode(', ', $viTri);
        truyVanAdmin("INSERT INTO $bang ($cotThem) VALUES ($giaTriThem)", $thamSo);
        quayLaiAdmin($urlTroVe, 'Đã thêm ' . $nhanDanhMuc . ' ' . $duLieu[$cotTen] . '.');
    }
    http_response_code(422);
} elseif ($maSua || $maXoa) {
    $row = pg_fetch_assoc(truyVanAdmin("SELECT $chonCot FROM $bang WHERE $cotMa = $1", [$maSua ?? $maXoa]));
    if (!$row) {
        quayLaiAdmin($urlTroVe, 'Không tìm thấy ' . $nhanDanhMuc . '.', false);
    }
    $duLieu = array_intersect_key($row, $duLieu);
}

$ketQua = truyVanAdmin("SELECT $chonCot FROM $bang ORDER BY $cotMa");
$tieuDe = 'Quản lý ' . $nhanDanhMuc;
ob_start();
?>
<?php if ($dangThem || $maSua): ?>
    <form class="admin-panel admin-form admin-edit-panel" method="post">
        <h2><?= $maSua ? 'Sửa ' : 'Thêm mới ' ?><?= adminH($nhanDanhMuc) ?></h2>
        <input type="hidden" name="token" value="<?= adminH(tokenAdmin()) ?>">
        <?php if ($loi): ?>
            <div class="alert alert-danger" role="alert"><ul>
                <?php foreach ($loi as $thongBao): ?><li><?= adminH($thongBao) ?></li><?php endforeach; ?>
            </ul></div>
        <?php endif; ?>
        <?php foreach ($truong as $cot => [$nhan, $doDai]): ?>
            <div class="form-group">
                <label for="<?= adminH($cot) ?>"><?= adminH($nhan) ?></label>
                <input type="<?= $cot === 'dienthoai' ? 'tel' : 'text' ?>" id="<?= adminH($cot) ?>" name="<?= adminH($cot) ?>" class="form-control"
                       maxlength="<?= $doDai ?>" value="<?= adminH($duLieu[$cot]) ?>" <?= $cot === $cotTen ? 'required' : '' ?>>
            </div>
        <?php endforeach; ?>
        <div class="admin-actions">
            <button class="btn btn-primary" type="submit">Lưu</button>
            <a href="<?= adminH($urlTroVe) ?>" class="btn btn-default">Hủy</a>
        </div>
    </form>
<?php elseif ($maXoa): ?>
    <?php $nhanXoa = $nhanDanhMuc; $tenXoa = $duLieu[$cotTen]; ?>
    <?php require __DIR__ . '/NguyenHueThuyLinh_XacNhanXoa.php'; ?>
<?php else: ?>
    <div class="admin-toolbar"><a class="btn btn-primary" href="?them=1">Thêm mới</a></div>
<?php endif; ?>
<div class="admin-panel admin-table">
    <table class="table table-striped">
        <thead>
            <tr>
                <th scope="col">Mã</th>
                <?php foreach ($truong as [$nhan]): ?><th scope="col"><?= adminH($nhan) ?></th><?php endforeach; ?>
                <th scope="col">Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = pg_fetch_assoc($ketQua)): ?>
                <tr>
                    <td><?= (int)$row[$cotMa] ?></td>
                    <?php foreach ($cacCot as $cot): ?><td><?= adminH($row[$cot] ?? '—') ?></td><?php endforeach; ?>
                    <td><div class="admin-row-actions">
                        <a class="btn btn-default btn-sm" href="?sua=<?= (int)$row[$cotMa] ?>" aria-label="Sửa <?= adminH($row[$cotTen]) ?>">Sửa</a>
                        <a class="btn btn-danger btn-sm" href="?xoa=<?= (int)$row[$cotMa] ?>" aria-label="Xóa <?= adminH($row[$cotTen]) ?>">Xóa</a>
                    </div></td>
                </tr>
            <?php endwhile; ?>
            <?php if (pg_num_rows($ketQua) === 0): ?>
                <tr><td colspan="<?= count($cacCot) + 2 ?>">Chưa có dữ liệu.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php
$noiDung = ob_get_clean();
require __DIR__ . '/NguyenHueThuyLinh_LayoutNguyenHueThuyLinhAdmin.php';
