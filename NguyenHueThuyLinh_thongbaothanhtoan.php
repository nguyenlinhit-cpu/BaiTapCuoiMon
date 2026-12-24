<?php
require __DIR__ . '/NguyenHueThuyLinh_includes/NguyenHueThuyLinh_ThanhToan.php';

$phuongThuc = filter_input(INPUT_GET, 'cong');
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !in_array($phuongThuc, ['momo', 'zalopay'], true)) {
    http_response_code(404);
    exit;
}
$cauHinh = cauHinhCongThanhToan($phuongThuc);
$noiDung = file_get_contents('php://input', length: 32769);
$duLieu = is_string($noiDung) && strlen($noiDung) <= 32768
    ? json_decode($noiDung, true, 16, JSON_BIGINT_AS_STRING) : null;
$giaoDich = $cauHinh && is_array($duLieu) ? docThongBaoThanhToan($phuongThuc, $cauHinh, $duLieu) : null;
$thanhCong = $giaoDich === [];
if ($giaoDich) {
    require __DIR__ . '/NguyenHueThuyLinh_includes/NguyenHueThuyLinh_dbConnect.php';
    $thanhCong = ghiNhanThanhToan($conn, $phuongThuc, $cauHinh['moiTruong'], ...$giaoDich);
}

if ($phuongThuc === 'momo') {
    http_response_code($thanhCong ? 204 : 400);
    exit;
}
header('Content-Type: application/json');
echo json_encode(['return_code' => $thanhCong ? 1 : 2, 'return_message' => $thanhCong ? 'Success' : 'Invalid']);
