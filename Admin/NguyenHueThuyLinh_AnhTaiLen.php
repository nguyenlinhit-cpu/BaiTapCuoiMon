<?php

function luuAnhAdmin(array $anh, string $thuMuc): string
{
    if (($anh['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Vui lòng chọn ảnh hợp lệ, tối đa 5 MB.');
    }
    if ($anh['size'] > 5 * 1024 * 1024) {
        throw new RuntimeException('Ảnh tải lên tối đa 5 MB.');
    }

    $dinhDang = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif', IMAGETYPE_WEBP => 'webp'];
    $thongTin = @getimagesize($anh['tmp_name']);
    if ($thongTin === false || !isset($dinhDang[$thongTin[2]])) {
        throw new RuntimeException('Vui lòng chọn ảnh JPG, PNG, GIF hoặc WebP.');
    }

    $tenTep = bin2hex(random_bytes(16)) . '.' . $dinhDang[$thongTin[2]];
    if (!move_uploaded_file($anh['tmp_name'], $thuMuc . '/' . $tenTep)) {
        throw new RuntimeException('Không thể lưu ảnh. Hãy kiểm tra quyền ghi của thư mục.');
    }
    return $tenTep;
}
