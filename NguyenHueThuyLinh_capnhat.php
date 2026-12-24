<?php
session_start();
require_once 'NguyenHueThuyLinh_includes/NguyenHueThuyLinh_DangNhapCookie.php';
kiemTraThaoTacGioHang();

$gioHang =& gioHangHienTai();
$cart = $gioHang;
$soLuongMoi = filter_input(INPUT_POST, 'soluong', FILTER_DEFAULT, FILTER_REQUIRE_ARRAY);
if (!is_array($soLuongMoi)) {
    veGioHang('Vui lòng nhập số lượng sách.');
}

foreach (array_intersect_key($soLuongMoi, $cart) as $id => $giaTri) {
    $soLuong = filter_var($giaTri, FILTER_VALIDATE_INT);
    if ($soLuong === false || $soLuong > SO_LUONG_SACH_TOI_DA) {
        veGioHang('Vui lòng nhập số lượng nguyên, tối đa ' . SO_LUONG_SACH_TOI_DA . ' cuốn mỗi sách.');
    }
    if ($soLuong > 0) {
        $cart[$id]['soluong'] = $soLuong;
    } else {
        unset($cart[$id]);
    }
}

$gioHang = $cart;
veGioHang();
