<?php
require __DIR__ . '/NguyenHueThuyLinh_includes/NguyenHueThuyLinh_DatMua.php';

$maDon = filter_input(INPUT_GET, 'don', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
$don = $maDon ? timDonThanhToan($conn, $maDon, $maKhach) : [];
if (!$don) {
    http_response_code(404);
    exit('Không tìm thấy đơn hàng.');
}

$phuongThuc = $don['phuongthucthanhtoan'];
$cauHinh = cauHinhCongThanhToan($phuongThuc);
$viDienTu = in_array($phuongThuc, ['momo', 'zalopay'], true);
$nganHang = $phuongThuc === 'bank' ? cauHinhNganHang() : [];
$qrMinhHoa = $phuongThuc === 'bank' && !$nganHang && getenv('PAYMENT_MODE') !== 'production';
$choThanhToan = (int) $don['dathanhtoan'] !== 1 && !$don['magiaodichthanhtoan'];
$congKhaDung = $cauHinh && $cauHinh['moiTruong'] === $don['moitruongthanhtoan'];
$token = tokenThanhToan($maDon);
$thongBao = '';

if ($choThanhToan && $congKhaDung && $don['mayeucauthanhtoan'] && filter_input(INPUT_GET, 'kiemtra') === '1') {
    $giaoDich = traCuuGiaoDich($don, $cauHinh);
    if ($giaoDich && ghiNhanThanhToan($conn, $phuongThuc, $cauHinh['moiTruong'], $don['mayeucauthanhtoan'], ...$giaoDich)) {
        header("Location: NguyenHueThuyLinh_thanhtoan.php?don=$maDon", true, 303);
        exit;
    }
    $thongBao = 'Chưa nhận được xác nhận giao dịch từ ví.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tokenGui = filter_input(INPUT_POST, 'token');
    if (!is_string($tokenGui) || !hash_equals($token, $tokenGui)) {
        http_response_code(403);
        exit('Phiên thanh toán đã hết hiệu lực.');
    }

    if ($phuongThuc === 'bank') {
        if ($choThanhToan && $qrMinhHoa) {
            $_SESSION['baoChuyenTienMinhHoa'][$maDon] = true;
        } elseif ($choThanhToan && $nganHang) {
            $ketQua = @pg_query_params($conn, <<<'SQL'
                UPDATE dondathang SET baochuyenkhoanluc = CURRENT_TIMESTAMP
                WHERE madonhang = $1 AND makh = $2 AND phuongthucthanhtoan = 'bank'
                  AND dathanhtoan = 0 AND baochuyenkhoanluc IS NULL
                SQL, [$maDon, $maKhach]);
            if (!$ketQua) {
                error_log('Không lưu được báo chuyển tiền: ' . pg_last_error($conn));
                http_response_code(503);
                exit('Hiện chưa lưu được báo chuyển tiền. Vui lòng thử lại.');
            }
        }
        header("Location: NguyenHueThuyLinh_thanhtoan.php?don=$maDon", true, 303);
        exit;
    }

    if ($choThanhToan && $congKhaDung && loiPhuongThucThanhToan($phuongThuc, (int) $don['sotien']) === '') {
        $bayGio = new DateTimeImmutable('now', new DateTimeZone('Asia/Ho_Chi_Minh'));
        $maYeuCau = $bayGio->format('ymd') . '_' . bin2hex(random_bytes(12));
        $ketQua = pg_query_params($conn, <<<'SQL'
            UPDATE dondathang
            SET mayeucauthanhtoan = COALESCE(mayeucauthanhtoan, $3),
                thoigianthanhtoan = COALESCE(thoigianthanhtoan, $4)
            WHERE madonhang = $1 AND makh = $2 AND dathanhtoan = 0 AND magiaodichthanhtoan IS NULL
            RETURNING mayeucauthanhtoan, thoigianthanhtoan, lienketthanhtoan
            SQL, [$maDon, $maKhach, $maYeuCau, $bayGio->format('Uv')]);
        $yeuCau = $ketQua ? pg_fetch_assoc($ketQua) : false;
        if ($yeuCau) {
            $don = array_replace($don, $yeuCau);
            $lienKet = $don['lienketthanhtoan'];
            if (!$lienKet) {
                $api = $cauHinh['api'] . ($phuongThuc === 'momo' ? '/v2/gateway/api/create' : '/v2/create');
                $phanHoi = guiYeuCauThanhToan($api, taoYeuCauThanhToan($don, $cauHinh));
                if ($phuongThuc === 'momo') {
                    $lienKet = ($phanHoi['resultCode'] ?? null) === 0
                        && ($phanHoi['orderId'] ?? null) === $don['mayeucauthanhtoan']
                        ? ($phanHoi['payUrl'] ?? null) : null;
                } else {
                    $lienKet = ($phanHoi['return_code'] ?? null) === 1 ? ($phanHoi['order_url'] ?? null) : null;
                }
                if (lienKetViHopLe($phuongThuc, $lienKet)) {
                    $duLieuQr = duLieuQrThanhToan($phuongThuc, $phanHoi['qrCodeUrl'] ?? null, $lienKet);
                    $daLuu = pg_query_params($conn, <<<'SQL'
                        UPDATE dondathang SET lienketthanhtoan = $3, dulieuqrthanhtoan = $4
                        WHERE madonhang = $1 AND mayeucauthanhtoan = $2
                          AND dathanhtoan = 0 AND magiaodichthanhtoan IS NULL
                        SQL, [$maDon, $don['mayeucauthanhtoan'], $lienKet, $duLieuQr]);
                    if (!$daLuu || pg_affected_rows($daLuu) !== 1) {
                        $lienKet = null;
                    }
                }
            }
            if (lienKetViHopLe($phuongThuc, $lienKet)) {
                if (filter_input(INPUT_POST, 'moCong') === '1') {
                    header('Referrer-Policy: no-referrer');
                    header('Location: ' . $lienKet, true, 303);
                } else {
                    header("Location: NguyenHueThuyLinh_thanhtoan.php?don=$maDon", true, 303);
                }
                exit;
            }
        }
    }

    $thongBao = 'Hiện chưa tạo được giao dịch. Bạn có thể kiểm tra trạng thái thanh toán.';
}

$lienKet = $don['lienketthanhtoan'];
$coLienKet = lienKetViHopLe($phuongThuc, $lienKet);
$duLieuQr = $coLienKet ? duLieuQrThanhToan($phuongThuc, $don['dulieuqrthanhtoan'], $lienKet) : null;
$soTien = (int) $don['sotien'];
$soTienHienThi = number_format($soTien, 0, ',', '.');
$noiDungChuyenKhoan = "SACHONLINE $maDon";
if ($choThanhToan && $phuongThuc === 'bank') {
    $daBaoChuyenTienThat = !empty($don['baochuyenkhoanluc']);
    $daBaoChuyenTien = $daBaoChuyenTienThat || ($qrMinhHoa && !empty($_SESSION['baoChuyenTienMinhHoa'][$maDon]));
    $qrChuyenKhoan = $qrMinhHoa ? "SACHONLINE DEMO DON $maDon - KHONG CHUYEN TIEN"
        : duLieuVietQr($nganHang, $soTien, $noiDungChuyenKhoan);
    $coChiTiet = ($_SESSION['donHangVuaDat']['maDonHang'] ?? null) === $maDon;
    require __DIR__ . '/NguyenHueThuyLinh_includes/NguyenHueThuyLinh_VietQr.php';
    exit;
}

$tittle = 'Thanh toán';
ob_start();
?>
<h2>Thanh toán đơn hàng #<?= $maDon ?></h2>
<p><strong>Phương thức</strong> <?= PHUONG_THUC_THANH_TOAN[$phuongThuc] ?></p>
<p><strong>Số tiền</strong> <?= $soTienHienThi ?> VNĐ</p>
<?php if (!$choThanhToan): ?>
    <p class="alert alert-success" role="status">
        <?= (int) $don['dathanhtoan'] === 1 ? 'Đã thanh toán.' : 'Thanh toán thử thành công.' ?>
    </p>
<?php elseif ($phuongThuc === 'cod'): ?>
    <p>Bạn sẽ thanh toán bằng tiền mặt khi nhận hàng.</p>
<?php elseif ($viDienTu && $congKhaDung): ?>
    <?php if ($don['moitruongthanhtoan'] === 'sandbox'): ?>
        <p class="text-muted">Giao dịch thử nghiệm.</p>
    <?php endif; ?>
    <?php if ($thongBao): ?><p class="alert alert-info" role="status"><?= $thongBao ?></p><?php endif; ?>
    <?php if ($coLienKet): ?>
        <?php if ($duLieuQr !== null): ?>
            <div class="panel panel-default text-center" id="khoi-qr-thanh-toan" hidden>
                <div class="panel-body">
                    <img class="img-responsive center-block" alt="Mã QR thanh toán <?= PHUONG_THUC_THANH_TOAN[$phuongThuc] ?>"
                         data-ma-qr-thanh-toan="<?= htmlspecialchars($duLieuQr) ?>">
                    <p>Quét mã QR để mở giao dịch trên điện thoại.</p>
                    <script type="module" src="js/thanhtoan-qr.mjs"></script>
                </div>
            </div>
        <?php endif; ?>
        <a class="btn btn-primary" rel="noreferrer" href="<?= htmlspecialchars($lienKet) ?>">Mở trang thanh toán <?= PHUONG_THUC_THANH_TOAN[$phuongThuc] ?></a>
    <?php else: ?>
        <form method="post" action="NguyenHueThuyLinh_thanhtoan.php?don=<?= $maDon ?>" style="display:inline">
            <input type="hidden" name="token" value="<?= $token ?>">
            <button type="submit" name="moCong" value="1" class="btn btn-primary">
                Thanh toán <?= PHUONG_THUC_THANH_TOAN[$phuongThuc] ?>
            </button>
            <button type="submit" name="moCong" value="0" class="btn btn-default">
                Tạo mã QR <?= PHUONG_THUC_THANH_TOAN[$phuongThuc] ?>
            </button>
        </form>
    <?php endif; ?>
    <?php if ($don['mayeucauthanhtoan']): ?>
        <a class="btn btn-default" href="NguyenHueThuyLinh_thanhtoan.php?don=<?= $maDon ?>&amp;kiemtra=1">Kiểm tra giao dịch</a>
    <?php endif; ?>
<?php else: ?>
    <p class="alert alert-warning" role="status">Cửa hàng chưa cấu hình phương thức này cho đơn hàng.</p>
<?php endif; ?>
<p>
    <?php if ($phuongThuc === 'bank' && ($_SESSION['donHangVuaDat']['maDonHang'] ?? null) === $maDon): ?>
        <a href="NguyenHueThuyLinh_xacnhandathang.php">Xem chi tiết đơn hàng</a>
    <?php else: ?>
        <a href="NguyenHueThuyLinh_index.php">Về trang chủ</a>
    <?php endif; ?>
</p>
<?php
$content = ob_get_clean();
require __DIR__ . '/NguyenHueThuyLinh_includes/NguyenHueThuyLinh_Layout.php';
