<?php
require_once __DIR__ . '/NguyenHueThuyLinh_PhienAdmin.php';
yeuCauAdmin();
$urlTroVe = 'NguyenHueThuyLinh_QuanLyBinhLuan.php';
$loai = filter_input(INPUT_GET, 'loai') ?? 'binhluan';
if (!in_array($loai, ['binhluan', 'traloi'], true)) {
    quayLaiAdmin($urlTroVe, 'Loại bình luận không hợp lệ.', false);
}
$laTraLoi = $loai === 'traloi';
$bang = $laTraLoi ? 'TraLoiBL' : 'BinhLuan';
$cotMa = $laTraLoi ? 'MaTL' : 'MaBL';
$urlTroVe .= '?loai=' . $loai;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    kiemTraTokenAdmin();
    if (isset($_POST['traLoiId'])) {
        $maBL = maAdmin(INPUT_POST, 'traLoiId');
        $noiDung = trim((string)($_POST['NoiDung'] ?? ''));
        if (!$maBL || $noiDung === '' || mb_strlen($noiDung) > 1000) {
            quayLaiAdmin($urlTroVe, 'Nội dung trả lời phải có từ 1 đến 1000 ký tự.', false);
        }
        $ketQua = truyVanAdmin('INSERT INTO TraLoiBL (MaBL, MaAd, NoiDung) SELECT MaBL, $2, $3 FROM BinhLuan WHERE MaBL = $1', [$maBL, $_SESSION['admin']['maad'], $noiDung]);
        quayLaiAdmin($urlTroVe . '&traloi=' . $maBL, pg_affected_rows($ketQua) ? 'Đã gửi trả lời.' : 'Không tìm thấy bình luận.', pg_affected_rows($ketQua) > 0);
    }
    if (isset($_POST['anId'])) {
        $ma = maAdmin(INPUT_POST, 'anId');
        if (!$ma) quayLaiAdmin($urlTroVe, 'Mã trả lời không hợp lệ.', false);
        $ketQua = truyVanAdmin("UPDATE $bang SET An = NOT An WHERE $cotMa = $1", [$ma]);
        quayLaiAdmin($urlTroVe, pg_affected_rows($ketQua) ? 'Đã đổi trạng thái hiển thị.' : 'Không tìm thấy nội dung.', pg_affected_rows($ketQua) > 0);
    }
    if (isset($_POST['xoaId'])) {
        $ma = maAdmin(INPUT_POST, 'xoaId');
        if (!$ma) quayLaiAdmin($urlTroVe, 'Mã bình luận không hợp lệ.', false);
        xoaBanGhiAdmin("DELETE FROM $bang WHERE $cotMa = $1", $ma, $urlTroVe, 'bình luận và các câu trả lời liên quan', 'Không thể xóa bình luận đang được sử dụng.');
    }
    quayLaiAdmin($urlTroVe, 'Yêu cầu không hợp lệ.', false);
}
$maXoa = maAdmin(INPUT_GET, 'xoa');
if (isset($_GET['xoa']) && !$maXoa) {
    quayLaiAdmin($urlTroVe, 'Mã bình luận không hợp lệ.', false);
}
if ($maXoa) {
    $banGhi = pg_fetch_assoc(truyVanAdmin("SELECT NoiDung FROM $bang WHERE $cotMa = $1", [$maXoa]));
    if (!$banGhi) {
        quayLaiAdmin($urlTroVe, 'Không tìm thấy bình luận.', false);
    }
    $nhanXoa = 'bình luận và tất cả câu trả lời bên dưới';
    $tenXoa = $banGhi['noidung'];
}
$maTraLoi = !$laTraLoi ? maAdmin(INPUT_GET, 'traloi') : null;
$sql = $laTraLoi
    ? 'SELECT tl.MaTL AS Ma, tl.MaBL, bl.MaSach, s.TenSach, COALESCE(kh.HoTen, ad.HoTen) AS HoTen, tl.NoiDung, tl.An, NULL AS Sao, tl.NgayTL AS Ngay FROM TraLoiBL tl JOIN BinhLuan bl USING (MaBL) JOIN Sach s ON s.MaSach = bl.MaSach LEFT JOIN KhachHang kh ON kh.MaKH = tl.MaKH LEFT JOIN Admin ad ON ad.MaAd = tl.MaAd ORDER BY tl.NgayTL DESC, tl.MaTL DESC'
    : 'SELECT bl.MaBL AS Ma, bl.MaBL, bl.MaSach, s.TenSach, kh.HoTen, bl.NoiDung, bl.An, bl.Sao, bl.NgayBL AS Ngay FROM BinhLuan bl JOIN Sach s USING (MaSach) JOIN KhachHang kh USING (MaKH) ORDER BY bl.NgayBL DESC, bl.MaBL DESC';
$ds = truyVanAdmin($sql);
$tieuDe = 'Quản lý bình luận';
ob_start();
?>
<nav class="admin-actions" aria-label="Loại bình luận">
    <a class="btn btn-default" href="?loai=binhluan" <?= !$laTraLoi ? 'aria-current="page"' : '' ?>>Bình luận sách</a>
    <a class="btn btn-default" href="?loai=traloi" <?= $laTraLoi ? 'aria-current="page"' : '' ?>>Câu trả lời</a>
</nav>
<?php if ($maXoa): ?>
    <p class="alert alert-warning">Xóa sẽ đồng thời xóa các câu trả lời bên dưới. Thao tác không thể hoàn tác.</p>
    <?php require __DIR__ . '/NguyenHueThuyLinh_XacNhanXoa.php'; ?>
<?php endif; ?>
<div class="admin-panel admin-table"><table class="table table-striped">
    <thead><tr><?php foreach (['Mã', 'Sách', 'Khách hàng', 'Nội dung', 'Sao', 'Ngày gửi', 'Thao tác'] as $nhan): ?><th scope="col"><?= adminH($nhan) ?></th><?php endforeach; ?></tr></thead>
    <tbody>
    <?php while ($row = pg_fetch_assoc($ds)): ?>
        <tr>
            <td><?= adminH($row['ma']) ?><?php if ($laTraLoi): ?><br>Thuộc BL #<?= adminH($row['mabl']) ?><?php endif; ?></td>
            <td><a href="../NguyenHueThuyLinh_Chitietsach.php?id=<?= (int)$row['masach'] ?>"><?= adminH($row['tensach']) ?></a></td>
            <td><?= adminH($row['hoten']) ?></td>
            <td><?= nl2br(adminH($row['noidung'])) ?><?php if ($row['an'] === 't'): ?><br><span class="label label-default">Đang ẩn</span><?php endif; ?>
                <?php if (!$laTraLoi && $maTraLoi === (int)$row['ma']): ?>
                    <form method="post" class="admin-actions">
                        <input type="hidden" name="token" value="<?= adminH(tokenAdmin()) ?>"><input type="hidden" name="traLoiId" value="<?= (int)$row['ma'] ?>">
                        <label for="noidung<?= (int)$row['ma'] ?>">Trả lời với tư cách quản trị</label>
                        <textarea class="form-control" id="noidung<?= (int)$row['ma'] ?>" name="NoiDung" maxlength="1000" required></textarea>
                        <button class="btn btn-primary btn-sm">Gửi trả lời</button>
                    </form>
                <?php endif; ?>
            </td>
            <td><?= adminH($row['sao'] ?? '—') ?></td>
            <td><?= adminH($row['ngay']) ?></td>
            <td>
                <?php if (!$laTraLoi): ?><a class="btn btn-default btn-sm" href="?loai=binhluan&amp;traloi=<?= (int)$row['ma'] ?>">Trả lời</a><?php endif; ?>
                <form method="post" class="admin-actions"><input type="hidden" name="token" value="<?= adminH(tokenAdmin()) ?>"><input type="hidden" name="anId" value="<?= (int)$row['ma'] ?>"><button class="btn btn-default btn-sm"><?= $row['an'] === 't' ? 'Hiện lại' : 'Ẩn' ?></button></form>
                <a class="btn btn-danger btn-sm" href="?loai=<?= $loai ?>&amp;xoa=<?= (int)$row['ma'] ?>">Xóa</a>
            </td>
        </tr>
        <?php if (!$laTraLoi): ?>
            <tr><td colspan="7">
                <details>
                    <summary>Chi tiết bình luận và trả lời</summary>
                    <p><strong><?= adminH($row['hoten']) ?>:</strong> <?= nl2br(adminH($row['noidung'])) ?></p>
                    <?php $cay = truyVanAdmin('WITH RECURSIVE cay AS (
                        SELECT tl.MaTL, tl.MaTLCha, tl.CapDo, tl.NoiDung, tl.NgayTL, tl.An,
                               COALESCE(kh.HoTen, ad.HoTen) AS HoTen, ARRAY[tl.MaTL] AS thuTu
                        FROM TraLoiBL tl LEFT JOIN KhachHang kh ON kh.MaKH = tl.MaKH LEFT JOIN Admin ad ON ad.MaAd = tl.MaAd
                        WHERE tl.MaBL = $1 AND tl.MaTLCha IS NULL
                        UNION ALL
                        SELECT con.MaTL, con.MaTLCha, con.CapDo, con.NoiDung, con.NgayTL, con.An,
                               COALESCE(kh.HoTen, ad.HoTen), cay.thuTu || con.MaTL
                        FROM TraLoiBL con JOIN cay ON con.MaTLCha = cay.MaTL
                        LEFT JOIN KhachHang kh ON kh.MaKH = con.MaKH LEFT JOIN Admin ad ON ad.MaAd = con.MaAd
                    ) SELECT * FROM cay ORDER BY thuTu', [$row['mabl']]); ?>
                    <?php if (pg_num_rows($cay)): ?>
                        <ul>
                            <?php while ($tl = pg_fetch_assoc($cay)): ?>
                                <li><?= str_repeat('↳ ', (int)$tl['capdo']) ?><strong><?= adminH($tl['hoten'] ?? 'Quản trị viên') ?>:</strong>
                                    <?= $tl['an'] === 't' ? '<em>Đã ẩn</em>' : nl2br(adminH($tl['noidung'])) ?>
                                    <small>(<?= adminH($tl['ngaytl']) ?>)</small>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    <?php else: ?><p>Chưa có câu trả lời.</p><?php endif; ?>
                </details>
            </td></tr>
        <?php endif; ?>
    <?php endwhile; ?>
    <?php if (!pg_num_rows($ds)): ?><tr><td colspan="7">Chưa có <?= $laTraLoi ? 'câu trả lời' : 'bình luận' ?>.</td></tr><?php endif; ?>
    </tbody>
</table></div>
<?php
$noiDung = ob_get_clean();
require __DIR__ . '/NguyenHueThuyLinh_LayoutNguyenHueThuyLinhAdmin.php';
