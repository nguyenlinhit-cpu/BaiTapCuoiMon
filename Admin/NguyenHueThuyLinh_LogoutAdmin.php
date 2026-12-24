<?php
require_once __DIR__ . '/NguyenHueThuyLinh_PhienAdmin.php';
yeuCauAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit;
}

kiemTraTokenAdmin();
$_SESSION = [];
session_regenerate_id(true);
header('Location: NguyenHueThuyLinh.DangNhap.php', true, 303);
exit;
