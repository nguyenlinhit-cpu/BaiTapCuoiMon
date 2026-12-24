<?php
require_once __DIR__ . '/NguyenHueThuyLinh_PhienAdmin.php';
if (!isset($trangDangNhap)) {
    yeuCauAdmin();
}
$menuAdmin = [
    'NguyenHueThuyLinh_QuanLySach.php' => 'Sách',
    'NguyenHueThuyLinh_QuanLyChuDe.php' => 'Chủ đề',
    'NguyenHueThuyLinh_QuanLyNhaXuatBan.php' => 'Nhà xuất bản',
    'NguyenHueThuyLinh_QuanLyKhachHang.php' => 'Khách hàng',
    'NguyenHueThuyLinh_QuanLyDonHang.php' => 'Đơn hàng',
    'NguyenHueThuyLinh_QuanLyBinhLuan.php' => 'Bình luận',
    'NguyenHueThuyLinh_QuanLySlider.php' => 'Slider',
];
$trangHienTai = basename($_SERVER['SCRIPT_NAME']);
if ($trangHienTai === 'NguyenHueThuyLinh_index.php') {
    $trangHienTai = 'NguyenHueThuyLinh.TrangChuAdmin.php';
} elseif ($trangHienTai === 'NguyenHueThuyLinh_ThemSach.php') {
    $trangHienTai = 'NguyenHueThuyLinh_QuanLySach.php';
}
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= adminH($tieuDe) ?> | Quản trị Sách Online</title>
    <link rel="stylesheet" href="../css/bootstrap.css">
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
<header class="admin-header">
    <div class="admin-wrap admin-bar">
        <a class="admin-brand" href="NguyenHueThuyLinh.TrangChuAdmin.php">Sách Online <span>Quản trị</span></a>
        <?php if (isset($_SESSION['admin'])): ?>
            <div class="admin-account">
                <span><?= adminH($_SESSION['admin']['hoten']) ?></span>
                <form action="NguyenHueThuyLinh_LogoutAdmin.php" method="post">
                    <input type="hidden" name="token" value="<?= adminH(tokenAdmin()) ?>">
                    <button class="btn btn-default btn-sm" type="submit">Đăng xuất</button>
                </form>
            </div>
        <?php else: ?>
            <a href="../NguyenHueThuyLinh_index.php">Về cửa hàng</a>
        <?php endif; ?>
    </div>
    <?php if (isset($_SESSION['admin'])): ?>
        <nav class="admin-wrap admin-nav" aria-label="Quản trị">
            <a href="NguyenHueThuyLinh.TrangChuAdmin.php" <?= $trangHienTai === 'NguyenHueThuyLinh.TrangChuAdmin.php' ? 'aria-current="page"' : '' ?>>Tổng quan</a>
            <?php foreach ($menuAdmin as $url => $nhan): ?>
                <a href="<?= adminH($url) ?>" <?= $url === $trangHienTai ? 'aria-current="page"' : '' ?>><?= adminH($nhan) ?></a>
            <?php endforeach; ?>
        </nav>
    <?php endif; ?>
</header>
<main class="admin-wrap admin-main<?= isset($trangDangNhap) ? ' admin-login' : '' ?>">
    <h1><?= adminH($tieuDe) ?></h1>
    <?php if (isset($_SESSION['thongBaoAdmin'])): ?>
        <?php [$thongBaoAdmin, $thanhCongAdmin] = $_SESSION['thongBaoAdmin']; ?>
        <?php unset($_SESSION['thongBaoAdmin']); ?>
        <p class="alert <?= $thanhCongAdmin ? 'alert-success' : 'alert-danger' ?>" role="<?= $thanhCongAdmin ? 'status' : 'alert' ?>"><?= adminH($thongBaoAdmin) ?></p>
    <?php endif; ?>
    <?= $noiDung ?>
</main>
<footer class="admin-wrap admin-footer">Nguyễn Huệ Thùy Linh · Bài thực hành Buổi 5</footer>
</body>
</html>
