<?php
session_start();
require_once 'NguyenHueThuyLinh_includes/NguyenHueThuyLinh_DangNhapCookie.php';
kiemTraThaoTacGioHang();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id) {
    $cart =& gioHangHienTai();
    unset($cart[$id]);
}
veGioHang();
