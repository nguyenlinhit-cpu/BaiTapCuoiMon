<?php
require_once __DIR__ . '/NguyenHueThuyLinh_PhienAdmin.php';
require_once __DIR__ . '/NguyenHueThuyLinh_AnhTaiLen.php';
yeuCauAdmin();

$callback = filter_input(INPUT_GET, 'CKEditorFuncNum', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
if ($callback === false || $callback === null) {
    http_response_code(400);
    exit('Yêu cầu tải ảnh không hợp lệ.');
}

$thuMuc = __DIR__ . '/../Uploads/Buoi5';
$thongBao = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    kiemTraTokenAdmin();
    try {
        if (!is_dir($thuMuc) && !@mkdir($thuMuc, 0755) && !is_dir($thuMuc)) {
            throw new RuntimeException('Không thể tạo thư mục ảnh mô tả.');
        }
        $tep = luuAnhAdmin($_FILES['upload'] ?? [], $thuMuc);
        $url = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/') . '/Uploads/Buoi5/' . rawurlencode($tep);
        header('Content-Type: text/html; charset=UTF-8');
        echo '<script>window.parent.CKEDITOR.tools.callFunction(' . $callback . ', ' . json_encode($url, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) . ');</script>';
        exit;
    } catch (RuntimeException $e) {
        $thongBao = $e->getMessage();
    }
}
http_response_code(422);
header('Content-Type: text/html; charset=UTF-8');
echo '<script>window.parent.CKEDITOR.tools.callFunction(' . $callback . ', "", ' . json_encode($thongBao, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) . ');</script>';
