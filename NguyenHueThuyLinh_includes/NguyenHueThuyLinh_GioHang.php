<?php

const SO_LUONG_SACH_TOI_DA = 99;

function &gioHangHienTai(): array
{
    $maKhach = (int) ($_SESSION['user']['makh'] ?? 0);
    $_SESSION['gioHangTheoKhach'][$maKhach] ??= [];
    return $_SESSION['gioHangTheoKhach'][$maKhach];
}

function dangNhapKhachHang(array $nguoiMua): void
{
    $maKhachTruoc = (int) ($_SESSION['user']['makh'] ?? 0);
    $_SESSION['user'] = $nguoiMua;
    $_SESSION['username'] = $nguoiMua['taikhoan'];
    unset($_SESSION['dadangxuat']);

    if ($maKhachTruoc === (int) $nguoiMua['makh']) {
        return;
    }

    if ($maKhachTruoc === 0 && !empty($_SESSION['gioHangTheoKhach'][0])) {
        $cart =& gioHangHienTai();
        foreach ($_SESSION['gioHangTheoKhach'][0] as $id => $sach) {
            $soLuong = ($cart[$id]['soluong'] ?? 0) + $sach['soluong'];
            $cart[$id] ??= $sach;
            $cart[$id]['soluong'] = min($soLuong, SO_LUONG_SACH_TOI_DA);
        }
        unset($_SESSION['gioHangTheoKhach'][0]);
    }

    session_regenerate_id(true);
    unset($_SESSION['tokenGioHang'], $_SESSION['loiGioHang']);
}

function tokenGioHang(): string
{
    return $_SESSION['tokenGioHang'] ??= bin2hex(random_bytes(32));
}

function veGioHang(?string $loi = null): never
{
    if ($loi !== null) {
        $_SESSION['loiGioHang'] = $loi;
    }
    header('Location: NguyenHueThuyLinh_Giohang.php', true, 303);
    exit;
}

function kiemTraThaoTacGioHang(): void
{
    $token = filter_input(INPUT_POST, 'token');
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !is_string($token)
        || !hash_equals(tokenGioHang(), $token)) {
        veGioHang('Yêu cầu đã hết hiệu lực. Vui lòng thử lại từ trang giỏ hàng.');
    }
}
