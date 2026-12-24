<?php
session_start();
require_once 'NguyenHueThuyLinh_includes/NguyenHueThuyLinh_DangNhapCookie.php';
$tittle = 'Giỏ hàng';
$cart = gioHangHienTai();
$loi = $_SESSION['loiGioHang'] ?? null;
unset($_SESSION['loiGioHang']);
ob_start();
?>

<h2 class="text-center">GIỎ HÀNG</h2>
<?php if ($loi): ?>
    <p class="alert alert-danger" role="alert"><?= htmlspecialchars($loi) ?></p>
<?php endif; ?>
<?php if ($cart): ?>
    <form id="xoaSach" action="NguyenHueThuyLinh_xoasp.php" method="post">
        <input type="hidden" name="token" value="<?= tokenGioHang() ?>">
    </form>
    <form action="NguyenHueThuyLinh_capnhat.php" method="post">
        <input type="hidden" name="token" value="<?= tokenGioHang() ?>">
        <?php
        $chinhSuaGioHang = true;
        include 'NguyenHueThuyLinh_includes/NguyenHueThuyLinh_BangGioHang.php';
        ?>
        <div class="text-center">
            <button type="submit" class="btn btn-primary">Cập nhật</button>
            <a href="NguyenHueThuyLinh_index.php" class="btn btn-success">Mua tiếp</a>
            <button type="submit" formaction="NguyenHueThuyLinh_huyNguyenHueThuyLinh_giohang.php" formnovalidate class="btn btn-danger">Hủy giỏ hàng</button>
            <a href="NguyenHueThuyLinh_datmua.php" class="btn btn-warning">Đặt mua</a>
        </div>
    </form>
<?php else: ?>
    <p class="text-center">Giỏ hàng trống.</p>
    <p class="text-center"><a href="NguyenHueThuyLinh_index.php" class="btn btn-info">Về trang chủ</a></p>
<?php endif; ?>

<?php
$content = ob_get_clean();
include 'NguyenHueThuyLinh_includes/NguyenHueThuyLinh_Layout.php';
