<?php
require 'NguyenHueThuyLinh_includes/NguyenHueThuyLinh_DatMua.php';
require_once __DIR__ . '/NguyenHueThuyLinh_includes/NguyenHueThuyLinh_Gmail.php';

function quayLaiDatMua(int $maKhach, array $duLieu, string $thongBao): never
{
    $_SESSION['loiDatHang'] = ['makh' => $maKhach, 'duLieu' => $duLieu, 'thongBao' => $thongBao];
    header('Location: NguyenHueThuyLinh_datmua.php', true, 303);
    exit;
}

function chiTietDonHang(PgSql\Connection $conn, int $maDonHang, int $maKhach): array
{
    $ketQua = pg_query_params($conn, <<<'SQL'
        SELECT don.emailnguoinhan, to_char(don.ngaygiao, 'DD/MM/YYYY') AS ngaygiao,
               don.phuongthucthanhtoan, don.dathanhtoan, don.moitruongthanhtoan, don.magiaodichthanhtoan, don.baochuyenkhoanluc,
               sach.masach, sach.tensach, sach.anhbia, chitiet.soluong, chitiet.dongia AS giaban
        FROM dondathang AS don
        JOIN chitietdathang AS chitiet USING (madonhang)
        JOIN sach USING (masach)
        WHERE don.madonhang = $1 AND don.makh = $2
        ORDER BY sach.masach
        SQL, [$maDonHang, $maKhach]);
    return $ketQua ? pg_fetch_all($ketQua) : [];
}

$donHang = $_SESSION['donHangVuaDat'] ?? null;
$tokenGuiLai = null;
if (($donHang['makh'] ?? null) === $maKhach && ($donHang['daGuiMail'] ?? null) === false) {
    $tokenGuiLai = hash_hmac('sha256', 'email-don-hang-' . $donHang['maDonHang'], tokenGioHang());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guiLaiEmail'])) {
    $token = filter_input(INPUT_POST, 'guiLaiEmail');
    if ($tokenGuiLai !== null && is_string($token) && hash_equals($tokenGuiLai, $token)) {
        $chiTiet = chiTietDonHang($conn, $donHang['maDonHang'], $maKhach);
        $_SESSION['donHangVuaDat']['daGuiMail'] = guiEmailXacNhanDonHang($donHang['maDonHang'], $chiTiet);
    }
    header('Location: NguyenHueThuyLinh_xacnhandathang.php', true, 303);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$cart) {
        veGioHang();
    }

    $token = filter_input(INPUT_POST, 'token');
    if (!is_string($token) || !hash_equals($tokenDatMua, $token)) {
        veGioHang('Giỏ hàng đã thay đổi hoặc phiên đặt hàng đã hết hiệu lực. Vui lòng kiểm tra lại.');
    }

    $duLieu = [];
    foreach (['hoTen' => 100, 'soDienThoai' => 10, 'email' => 254, 'diaChi' => 250, 'ngayGiaoHang' => 10] as $truong => $doDai) {
        $giaTri = trim(filter_input(INPUT_POST, $truong) ?: '');
        $duLieu[$truong] = mb_check_encoding($giaTri, 'UTF-8') && mb_strlen($giaTri, 'UTF-8') <= $doDai
            && !str_contains($giaTri, "\0") ? $giaTri : '';
    }
    $phuongThuc = filter_input(INPUT_POST, 'phuongThuc');
    $duLieu['phuongThuc'] = is_string($phuongThuc) ? $phuongThuc : 'cod';
    if ($duLieu['hoTen'] === '' || $duLieu['diaChi'] === ''
        || !preg_match('/\A0[0-9]{9}\z/', $duLieu['soDienThoai'])
        || !filter_var($duLieu['email'], FILTER_VALIDATE_EMAIL)) {
        quayLaiDatMua($maKhach, $duLieu, 'Vui lòng kiểm tra họ tên, địa chỉ, email và số điện thoại gồm 10 chữ số bắt đầu bằng 0.');
    }

    $ngayGiaoHang = DateTimeImmutable::createFromFormat('!Y-m-d', $duLieu['ngayGiaoHang']);
    if (!$ngayGiaoHang || $ngayGiaoHang->format('Y-m-d') !== $duLieu['ngayGiaoHang']
        || $duLieu['ngayGiaoHang'] < $homNay) {
        quayLaiDatMua($maKhach, $duLieu, 'Vui lòng chọn ngày giao hàng từ hôm nay trở đi.');
    }

    $loi = loiPhuongThucThanhToan($duLieu['phuongThuc'], $soTienDatMua);
    if ($phuongThuc === false || $loi !== '') {
        quayLaiDatMua($maKhach, $duLieu, $loi ?: 'Phương thức thanh toán không hợp lệ.');
    }
    $moiTruong = cauHinhCongThanhToan($duLieu['phuongThuc'])['moiTruong'] ?? null;

    // PostgreSQL lưu đơn và các dòng sách nguyên tử trong cùng một câu lệnh.
    $ketQua = @pg_query_params($conn, <<<'SQL'
        WITH don AS (
            INSERT INTO dondathang (
                dathanhtoan, tinhtranggiaohang, ngaydat, ngaygiao, makh,
                hotennguoinhan, dienthoainguoinhan, emailnguoinhan, diachigiaohang,
                phuongthucthanhtoan, moitruongthanhtoan
            ) VALUES (0, 1, LOCALTIMESTAMP, $1, $2, $3, $4, $5, $6, $8, $9)
            RETURNING madonhang
        )
        INSERT INTO chitietdathang (madonhang, masach, soluong, dongia)
        SELECT don.madonhang, sach.masach, sach.soluong, sach.giaban
        FROM don CROSS JOIN jsonb_to_recordset($7::jsonb) AS sach(masach integer, soluong integer, giaban numeric)
        RETURNING madonhang
        SQL, [$duLieu['ngayGiaoHang'], $maKhach, $duLieu['hoTen'], $duLieu['soDienThoai'],
        $duLieu['email'], $duLieu['diaChi'], json_encode(array_values($cart), JSON_THROW_ON_ERROR),
        $duLieu['phuongThuc'], $moiTruong]);
    if (!$ketQua) {
        quayLaiDatMua($maKhach, $duLieu, 'Không thể lưu đơn hàng. Vui lòng thử lại.');
    }

    $maDonHang = (int) pg_fetch_result($ketQua, 0, 0);
    $_SESSION['donHangVuaDat'] = ['makh' => $maKhach, 'maDonHang' => $maDonHang, 'daGuiMail' => false];
    $gioHang =& gioHangHienTai();
    $gioHang = [];
    unset($_SESSION['tokenGioHang'], $_SESSION['loiDatHang']);

    $chiTiet = chiTietDonHang($conn, $maDonHang, $maKhach);
    $_SESSION['donHangVuaDat']['daGuiMail'] = guiEmailXacNhanDonHang($maDonHang, $chiTiet);

    $trangKeTiep = $duLieu['phuongThuc'] === 'bank' ? "NguyenHueThuyLinh_thanhtoan.php?don=$maDonHang" : 'NguyenHueThuyLinh_xacnhandathang.php';
    header("Location: $trangKeTiep", true, 303);
    exit;
}

if (($donHang['makh'] ?? null) !== $maKhach) {
    veGioHang();
}

$chiTiet = chiTietDonHang($conn, $donHang['maDonHang'], $maKhach);
$tittle = 'Xác nhận đơn hàng';
ob_start();
?>

<h2 class="text-center">XÁC NHẬN ĐƠN HÀNG</h2>
<p class="alert alert-success text-center" role="status">
    Đơn hàng <strong>(Mã đơn hàng: <?= $donHang['maDonHang'] ?>)</strong> đã được ghi nhận.
    Chúng tôi sẽ liên hệ với quý khách để giao hàng đúng hẹn.
</p>
<h2>CHI TIẾT ĐƠN HÀNG</h2>
<?php if ($chiTiet): ?>
    <?php
    $cart = array_column($chiTiet, null, 'masach');
    $chinhSuaGioHang = false;
    include 'NguyenHueThuyLinh_includes/NguyenHueThuyLinh_BangGioHang.php';
    ?>
    <?php $thanhToan = $chiTiet[0]; ?>
    <p><strong>Phương thức thanh toán</strong> <?= PHUONG_THUC_THANH_TOAN[$thanhToan['phuongthucthanhtoan']] ?></p>
    <?php if ((int) $thanhToan['dathanhtoan'] === 1): ?>
        <p class="text-success">Đã thanh toán.</p>
    <?php elseif ($thanhToan['moitruongthanhtoan'] === 'sandbox' && $thanhToan['magiaodichthanhtoan']): ?>
        <p class="text-success">Thanh toán thử thành công.</p>
    <?php elseif ($thanhToan['baochuyenkhoanluc']): ?>
        <p class="text-info">Đã báo chuyển tiền. Đơn hàng đang chờ đối soát.</p>
    <?php elseif (in_array($thanhToan['phuongthucthanhtoan'], ['momo', 'zalopay'], true)): ?>
        <form method="post" action="NguyenHueThuyLinh_thanhtoan.php?don=<?= $donHang['maDonHang'] ?>">
            <input type="hidden" name="token" value="<?= tokenThanhToan($donHang['maDonHang']) ?>">
            <button type="submit" name="moCong" value="1" class="btn btn-primary">
                Thanh toán <?= PHUONG_THUC_THANH_TOAN[$thanhToan['phuongthucthanhtoan']] ?>
            </button>
            <a class="btn btn-default" href="NguyenHueThuyLinh_thanhtoan.php?don=<?= $donHang['maDonHang'] ?>">Xem mã QR</a>
        </form>
    <?php elseif ($thanhToan['phuongthucthanhtoan'] !== 'cod'): ?>
        <p><a class="btn btn-primary" href="NguyenHueThuyLinh_thanhtoan.php?don=<?= $donHang['maDonHang'] ?>">
            <?= $thanhToan['phuongthucthanhtoan'] === 'bank' ? 'Thanh toán ngân hàng' : 'Xem mã QR thanh toán' ?>
        </a></p>
    <?php endif; ?>
<?php else: ?>
    <p>Hiện chưa tải được chi tiết đơn hàng.</p>
<?php endif; ?>
<?php if (isset($donHang['daGuiMail'])): ?>
    <p class="alert alert-<?= $donHang['daGuiMail'] ? 'info' : 'warning' ?>" role="status">
        <?= $donHang['daGuiMail'] ? 'Email xác nhận đã được gửi.' : 'Hiện chưa gửi được email xác nhận.' ?>
    </p>
<?php endif; ?>
<?php if ($tokenGuiLai !== null): ?>
    <form action="NguyenHueThuyLinh_xacnhandathang.php" method="post">
        <button type="submit" name="guiLaiEmail" value="<?= $tokenGuiLai ?>" class="btn btn-default">
            Gửi lại email xác nhận
        </button>
    </form>
<?php endif; ?>
<p class="text-right"><a href="NguyenHueThuyLinh_index.php">Về trang chủ</a></p>

<?php
$content = ob_get_clean();
include 'NguyenHueThuyLinh_includes/NguyenHueThuyLinh_Layout.php';
