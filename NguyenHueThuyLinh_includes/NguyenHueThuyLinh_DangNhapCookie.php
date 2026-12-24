<?php
require_once __DIR__ . '/NguyenHueThuyLinh_GioHang.php';

// Tự động đăng nhập bằng COOKIE: chưa đăng nhập, chưa bấm Đăng xuất trong phiên này, và có cookie TenDN + MatKhau
if (!isset($_SESSION['user']) && empty($_SESSION['dadangxuat'])
    && isset($_COOKIE['TenDN'], $_COOKIE['MatKhau'])) {
    require_once __DIR__ . '/NguyenHueThuyLinh_dbConnect.php';
    $result = pg_query_params($conn,
        "SELECT * FROM KhachHang WHERE TaiKhoan = $1 AND MatKhau = $2",
        [$_COOKIE['TenDN'], $_COOKIE['MatKhau']]);
    if ($result && pg_num_rows($result) > 0) {
        dangNhapKhachHang(pg_fetch_assoc($result));
    }
}
?>
