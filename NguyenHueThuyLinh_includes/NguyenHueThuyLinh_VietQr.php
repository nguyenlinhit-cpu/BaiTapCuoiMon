<?php
if (!isset($maDon)) {
    http_response_code(404);
    exit;
}
$thanhCongMinhHoa = $daBaoChuyenTien && !$daBaoChuyenTienThat;
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thanh toán đơn hàng #<?= $maDon ?></title>
    <link rel="stylesheet" href="css/vietqr.css">
</head>
<body>
    <main class="the-vietqr">
        <?php if ($thanhCongMinhHoa): ?>
            <h1>Thanh toán thành công</h1>
            <p class="huong-dan-vietqr">Giao dịch minh họa</p>
        <?php else: ?>
            <h1><?= $qrChuyenKhoan !== null ? 'Thanh toán VietQR' : 'Chuyển khoản ngân hàng' ?></h1>
        <?php endif; ?>
        <?php if (!$daBaoChuyenTien && $qrChuyenKhoan !== null): ?>
            <p class="huong-dan-vietqr"><?= $qrMinhHoa ? 'Quét mã bên dưới để xem minh họa' : 'Quét mã bên dưới để thanh toán' ?></p>
            <div class="khung-vietqr" id="khoi-qr-thanh-toan" hidden>
                <div class="nhan-vietqr" aria-label="VietQR"><strong>V</strong>IET<span>QR</span></div>
                <div class="ma-vietqr">
                    <img alt="<?= $qrMinhHoa ? 'Mã QR minh họa' : "VietQR chuyển khoản cho đơn hàng $maDon" ?>"
                         data-ma-qr-thanh-toan="<?= htmlspecialchars($qrChuyenKhoan) ?>"<?= $qrMinhHoa ? ' data-sua-loi="H"' : '' ?>>
                    <?php if ($qrMinhHoa): ?><span class="dau-vietqr" aria-hidden="true">V</span><?php endif; ?>
                </div>
                <div class="ngan-hang-vietqr">
                    <strong>napas<span>247</span></strong>
                    <span><?= $qrMinhHoa ? 'Bản minh họa' : htmlspecialchars($nganHang['nganHang']) ?></span>
                </div>
            </div>
            <script type="module" src="js/thanhtoan-qr.mjs"></script>
        <?php endif; ?>
        <dl class="thong-tin-vietqr">
            <div><dt>Đơn hàng</dt><dd><strong>#<?= $maDon ?></strong></dd></div>
            <div><dt>Số tiền</dt><dd class="so-tien-vietqr"><?= $soTienHienThi ?> đ</dd></div>
            <div><dt>Nội dung</dt><dd><strong class="noi-dung-vietqr"><?= $noiDungChuyenKhoan ?></strong></dd></div>
        </dl>
        <?php if (!$daBaoChuyenTien && $nganHang): ?>
            <details class="tai-khoan-vietqr"<?= $qrChuyenKhoan === null ? ' open' : '' ?>>
                <summary>Thông tin chuyển khoản thủ công</summary>
                <dl>
                    <div><dt>Ngân hàng</dt><dd><?= htmlspecialchars($nganHang['nganHang']) ?></dd></div>
                    <div><dt>Số tài khoản</dt><dd><?= htmlspecialchars($nganHang['soTaiKhoan']) ?></dd></div>
                    <div><dt>Chủ tài khoản</dt><dd><?= htmlspecialchars($nganHang['chuTaiKhoan']) ?></dd></div>
                </dl>
            </details>
        <?php endif; ?>
        <?php if ($daBaoChuyenTienThat): ?>
            <p class="trang-thai-vietqr da-bao-chuyen-tien" role="status">
                Đã ghi nhận báo chuyển tiền. Đơn hàng đang chờ cửa hàng đối soát.
            </p>
        <?php elseif (!$daBaoChuyenTien && ($nganHang || $qrMinhHoa)): ?>
            <form method="post" action="NguyenHueThuyLinh_thanhtoan.php?don=<?= $maDon ?>">
                <input type="hidden" name="token" value="<?= $token ?>">
                <button type="submit" class="bao-chuyen-tien">Tôi đã chuyển tiền</button>
            </form>
        <?php elseif (!$daBaoChuyenTien): ?>
            <p class="trang-thai-vietqr" role="status">Cửa hàng chưa có tài khoản nhận tiền.</p>
        <?php endif; ?>
        <?php if ($coChiTiet): ?>
            <a href="NguyenHueThuyLinh_xacnhandathang.php">Xem chi tiết đơn hàng</a>
        <?php else: ?>
            <a href="NguyenHueThuyLinh_index.php">Về trang chủ</a>
        <?php endif; ?>
    </main>
</body>
</html>
