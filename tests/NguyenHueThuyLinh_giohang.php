<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../NguyenHueThuyLinh_includes/NguyenHueThuyLinh_GioHang.php';
session_start();

try {
    $_SESSION['cart'] = [9 => ['soluong' => 1]];
    assert(gioHangHienTai() === [], 'A legacy cart has no trusted owner.');

    $khachA = ['makh' => '1', 'taikhoan' => 'khach_a'];
    $khachB = ['makh' => '2', 'taikhoan' => 'khach_b'];
    $gioKhach =& gioHangHienTai();
    $gioKhach[10] = ['soluong' => 2];
    dangNhapKhachHang($khachA);
    assert(gioHangHienTai() === [10 => ['soluong' => 2]], 'Guest items follow the first login.');
    $tokenA = tokenGioHang();

    dangNhapKhachHang($khachB);
    assert(gioHangHienTai() === [], 'Account B cannot see the cart of account A.');
    assert(tokenGioHang() !== $tokenA, 'A form from account A expires when switching accounts.');
    $gioB =& gioHangHienTai();
    $gioB[20] = ['soluong' => 1];

    dangNhapKhachHang($khachA);
    assert(gioHangHienTai() === [10 => ['soluong' => 2]], 'Account A keeps its own cart.');
    $gioA =& gioHangHienTai();
    $gioA = [];

    dangNhapKhachHang($khachB);
    assert(gioHangHienTai() === [20 => ['soluong' => 1]], 'Clearing one cart leaves the other cart intact.');

    unset($_SESSION['user']);
    $gioKhach =& gioHangHienTai();
    $gioKhach[20] = ['soluong' => SO_LUONG_SACH_TOI_DA];
    dangNhapKhachHang($khachB);
    assert(gioHangHienTai() === [20 => ['soluong' => SO_LUONG_SACH_TOI_DA]], 'Guest merge respects the quantity limit.');
    assert(!isset($_SESSION['gioHangTheoKhach'][0]), 'A transferred guest cart is consumed once.');
} finally {
    session_destroy();
}
