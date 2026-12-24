<?php
require_once __DIR__ . '/NguyenHueThuyLinh_PhienAdmin.php';
require_once __DIR__ . '/NguyenHueThuyLinh_AnhTaiLen.php';
require_once __DIR__ . '/../NguyenHueThuyLinh_includes/NguyenHueThuyLinh_MoTaSach.php';
yeuCauAdmin();

$chuDe = array_column(pg_fetch_all(truyVanAdmin('SELECT MaCD, TenChuDe FROM ChuDe ORDER BY TenChuDe')), 'tenchude', 'macd');
$nhaXuatBan = array_column(pg_fetch_all(truyVanAdmin('SELECT MaNXB, TenNXB FROM NhaXuatBan ORDER BY TenNXB')), 'tennxb', 'manxb');

$duLieu = [
    'TenSach' => '', 'MoTa' => '', 'NgayCapNhat' => (new DateTimeImmutable('now', new DateTimeZone('Asia/Ho_Chi_Minh')))->format('Y-m-d'),
    'SoLuongBan' => '1', 'GiaBan' => '1', 'MaCD' => '', 'MaNXB' => '',
];
$gocWebsite = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/');
$maSach = maAdmin(INPUT_GET, 'id');
$banGhi = null;
if (isset($_GET['id'])) {
    $banGhi = $maSach ? pg_fetch_assoc(truyVanAdmin('SELECT * FROM Sach WHERE MaSach = $1', [$maSach])) : false;
    if (!$banGhi) {
        quayLaiAdmin('NguyenHueThuyLinh_QuanLySach.php', 'Không tìm thấy sách.', false);
    }
    foreach ($duLieu as $truong => $macDinh) {
        $duLieu[$truong] = (string)($banGhi[strtolower($truong)] ?? '');
    }
    $duLieu['NgayCapNhat'] = substr($duLieu['NgayCapNhat'], 0, 10);
    $duLieu['MoTa'] = $banGhi['motahtml'] === 't'
        ? str_replace('src="Uploads/Buoi5/', 'src="' . $gocWebsite . '/Uploads/Buoi5/', $duLieu['MoTa'])
        : nl2br(adminH($duLieu['MoTa']), false);
}
$batBuoc = array_map(static fn(string $giaTri) => !$maSach || trim($giaTri) !== '', $duLieu);
$giaToiThieu = $maSach ? 0 : 1;
$loi = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    kiemTraTokenAdmin();
    foreach ($duLieu as $truong => $macDinh) {
        $duLieu[$truong] = trim(filter_input(INPUT_POST, $truong) ?? '');
    }

    if ($duLieu['TenSach'] === '' || mb_strlen($duLieu['TenSach']) > 100) {
        $loi['TenSach'] = 'Vui lòng nhập tên sách từ 1 đến 100 ký tự.';
    }
    $moTa = '';
    if (strlen($duLieu['MoTa']) <= 100000) {
        $moTa = locMoTaSach($duLieu['MoTa'], $gocWebsite);
    }
    $coMoTa = trim(html_entity_decode(strip_tags($moTa), ENT_QUOTES, 'UTF-8'), " \t\n\r\xc2\xa0") !== '' || str_contains($moTa, '<img ');
    if (strlen($duLieu['MoTa']) > 100000 || ($batBuoc['MoTa'] && !$coMoTa)) {
        $loi['MoTa'] = 'Vui lòng nhập mô tả (tối đa 100 KB).';
    }

    $ngay = preg_match('/\A\d{4}-\d{2}-\d{2}\z/', $duLieu['NgayCapNhat'])
        ? DateTimeImmutable::createFromFormat('!Y-m-d', $duLieu['NgayCapNhat']) : false;
    if (($batBuoc['NgayCapNhat'] || $duLieu['NgayCapNhat'] !== '') &&
        (!$ngay || $ngay->format('Y-m-d') !== $duLieu['NgayCapNhat'] || (int)$ngay->format('Y') < 1)) {
        $loi['NgayCapNhat'] = 'Vui lòng chọn ngày cập nhật hợp lệ.';
    }
    if (($batBuoc['SoLuongBan'] || $duLieu['SoLuongBan'] !== '') &&
        !filter_var($duLieu['SoLuongBan'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]])) {
        $loi['SoLuongBan'] = 'Vui lòng nhập số lượng nguyên từ 1 đến 2.147.483.647.';
    }
    if (($batBuoc['GiaBan'] || $duLieu['GiaBan'] !== '') &&
        (!preg_match('/\A\d{1,7}(?:\.\d{1,2})?\z/', $duLieu['GiaBan']) || (float)$duLieu['GiaBan'] < $giaToiThieu)) {
        $loi['GiaBan'] = 'Vui lòng nhập giá từ ' . $giaToiThieu . ' đến 9.999.999,99 ₫, tối đa hai chữ số thập phân.';
    }
    if (($batBuoc['MaCD'] || $duLieu['MaCD'] !== '') && !isset($chuDe[$duLieu['MaCD']])) {
        $loi['MaCD'] = 'Vui lòng chọn chủ đề.';
    }
    if (($batBuoc['MaNXB'] || $duLieu['MaNXB'] !== '') && !isset($nhaXuatBan[$duLieu['MaNXB']])) {
        $loi['MaNXB'] = 'Vui lòng chọn nhà xuất bản.';
    }

    if (!$loi) {
        $thuMuc = __DIR__ . '/../Images';
        $anhBia = null;
        try {
            $tep = $_FILES['AnhBia'] ?? [];
            if (!$maSach || ($tep['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $anhBia = luuAnhAdmin($tep, $thuMuc);
            }
        } catch (RuntimeException $e) {
            $loi['AnhBia'] = $e->getMessage();
        }
        if (!$loi) {
            $thamSo = [$duLieu['TenSach'], $coMoTa ? $moTa : null, $anhBia, $duLieu['NgayCapNhat'] ?: null,
                $duLieu['SoLuongBan'] ?: null, $duLieu['GiaBan'] === '' ? null : $duLieu['GiaBan'],
                $duLieu['MaCD'] ?: null, $duLieu['MaNXB'] ?: null];
            if ($maSach) {
                // shortcut: giữ ảnh cũ có thể được dùng chung, dọn theo tham chiếu khi cần thu hồi dung lượng.
                $result = @pg_query_params($conn, 'UPDATE Sach SET TenSach = $1, MoTa = $2, AnhBia = COALESCE($3, AnhBia),
                    NgayCapNhat = $4, SoLuongBan = $5, GiaBan = $6, MaCD = $7, MaNXB = $8, MoTaHtml = true WHERE MaSach = $9',
                    [...$thamSo, $maSach]);
            } else {
                $result = @pg_query_params($conn, 'INSERT INTO Sach (TenSach, MoTa, AnhBia, NgayCapNhat, SoLuongBan, GiaBan, MaCD, MaNXB, MoTaHtml)
                    VALUES ($1, $2, $3, $4, $5, $6, $7, $8, true)', $thamSo);
            }
            if ($result !== false && pg_affected_rows($result) === 1) {
                quayLaiAdmin('NguyenHueThuyLinh_QuanLySach.php', ($maSach ? 'Đã cập nhật sách ' : 'Đã thêm sách ') . $duLieu['TenSach'] . '.');
            }
            if ($result === false) {
                error_log(pg_last_error($conn));
            }
            if ($anhBia !== null) {
                unlink($thuMuc . '/' . $anhBia);
            }
            $loi['Luu'] = 'Không thể lưu sách. Hãy kiểm tra dữ liệu và thử lại.';
        }
    }
    http_response_code(422);
}

$tieuDe = $maSach ? 'Sửa sách' : 'Thêm mới sách';
$ckeditor = is_file(__DIR__ . '/../ckeditor/ckeditor.js') ? '../ckeditor/ckeditor.js' : 'https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js';
$ckfinder = is_file(__DIR__ . '/../ckfinder/ckfinder.html') && is_file(__DIR__ . '/../ckfinder/core/connector/php/connector.php');
$editorOptions = [
    'language' => 'vi',
    'height' => 210,
    'toolbar' => [['Bold', 'Italic', 'Underline', 'Strike', 'RemoveFormat'], ['NumberedList', 'BulletedList', 'Blockquote'], ['Format', 'Image'], ['Undo', 'Redo']],
    'format_tags' => 'p;h2;h3;h4',
    'filebrowserImageBrowseUrl' => $ckfinder ? '../ckfinder/ckfinder.html?Type=Images' : 'NguyenHueThuyLinh_ThuVienAnh.php',
];
$editorOptions['filebrowserImageUploadUrl'] = 'NguyenHueThuyLinh_TaiAnhMoTa.php';
if ($licenseKey = getenv('CKEDITOR_LICENSE_KEY')) {
    $editorOptions['licenseKey'] = $licenseKey;
}

ob_start();
?>
<form class="admin-panel admin-form" method="post" enctype="multipart/form-data">
    <input type="hidden" name="token" value="<?= adminH(tokenAdmin()) ?>">
    <?php if ($loi): ?>
        <div class="alert alert-danger" role="alert">
            <ul>
                <?php foreach ($loi as $thongBao): ?><li><?= adminH($thongBao) ?></li><?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <div class="form-group">
        <label for="TenSach">Tên sách</label>
        <input type="text" name="TenSach" id="TenSach" class="form-control" maxlength="100" required value="<?= adminH($duLieu['TenSach']) ?>">
    </div>
    <div class="form-group">
        <label for="mota">Mô tả</label>
        <textarea name="MoTa" id="mota" class="form-control" rows="8"><?= adminH($duLieu['MoTa']) ?></textarea>
    </div>
    <div class="form-group">
        <label for="AnhBia">Ảnh bìa</label>
        <?php if (!empty($banGhi['anhbia'])): ?>
            <p><img class="admin-cover" src="../Images/<?= rawurlencode($banGhi['anhbia']) ?>" alt="Ảnh bìa hiện tại"></p>
        <?php endif; ?>
        <input type="file" name="AnhBia" id="AnhBia" accept="image/jpeg,image/png,image/gif,image/webp" aria-describedby="anhBiaGhiChu" <?= $maSach ? '' : 'required' ?>>
        <span id="anhBiaGhiChu" class="help-block"><?= $maSach ? 'Bỏ trống để giữ ảnh bìa hiện tại. ' : '' ?>JPG, PNG, GIF hoặc WebP, tối đa 5 MB.</span>
    </div>
    <div class="row">
        <div class="form-group col-sm-4">
            <label for="NgayCapNhat">Ngày cập nhật</label>
            <input type="date" name="NgayCapNhat" id="NgayCapNhat" class="form-control" <?= $batBuoc['NgayCapNhat'] ? 'required' : '' ?> value="<?= adminH($duLieu['NgayCapNhat']) ?>">
        </div>
        <div class="form-group col-sm-4">
            <label for="SoLuongBan">Số lượng</label>
            <input type="number" name="SoLuongBan" id="SoLuongBan" class="form-control" min="1" max="2147483647" <?= $batBuoc['SoLuongBan'] ? 'required' : '' ?> value="<?= adminH($duLieu['SoLuongBan']) ?>">
        </div>
        <div class="form-group col-sm-4">
            <label for="GiaBan">Giá bán (₫)</label>
            <input type="number" name="GiaBan" id="GiaBan" class="form-control" min="<?= $giaToiThieu ?>" max="9999999.99" step="0.01" <?= $batBuoc['GiaBan'] ? 'required' : '' ?> value="<?= adminH($duLieu['GiaBan']) ?>">
        </div>
    </div>
    <div class="row">
        <?php foreach (['MaCD' => ['Chủ đề', $chuDe], 'MaNXB' => ['Nhà xuất bản', $nhaXuatBan]] as $truong => [$nhan, $ds]): ?>
            <div class="form-group col-sm-6">
                <label for="<?= $truong ?>"><?= $nhan ?></label>
                <select name="<?= $truong ?>" id="<?= $truong ?>" class="form-control" <?= $batBuoc[$truong] ? 'required' : '' ?>>
                    <option value="">Chọn <?= mb_strtolower($nhan) ?></option>
                    <?php foreach ($ds as $ma => $ten): ?>
                        <option value="<?= (int)$ma ?>" <?= (string)$ma === $duLieu[$truong] ? 'selected' : '' ?>><?= adminH($ten) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="admin-actions">
        <button type="submit" class="btn btn-primary">Lưu</button>
        <a class="btn btn-default" href="NguyenHueThuyLinh_QuanLySach.php">Trở về</a>
    </div>
</form>
<script src="<?= adminH($ckeditor) ?>"></script>
<script>
    if (window.CKEDITOR) {
        CKEDITOR.replace('mota', <?= json_encode($editorOptions, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE) ?>);
    }
</script>
<?php
$noiDung = ob_get_clean();
require __DIR__ . '/NguyenHueThuyLinh_LayoutNguyenHueThuyLinhAdmin.php';
