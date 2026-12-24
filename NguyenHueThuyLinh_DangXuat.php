<?php
session_start();
unset($_SESSION['user'], $_SESSION['username'], $_SESSION['tokenGioHang'], $_SESSION['loiGioHang'],
    $_SESSION['dangNhapDeDatHang'], $_SESSION['loiDatHang'], $_SESSION['donHangVuaDat']);
$_SESSION['dadangxuat'] = true;
session_regenerate_id(true);
setcookie('TenDN', '', time() - 3600);
setcookie('MatKhau', '', time() - 3600);
header('Location: NguyenHueThuyLinh_DangNhap.php');
exit;
