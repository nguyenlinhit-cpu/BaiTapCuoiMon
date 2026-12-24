<?php
require_once __DIR__ . '/NguyenHueThuyLinh_PhienAdmin.php';
yeuCauAdmin();
$urlTroVe = 'NguyenHueThuyLinh_QuanLyDonHang.php';
$thanhToan = [0 => 'Chưa thanh toán', 1 => 'Đã thanh toán'];
$giaoHang = [0 => 'Chưa giao', 1 => 'Chờ giao', 2 => 'Đang giao', 3 => 'Đã giao'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    kiemTraTokenAdmin();
    $ma = maAdmin(INPUT_POST, 'ma');
    $tt = filter_input(INPUT_POST, 'thanhtoan');
    $gh = filter_input(INPUT_POST, 'giaohang');
    if (!$ma || !in_array($tt, ['0', '1'], true) || !in_array($gh, ['0', '1', '2', '3'], true)) {
        quayLaiAdmin($urlTroVe, 'Mã đơn hoặc trạng thái không hợp lệ.', false);
    }
    $result = truyVanAdmin('UPDATE DonDatHang SET DaThanhToan = $1, TinhTrangGiaoHang = $2,
        NgayGiao = CASE WHEN $2::smallint = 3 THEN COALESCE(NgayGiao, LOCALTIMESTAMP) ELSE NULL END WHERE MaDonHang = $3', [$tt, $gh, $ma]);
    quayLaiAdmin($urlTroVe . '?ma=' . $ma, pg_affected_rows($result) ? 'Đã cập nhật đơn hàng.' : 'Không tìm thấy đơn hàng.', pg_affected_rows($result) > 0);
}
$ma = maAdmin(INPUT_GET, 'ma');
if (isset($_GET['ma']) && !$ma) {
    quayLaiAdmin($urlTroVe, 'Mã đơn không hợp lệ.', false);
}
$don = $ma ? pg_fetch_assoc(truyVanAdmin('SELECT dh.*, kh.HoTen FROM DonDatHang dh LEFT JOIN KhachHang kh USING (MaKH) WHERE MaDonHang = $1', [$ma])) : null;
if ($ma && !$don) {
    quayLaiAdmin($urlTroVe, 'Không tìm thấy đơn hàng.', false);
}
$tieuDe = 'Quản lý đơn hàng';
ob_start();
?>
<?php if ($don): ?>
<section class="admin-panel">
    <h2>Đơn hàng #<?= $ma ?></h2>
    <p>Khách hàng: <?= adminH($don['hoten'] ?? '—') ?></p>
    <p>Người nhận: <?= adminH($don['hotennguoinhan'] ?? '—') ?> · Điện thoại: <?= adminH($don['dienthoainguoinhan'] ?? '—') ?></p>
    <p>Địa chỉ giao: <?= adminH($don['diachigiaohang'] ?? '—') ?></p>
    <p>Ngày đặt: <?= adminH($don['ngaydat'] ?? '—') ?> · Ngày giao: <?= adminH($don['ngaygiao'] ?? '—') ?></p>
    <form method="post" class="admin-actions">
        <input type="hidden" name="token" value="<?= adminH(tokenAdmin()) ?>">
        <input type="hidden" name="ma" value="<?= $ma ?>">
        <label>Thanh toán <select name="thanhtoan" required><?php foreach ($thanhToan as $giaTri => $nhan): ?><option value="<?= $giaTri ?>" <?= (string)$don['dathanhtoan'] === (string)$giaTri ? 'selected' : '' ?>><?= adminH($nhan) ?></option><?php endforeach; ?></select></label>
        <label>Giao hàng <select name="giaohang" required><?php foreach ($giaoHang as $giaTri => $nhan): ?><option value="<?= $giaTri ?>" <?= (string)$don['tinhtranggiaohang'] === (string)$giaTri ? 'selected' : '' ?>><?= adminH($nhan) ?></option><?php endforeach; ?></select></label>
        <button class="btn btn-primary">Lưu trạng thái</button>
        <a href="<?= $urlTroVe ?>" class="btn btn-default">Về danh sách</a>
    </form>
    <h3>Sách đã đặt</h3>
    <div class="admin-table"><table class="table table-striped">
        <thead><tr><th scope="col">Sách</th><th scope="col">Số lượng</th><th scope="col">Đơn giá (đ)</th><th scope="col">Thành tiền (đ)</th></tr></thead>
        <tbody>
        <?php $chiTiet = truyVanAdmin('SELECT s.TenSach, ct.SoLuong, ct.DonGia, ct.SoLuong * ct.DonGia AS ThanhTien FROM ChiTietDatHang ct LEFT JOIN Sach s USING (MaSach) WHERE MaDonHang = $1 ORDER BY ct.MaSach', [$ma]); ?>
        <?php while ($sach = pg_fetch_assoc($chiTiet)): ?>
            <tr><td><?= adminH($sach['tensach'] ?? '—') ?></td><td><?= adminH($sach['soluong']) ?></td><td><?= number_format((float)$sach['dongia'], 0, ',', '.') ?></td><td><?= number_format((float)$sach['thanhtien'], 0, ',', '.') ?></td></tr>
        <?php endwhile; ?>
        <?php if (!pg_num_rows($chiTiet)): ?><tr><td colspan="4">Chưa có sách trong đơn.</td></tr><?php endif; ?>
        </tbody>
    </table></div>
</section>
<?php endif; ?>
<div class="admin-panel admin-table"><table class="table table-striped">
    <thead><tr><?php foreach (['Mã đơn', 'Khách hàng', 'Ngày đặt', 'Tổng tiền (đ)', 'Thanh toán', 'Giao hàng', 'Thao tác'] as $nhan): ?><th scope="col"><?= adminH($nhan) ?></th><?php endforeach; ?></tr></thead>
    <tbody>
    <?php $ds = truyVanAdmin('SELECT dh.*, kh.HoTen, COALESCE((SELECT SUM(SoLuong * DonGia) FROM ChiTietDatHang ct WHERE ct.MaDonHang = dh.MaDonHang), 0) AS TongTien FROM DonDatHang dh LEFT JOIN KhachHang kh USING (MaKH) ORDER BY dh.MaDonHang DESC'); ?>
    <?php while ($row = pg_fetch_assoc($ds)): ?>
        <tr><td><?= adminH($row['madonhang']) ?></td><td><?= adminH($row['hoten'] ?? '—') ?></td><td><?= adminH($row['ngaydat'] ?? '—') ?></td><td><?= number_format((float)$row['tongtien'], 0, ',', '.') ?></td><td><?= adminH($thanhToan[$row['dathanhtoan']] ?? 'Chưa xác định') ?></td><td><?= adminH($giaoHang[$row['tinhtranggiaohang']] ?? 'Chưa xác định') ?></td><td><a href="?ma=<?= (int)$row['madonhang'] ?>">Chi tiết / Cập nhật</a></td></tr>
    <?php endwhile; ?>
    <?php if (!pg_num_rows($ds)): ?><tr><td colspan="7">Chưa có đơn hàng.</td></tr><?php endif; ?>
    </tbody>
</table></div>
<?php
$noiDung = ob_get_clean();
require __DIR__ . '/NguyenHueThuyLinh_LayoutNguyenHueThuyLinhAdmin.php';
