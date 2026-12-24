<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../Admin/NguyenHueThuyLinh_PhienAdmin.php';
require __DIR__ . '/../NguyenHueThuyLinh_includes/NguyenHueThuyLinh_MoTaSach.php';

$kiemTra = [
    'MD5' => GetMD5('abc') === '900150983cd24fb0d6963f7d28e17f72',
    'Văn bản tiếng Việt và định dạng' => locMoTaSach('<p>Đọc <strong>sách</strong></p>', '') === '<p>Đọc <strong>sách</strong></p>',
    'Thuộc tính ngoài danh sách cho phép' => locMoTaSach('<p data-note="mẫu">Đọc sách</p>', '') === '<p>Đọc sách</p>',
    'Ảnh trong thư mục website' => locMoTaSach('<img src="/lab/Uploads/Buoi5/B%C3%ACa.png" alt="Bìa">', '/lab')
        === '<img src="Uploads/Buoi5/B%C3%ACa.png" alt="Bìa">',
    'Ảnh đã lưu' => locMoTaSach('<img src="Uploads/Buoi5/anh.jpg" alt="Ảnh">', '')
        === '<img src="Uploads/Buoi5/anh.jpg" alt="Ảnh">',
    'Ảnh ngoài thư viện' => locMoTaSach('<img src="/lab/Images/bia.png">', '/lab') === '',
    'Mô tả trống' => locMoTaSach('', '') === '',
];
foreach ($kiemTra as $ten => $dat) {
    if (!$dat) {
        fwrite(STDERR, "Không đạt: $ten\n");
        exit(1);
    }
}
echo 'Buổi 5: ' . count($kiemTra) . " kiểm tra đạt.\n";
