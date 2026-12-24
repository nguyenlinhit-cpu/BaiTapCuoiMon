<?php
session_start();
require_once 'NguyenHueThuyLinh_includes/NguyenHueThuyLinh_DangNhapCookie.php';
kiemTraThaoTacGioHang();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$soLuongThem = filter_input(INPUT_POST, 'soluong', FILTER_VALIDATE_INT) ?? 1;
if (!$id || $id < 1 || $id > 2147483647) {
    veGioHang('Mã sách không hợp lệ.');
}

$cart =& gioHangHienTai();
$soLuongCu = $cart[$id]['soluong'] ?? 0;
if ($soLuongThem < 1 || $soLuongThem > SO_LUONG_SACH_TOI_DA - $soLuongCu) {
    veGioHang('Số lượng mỗi sách trong giỏ phải từ 1 đến ' . SO_LUONG_SACH_TOI_DA . '.');
}

if (!isset($cart[$id])) {
    require_once 'NguyenHueThuyLinh_includes/NguyenHueThuyLinh_dbConnect.php';
    $ketQua = pg_query_params($conn,
        'SELECT masach, tensach, anhbia, giaban FROM sach WHERE masach = $1 AND giaban IS NOT NULL', [$id]);
    $sach = $ketQua ? pg_fetch_assoc($ketQua) : false;
    if (!$sach) {
        veGioHang('Không thể thêm sách này vào giỏ hàng.');
    }
    $cart[$id] = $sach;
}

$cart[$id]['soluong'] = $soLuongCu + $soLuongThem;
veGioHang();
