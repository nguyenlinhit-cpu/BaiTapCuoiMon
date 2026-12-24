<?php
$tieuDe = 'Quản lý khách hàng';
$tieuDeCot = ['Mã khách hàng', 'Họ tên', 'Tài khoản', 'Email', 'Điện thoại'];
$sql = 'SELECT MaKH, HoTen, TaiKhoan, Email, DienThoai FROM KhachHang ORDER BY MaKH';
require __DIR__ . '/NguyenHueThuyLinh_BangQuanLy.php';
