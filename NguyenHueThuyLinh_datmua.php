<?php
require 'NguyenHueThuyLinh_includes/NguyenHueThuyLinh_DatMua.php';
if (!$cart) {
    veGioHang();
}

$tittle = 'Đặt mua';
$loiDatHang = $_SESSION['loiDatHang'] ?? [];
unset($_SESSION['loiDatHang']);
$duLieuNhap = ($loiDatHang['makh'] ?? null) === $maKhach ? $loiDatHang['duLieu'] : [];
$hoTen = $duLieuNhap['hoTen'] ?? $nguoiMua['hoten'] ?? '';
$soDienThoai = $duLieuNhap['soDienThoai'] ?? $nguoiMua['dienthoai'] ?? '';
$email = $duLieuNhap['email'] ?? $nguoiMua['email'] ?? '';
$diaChi = $duLieuNhap['diaChi'] ?? $nguoiMua['diachi'] ?? '';
$ngayGiaoHang = $duLieuNhap['ngayGiaoHang'] ?? '';
$coTaiKhoanNganHang = (bool) cauHinhNganHang();
$logoThanhToan = [
    'momo' => 'Images/momo.png',
    'zalopay' => is_file(__DIR__ . '/Images/zalopay.png') ? 'Images/zalopay.png'
        : 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/ad/Zalopay_horizontal_logo_2025.svg/330px-Zalopay_horizontal_logo_2025.svg.png',
];
$bieuTuongThanhToan = ['cod' => 'glyphicon-shopping-cart', 'bank' => 'glyphicon-credit-card'];
$phuongThuc = $duLieuNhap['phuongThuc'] ?? 'cod';
if (loiPhuongThucThanhToan($phuongThuc, $soTienDatMua) !== '') {
    $phuongThuc = 'cod';
}
ob_start();
?>

<h2>CHI TIẾT ĐƠN HÀNG</h2>
<?php
$chinhSuaGioHang = false;
include 'NguyenHueThuyLinh_includes/NguyenHueThuyLinh_BangGioHang.php';
?>

<h2 class="text-center">Thông tin đặt hàng</h2>
<?php if ($duLieuNhap): ?>
    <p class="alert alert-danger" role="alert"><?= htmlspecialchars($loiDatHang['thongBao']) ?></p>
<?php endif; ?>
<form action="NguyenHueThuyLinh_xacnhandathang.php" method="post">
    <input type="hidden" name="token" value="<?= $tokenDatMua ?>">
    <div class="form-group">
        <label for="hoTen">Họ và tên</label>
        <input type="text" class="form-control" id="hoTen" name="hoTen" maxlength="100"
               value="<?= htmlspecialchars($hoTen) ?>" autocomplete="name" required>
    </div>
    <div class="form-group">
        <label for="soDienThoai">Số điện thoại</label>
        <input type="tel" class="form-control" id="soDienThoai" name="soDienThoai" maxlength="10" pattern="0[0-9]{9}"
               value="<?= htmlspecialchars($soDienThoai) ?>" autocomplete="tel-national" required>
    </div>
    <div class="form-group">
        <label for="email">Email nhận thông báo</label>
        <input type="email" class="form-control" id="email" name="email" maxlength="254"
               value="<?= htmlspecialchars($email) ?>" autocomplete="email" required>
    </div>
    <div class="form-group">
        <label for="diaChi">Địa chỉ</label>
        <input type="text" class="form-control" id="diaChi" name="diaChi" maxlength="250"
               value="<?= htmlspecialchars($diaChi) ?>" autocomplete="street-address" required>
    </div>
    <div class="form-group">
        <label for="ngayGiaoHang">Chọn ngày giao hàng</label>
        <input type="date" class="form-control" id="ngayGiaoHang" name="ngayGiaoHang" min="<?= $homNay ?>"
               value="<?= htmlspecialchars($ngayGiaoHang) ?>" required>
    </div>
    <link rel="stylesheet" href="css/chon-thanhtoan.css">
    <fieldset class="form-group chon-thanh-toan">
        <legend>Phương thức thanh toán</legend>
        <?php foreach (PHUONG_THUC_THANH_TOAN as $maPhuongThuc => $tenPhuongThuc): ?>
            <?php $loi = loiPhuongThucThanhToan($maPhuongThuc, $soTienDatMua); ?>
            <label class="lua-chon-thanh-toan<?= $loi ? ' chua-kha-dung' : '' ?>">
                <input type="radio" name="phuongThuc" value="<?= $maPhuongThuc ?>" required
                       <?= $phuongThuc === $maPhuongThuc ? 'checked' : '' ?> <?= $loi ? 'disabled' : '' ?>>
                <span class="bieu-tuong-thanh-toan" aria-hidden="true">
                    <?php if (isset($logoThanhToan[$maPhuongThuc])): ?>
                        <img src="<?= htmlspecialchars($logoThanhToan[$maPhuongThuc]) ?>" alt="" width="54" height="32"
                             referrerpolicy="no-referrer">
                    <?php else: ?>
                        <span class="glyphicon <?= $bieuTuongThanhToan[$maPhuongThuc] ?>"></span>
                    <?php endif; ?>
                </span>
                <span class="ten-thanh-toan">
                    <strong><?= $tenPhuongThuc ?></strong>
                    <?php if ($loi): ?>
                        <small class="text-muted"><?= htmlspecialchars($loi) ?></small>
                    <?php elseif ($maPhuongThuc === 'bank' && !$coTaiKhoanNganHang): ?>
                        <small class="text-muted">Hiện mã QR minh họa sau khi đặt hàng</small>
                    <?php endif; ?>
                </span>
            </label>
        <?php endforeach; ?>
        <?php if (getenv('PAYMENT_MODE') !== 'production' && !cauHinhCongThanhToan('momo')): ?>
            <p><a href="https://developers.momo.vn/v3/vi/checkout/" target="_blank" rel="noreferrer">Xem demo cổng thanh toán MoMo</a></p>
        <?php endif; ?>
    </fieldset>
    <div class="text-center">
        <a href="NguyenHueThuyLinh_Giohang.php" class="btn btn-default">Về giỏ hàng</a>
        <button type="submit" class="btn btn-warning">Đặt hàng</button>
    </div>
</form>

<?php
$content = ob_get_clean();
include 'NguyenHueThuyLinh_includes/NguyenHueThuyLinh_Layout.php';
