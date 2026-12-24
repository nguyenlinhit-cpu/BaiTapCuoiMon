<?php
session_start();
require_once 'NguyenHueThuyLinh_includes/NguyenHueThuyLinh_DangNhapCookie.php';
kiemTraThaoTacGioHang();

$cart =& gioHangHienTai();
$cart = [];
veGioHang();
