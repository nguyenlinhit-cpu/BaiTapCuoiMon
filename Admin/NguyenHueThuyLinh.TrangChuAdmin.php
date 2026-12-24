<?php
require_once __DIR__ . '/NguyenHueThuyLinh_PhienAdmin.php';
yeuCauAdmin();

$tieuDe = 'Tổng quan quản trị';
ob_start();
?>
<div class="admin-grid">
    <a class="admin-panel" href="NguyenHueThuyLinh_QuanLySach.php">Quản lý sách</a>
    <a class="admin-panel" href="NguyenHueThuyLinh_QuanLyChuDe.php">Quản lý chủ đề</a>
    <a class="admin-panel" href="NguyenHueThuyLinh_QuanLyNhaXuatBan.php">Quản lý nhà xuất bản</a>
    <a class="admin-panel" href="NguyenHueThuyLinh_QuanLyKhachHang.php">Quản lý khách hàng</a>
    <a class="admin-panel" href="NguyenHueThuyLinh_QuanLyDonHang.php">Quản lý đơn hàng</a>
    <a class="admin-panel" href="NguyenHueThuyLinh_QuanLyBinhLuan.php">Quản lý bình luận</a>
    <a class="admin-panel" href="NguyenHueThuyLinh_QuanLySlider.php">Quản lý slider</a>
</div>
<?php
$noiDung = ob_get_clean();
require __DIR__ . '/NguyenHueThuyLinh_LayoutNguyenHueThuyLinhAdmin.php';
