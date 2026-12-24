<?php
    session_start();
    $tittle = "Đăng ký";
    ob_start();

include 'NguyenHueThuyLinh_includes/NguyenHueThuyLinh_dbConnect.php';

$note = "";
$thanhcong = false;
// Giữ lại thông tin đã nhập khi báo lỗi
$f = [];
foreach (['HoTen', 'TenDN', 'Email', 'DienThoai', 'NgaySinh', 'DiaChi'] as $k) {
    $f[$k] = trim($_POST[$k] ?? '');
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matKhau = $_POST['MatKhau'] ?? '';
    $matKhauNL = $_POST['MatKhauNL'] ?? '';

    // Độ dài tối đa theo cấu trúc bảng KhachHang
    if ($f['HoTen'] == "" || $f['TenDN'] == "" || $matKhau == "") {
        $note = "Họ tên, tên đăng nhập và mật khẩu không được để trống.";
    } elseif (mb_strlen($f['HoTen']) > 50) {
        $note = "Họ tên tối đa 50 ký tự.";
    } elseif (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $f['TenDN'])) {
        $note = "Tên đăng nhập 3–30 ký tự, chỉ gồm chữ không dấu, số và dấu _.";
    } elseif (strlen($matKhau) < 6 || strlen($matKhau) > 30) {
        $note = "Mật khẩu phải từ 6 đến 30 ký tự.";
    } elseif ($matKhau !== $matKhauNL) {
        $note = "Mật khẩu nhập lại không khớp.";
    } elseif ($f['Email'] != "" && (!filter_var($f['Email'], FILTER_VALIDATE_EMAIL) || strlen($f['Email']) > 50)) {
        $note = "Email không hợp lệ.";
    } elseif ($f['DienThoai'] != "" && !preg_match('/^0[0-9]{9}$/', $f['DienThoai'])) {
        $note = "Điện thoại phải gồm 10 chữ số, bắt đầu bằng 0.";
    } elseif ($f['NgaySinh'] != "" && (!($d = DateTime::createFromFormat('Y-m-d', $f['NgaySinh'])) || $d->format('Y-m-d') !== $f['NgaySinh'] || $d > new DateTime())) {
        $note = "Ngày sinh không hợp lệ.";
    } elseif (mb_strlen($f['DiaChi']) > 50) {
        $note = "Địa chỉ tối đa 50 ký tự.";
    } elseif (pg_num_rows(pg_query_params($conn, "SELECT 1 FROM KhachHang WHERE TaiKhoan = $1", [$f['TenDN']])) > 0) {
        $note = "Tên đăng nhập đã có người sử dụng.";
    } elseif ($f['Email'] != "" && pg_num_rows(pg_query_params($conn, "SELECT 1 FROM KhachHang WHERE Email = $1", [$f['Email']])) > 0) {
        $note = "Email đã được đăng ký.";
    } else {
        // Ô bỏ trống lưu NULL (cột Email UNIQUE: nhiều chuỗi rỗng sẽ bị trùng)
        $nullIfEmpty = fn($v) => $v === "" ? null : $v;
        // shortcut: mật khẩu lưu dạng thô vì trang đăng nhập so sánh trực tiếp, đổi sang password_hash cả hai trang khi cần bảo mật
        $result = @pg_query_params($conn,
            "INSERT INTO KhachHang (HoTen, TaiKhoan, MatKhau, Email, DienThoai, NgaySinh, DiaChi) VALUES ($1, $2, $3, $4, $5, $6, $7)",
            [$f['HoTen'], $f['TenDN'], $matKhau, $nullIfEmpty($f['Email']), $nullIfEmpty($f['DienThoai']), $nullIfEmpty($f['NgaySinh']), $nullIfEmpty($f['DiaChi'])]);
        if ($result) {
            $note = "Đăng ký thành công! Bạn có thể <a href='NguyenHueThuyLinh_DangNhap.php'>đăng nhập</a> ngay.";
            $thanhcong = true;
            $f = array_map(fn() => '', $f);
        } else {
            $note = "Đăng ký thất bại, vui lòng thử lại.";
        }
    }
}
$v = fn($k) => htmlspecialchars($f[$k]);
?>

<style>
.login-card { max-width: 480px; margin: 30px auto; background: #fff; border-radius: 10px; overflow: hidden;
              box-shadow: 0 6px 24px rgba(0,0,0,.12); }
.login-card .login-top { background: linear-gradient(135deg, #337ab7, #5bc0de); color: #fff; text-align: center; padding: 20px; }
.login-card .login-top h2 { margin: 0; font-weight: 600; letter-spacing: 1px; }
.login-card .login-body { padding: 20px 25px 25px; }
.login-card table { width: 100%; }
.login-card tr { height: 40px; }
.login-card td { padding: 5px 4px; }
.login-card td:first-child { width: 140px; }
.login-card input[type=text], .login-card input[type=password], .login-card input[type=email],
.login-card input[type=tel], .login-card input[type=date] { width: 100%; height: 36px; padding: 6px 10px; border: 1px solid #ccc; border-radius: 4px; }
.login-card input[type=submit], .login-card input[type=reset] { width: 49%; height: 40px; border: 0; border-radius: 20px; color: #fff; font-weight: 600;
                                 background: linear-gradient(135deg, #337ab7, #5bc0de); }
.login-card input[type=reset] { background: #999; }
</style>

<div class="login-card">
    <div class="login-top"><h2>ĐĂNG KÝ THÀNH VIÊN</h2></div>
    <div class="login-body">
        <?php if ($note != "") echo "<div class='alert " . ($thanhcong ? "alert-success" : "alert-danger") . " text-center'>$note</div>"; ?>

        <form action="NguyenHueThuyLinh_DangKy.php" method="POST">
        <table>
            <tr>
                <td><label for="HoTen">Họ tên:</label></td>
                <td><input type="text" id="HoTen" name="HoTen" maxlength="50" value="<?php echo $v('HoTen'); ?>" required /></td>
            </tr>
            <tr>
                <td><label for="TenDN">Tên đăng nhập:</label></td>
                <td><input type="text" id="TenDN" name="TenDN" maxlength="30" value="<?php echo $v('TenDN'); ?>" required /></td>
            </tr>
            <tr>
                <td><label for="MatKhau">Mật khẩu:</label></td>
                <td><input type="password" id="MatKhau" name="MatKhau" minlength="6" maxlength="30" required /></td>
            </tr>
            <tr>
                <td><label for="MatKhauNL">Mật khẩu nhập lại:</label></td>
                <td><input type="password" id="MatKhauNL" name="MatKhauNL" maxlength="30" required /></td>
            </tr>
            <tr>
                <td><label for="Email">Email:</label></td>
                <td><input type="email" id="Email" name="Email" maxlength="50" value="<?php echo $v('Email'); ?>" /></td>
            </tr>
            <tr>
                <td><label for="DienThoai">Điện thoại:</label></td>
                <td><input type="tel" id="DienThoai" name="DienThoai" maxlength="10" value="<?php echo $v('DienThoai'); ?>" /></td>
            </tr>
            <tr>
                <td><label for="NgaySinh">Ngày sinh:</label></td>
                <td><input type="date" id="NgaySinh" name="NgaySinh" value="<?php echo $v('NgaySinh'); ?>" /></td>
            </tr>
            <tr>
                <td><label for="DiaChi">Địa chỉ:</label></td>
                <td><input type="text" id="DiaChi" name="DiaChi" maxlength="50" value="<?php echo $v('DiaChi'); ?>" /></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <input type="submit" value="Đăng ký" />
                    <input type="reset" value="Xóa Thông Tin" />
                </td>
            </tr>
        </table>
        </form>
    </div>
</div>

<?php
    $content = ob_get_clean();
    include 'NguyenHueThuyLinh_includes/NguyenHueThuyLinh_Layout.php';
?>
