<?php
require_once __DIR__ . '/NguyenHueThuyLinh_PhienAdmin.php';
yeuCauAdmin();

$tenSach = trim(filter_input(INPUT_GET, 'tenSach') ?? '');
$maNXB = maAdmin(INPUT_GET, 'nhaXuatBan');
$maChuDe = maAdmin(INPUT_GET, 'chuDe');
$huongSapXep = ['az' => 'ASC', 'za' => 'DESC'];
$sapXep = filter_input(INPUT_GET, 'sapXep');
$sapXep = isset($huongSapXep[$sapXep]) ? $sapXep : null;
$thuTu = $sapXep === null ? '' : 'lower(s.TenSach) ' . $huongSapXep[$sapXep] . ', ';
$trang = filter_input(INPUT_GET, 'trang', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 1;
$soSachMoiTrang = 6;

$nhaXuatBan = array_column(pg_fetch_all(truyVanAdmin('SELECT MaNXB, TenNXB FROM NhaXuatBan ORDER BY TenNXB')), 'tennxb', 'manxb');
$chuDe = array_column(pg_fetch_all(truyVanAdmin('SELECT MaCD, TenChuDe FROM ChuDe ORDER BY TenChuDe')), 'tenchude', 'macd');
$maNXB = isset($nhaXuatBan[$maNXB]) ? $maNXB : null;
$maChuDe = isset($chuDe[$maChuDe]) ? $maChuDe : null;
$boLoc = ['tenSach' => $tenSach, 'nhaXuatBan' => $maNXB, 'chuDe' => $maChuDe, 'sapXep' => $sapXep];
$urlTroVe = 'NguyenHueThuyLinh_QuanLySach.php?' . http_build_query($boLoc + ['trang' => $trang]);

$dieuKien = ' WHERE (strpos(lower(s.TenSach), lower($1)) > 0 OR $1 = \'\')
    AND ($2::integer IS NULL OR s.MaNXB = $2)
    AND ($3::integer IS NULL OR s.MaCD = $3)';
$thamSoLoc = [$tenSach, $maNXB, $maChuDe];
if ($_SERVER['REQUEST_METHOD'] === 'GET' && filter_input(INPUT_GET, 'goiY') === '1') {
    $goiY = truyVanAdmin('SELECT DISTINCT s.TenSach FROM Sach s' . $dieuKien . ' ORDER BY s.TenSach LIMIT 8', $thamSoLoc);
    header('Content-Type: application/json; charset=UTF-8');
    header('Cache-Control: no-store');
    echo json_encode(array_column(pg_fetch_all($goiY), 'tensach'), JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    kiemTraTokenAdmin();
    $maXoa = maAdmin(INPUT_POST, 'xoaId');
    if (!$maXoa) {
        quayLaiAdmin($urlTroVe, 'Mã sách không hợp lệ.', false);
    }
    xoaBanGhiAdmin(
        'WITH xoaLienKet AS (DELETE FROM VietSach WHERE MaSach = $1) DELETE FROM Sach WHERE MaSach = $1',
        $maXoa, $urlTroVe, 'sách', 'Không thể xóa sách đã có trong đơn hàng.'
    );
}

$maXoa = maAdmin(INPUT_GET, 'xoa');
if ($maXoa) {
    $sachXoa = pg_fetch_assoc(truyVanAdmin('SELECT TenSach FROM Sach WHERE MaSach = $1', [$maXoa]));
    if (!$sachXoa) {
        quayLaiAdmin($urlTroVe, 'Không tìm thấy sách.', false);
    }
    $nhanXoa = 'sách';
    $tenXoa = $sachXoa['tensach'];
}

$tongSach = (int)pg_fetch_result(truyVanAdmin('SELECT count(*) FROM Sach s' . $dieuKien, $thamSoLoc), 0, 0);
$tongTrang = max(1, (int)ceil($tongSach / $soSachMoiTrang));
$trang = min($trang, $tongTrang);

$sach = truyVanAdmin(
    'SELECT s.MaSach, s.TenSach, s.AnhBia, s.NgayCapNhat, s.SoLuongBan, s.GiaBan, cd.TenChuDe, nxb.TenNXB
     FROM Sach s
     LEFT JOIN ChuDe cd ON s.MaCD = cd.MaCD
     LEFT JOIN NhaXuatBan nxb ON s.MaNXB = nxb.MaNXB' . $dieuKien . '
     ORDER BY ' . $thuTu . 's.MaSach DESC LIMIT $4 OFFSET $5',
    [...$thamSoLoc, $soSachMoiTrang, ($trang - 1) * $soSachMoiTrang]
);

$sapXepTiep = $sapXep === 'az' ? 'za' : 'az';
$nhanSapXep = $sapXepTiep === 'az' ? 'A–Z' : 'Z–A';
$tieuDe = 'Quản lý sách';
ob_start();
?>
<?php if ($maXoa) require __DIR__ . '/NguyenHueThuyLinh_XacNhanXoa.php'; ?>
<div class="admin-toolbar">
    <a class="btn btn-primary" href="NguyenHueThuyLinh_ThemSach.php">Thêm mới</a>
    <form class="admin-search form-inline" action="NguyenHueThuyLinh_QuanLySach.php" method="get" role="search">
        <?php if ($sapXep !== null): ?><input type="hidden" name="sapXep" value="<?= adminH($sapXep) ?>"><?php endif; ?>
        <div class="form-group">
            <label for="tenSach">Tên sách</label>
            <div class="admin-ten-sach">
                <input type="search" class="form-control" id="tenSach" name="tenSach" value="<?= adminH($tenSach) ?>"
                       placeholder="Nhập tên sách" autocomplete="off">
                <ul class="admin-goi-y" id="goiYTenSach" role="listbox" aria-label="Tên sách gợi ý" hidden></ul>
            </div>
        </div>
        <div class="form-group">
            <label for="nhaXuatBan">Nhà xuất bản</label>
            <select class="form-control" id="nhaXuatBan" name="nhaXuatBan">
                <option value="">Tất cả nhà xuất bản</option>
                <?php foreach ($nhaXuatBan as $ma => $tenNXB): ?>
                    <option value="<?= (int)$ma ?>"<?= $ma === $maNXB ? ' selected' : '' ?>><?= adminH($tenNXB) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="chuDe">Chủ đề</label>
            <select class="form-control" id="chuDe" name="chuDe">
                <option value="">Tất cả chủ đề</option>
                <?php foreach ($chuDe as $ma => $tenChuDe): ?>
                    <option value="<?= (int)$ma ?>"<?= $ma === $maChuDe ? ' selected' : '' ?>><?= adminH($tenChuDe) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </form>
</div>
<div class="admin-panel admin-table">
    <table class="table table-striped">
        <thead>
        <tr>
            <th scope="col"<?php if ($sapXep !== null): ?> aria-sort="<?= $sapXep === 'az' ? 'ascending' : 'descending' ?>"<?php endif; ?>>
                Tên sách
                <?php if ($sapXep !== null): ?><span aria-hidden="true"><?= $sapXep === 'az' ? '↑' : '↓' ?></span><?php endif; ?>
                <a class="btn btn-default btn-xs" href="?<?= adminH(http_build_query(['sapXep' => $sapXepTiep] + $boLoc)) ?>"
                   aria-label="Sắp xếp tên sách <?= $nhanSapXep ?>"><?= $nhanSapXep ?></a>
            </th>
            <th scope="col">Ảnh bìa</th>
            <th scope="col">Ngày cập nhật</th>
            <th scope="col">Số lượng</th>
            <th scope="col">Giá bán</th>
            <th scope="col">Chủ đề</th>
            <th scope="col">Nhà xuất bản</th>
            <th scope="col">Hành động</th>
        </tr>
        </thead>
        <tbody>
        <?php while ($row = pg_fetch_assoc($sach)): ?>
            <?php $giaBan = $row['giaban'] === null ? '—' : rtrim(rtrim(number_format((float)$row['giaban'], 2, ',', '.'), '0'), ',') . ' ₫'; ?>
            <tr>
                <th scope="row"><?= adminH($row['tensach']) ?></th>
                <td><img class="admin-cover" src="../Images/<?= rawurlencode($row['anhbia'] ?: '100X125.gif') ?>" alt=""></td>
                <td><?= $row['ngaycapnhat'] ? date('d/m/Y', strtotime($row['ngaycapnhat'])) : '—' ?></td>
                <td><?= adminH($row['soluongban'] ?? '—') ?></td>
                <td><?= adminH($giaBan) ?></td>
                <td><?= adminH($row['tenchude'] ?? '—') ?></td>
                <td><?= adminH($row['tennxb'] ?? '—') ?></td>
                <td><div class="admin-row-actions">
                    <a class="btn btn-default btn-sm" href="NguyenHueThuyLinh_ThemSach.php?id=<?= (int)$row['masach'] ?>" aria-label="Sửa <?= adminH($row['tensach']) ?>">Sửa</a>
                    <a class="btn btn-default btn-sm" href="../NguyenHueThuyLinh_Chitietsach.php?id=<?= (int)$row['masach'] ?>" aria-label="Chi tiết <?= adminH($row['tensach']) ?>">Chi tiết</a>
                    <a class="btn btn-danger btn-sm" href="?<?= adminH(http_build_query($boLoc + ['trang' => $trang, 'xoa' => (int)$row['masach']])) ?>" aria-label="Xóa <?= adminH($row['tensach']) ?>">Xóa</a>
                </div></td>
            </tr>
        <?php endwhile; ?>
        <?php if (pg_num_rows($sach) === 0): ?>
            <tr><td colspan="8" class="text-center">Không tìm thấy sách.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
    <nav aria-label="Phân trang sách">
        <ul class="pagination">
            <li class="<?= $trang <= 1 ? 'disabled' : '' ?>">
                <?php if ($trang > 1): ?><a href="?<?= adminH(http_build_query($boLoc + ['trang' => $trang - 1])) ?>" aria-label="Trang trước">&laquo;</a>
                <?php else: ?><span aria-hidden="true">&laquo;</span><?php endif; ?>
            </li>
            <?php for ($i = max(1, $trang - 2); $i <= min($tongTrang, $trang + 2); $i++): ?>
                <li class="<?= $i === $trang ? 'active' : '' ?>">
                    <a href="?<?= adminH(http_build_query($boLoc + ['trang' => $i])) ?>"
                       <?= $i === $trang ? 'aria-current="page"' : '' ?>><?= $i ?></a>
                </li>
            <?php endfor; ?>
            <li class="<?= $trang >= $tongTrang ? 'disabled' : '' ?>">
                <?php if ($trang < $tongTrang): ?><a href="?<?= adminH(http_build_query($boLoc + ['trang' => $trang + 1])) ?>" aria-label="Trang sau">&raquo;</a>
                <?php else: ?><span aria-hidden="true">&raquo;</span><?php endif; ?>
            </li>
        </ul>
    </nav>
<script src="../js/admin-goi-y-sach.js?v=2" defer></script>
<?php
$noiDung = ob_get_clean();
require __DIR__ . '/NguyenHueThuyLinh_LayoutNguyenHueThuyLinhAdmin.php';
