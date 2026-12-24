<?php
session_start();
require_once __DIR__ . '/NguyenHueThuyLinh_DangNhapCookie.php';
require_once __DIR__ . '/NguyenHueThuyLinh_dbConnect.php';
require_once __DIR__ . '/NguyenHueThuyLinh_ThanhToan.php';

function tokenThanhToan(int $maDon): string
{
    return hash_hmac('sha256', "thanh-toan-$maDon", tokenGioHang());
}

$nguoiMua = $_SESSION['user'] ?? null;
if (empty($nguoiMua['makh'])) {
    $_SESSION['dangNhapDeDatHang'] = true;
    header('Location: NguyenHueThuyLinh_DangNhap.php', true, 303);
    exit;
}

$maKhach = (int) $nguoiMua['makh'];
$cart = gioHangHienTai();
$soTienDatMua = (int) round(array_sum(array_map(static fn($sach) => $sach['giaban'] * $sach['soluong'], $cart)));
$tokenDatMua = hash_hmac('sha256', serialize([$maKhach, $cart]), tokenGioHang());
$homNay = (new DateTimeImmutable('today', new DateTimeZone('Asia/Ho_Chi_Minh')))->format('Y-m-d');
