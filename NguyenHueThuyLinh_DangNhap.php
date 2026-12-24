<?php
    session_start();
    $tittle = "Đăng nhập";
    ob_start();
?>

<?php
include 'NguyenHueThuyLinh_includes/NguyenHueThuyLinh_dbConnect.php';
require_once 'NguyenHueThuyLinh_includes/NguyenHueThuyLinh_GioHang.php';
require_once __DIR__ . '/Admin/NguyenHueThuyLinh_PhienAdmin.php';

$thongbao = "";
$tokenDangNhap = $_SESSION['tokenDangNhap'] ??= bin2hex(random_bytes(32));
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Lấy dữ liệu từ form
    $token = filter_input(INPUT_POST, 'tokenDangNhap');
    $username = trim(filter_input(INPUT_POST, 'TenDN') ?? '');
    $matKhauNhap = (string)filter_input(INPUT_POST, 'MatKhau');
    $password = trim($matKhauNhap);
    $remember = isset($_POST['remember']);
    // Kiểm tra dữ liệu không được rỗng
    if (!is_string($token) || !hash_equals($tokenDangNhap, $token)) {
        http_response_code(403);
        $thongbao = 'Phiên biểu mẫu đã hết hạn. Vui lòng thử lại.';
    } elseif ($username === '' || $matKhauNhap === '') {
        $thongbao = "Tên đăng nhập và mật khẩu không được để trống.";
    } else {
        $khach = false;
        if ($password !== '') {
            $result = pg_query_params($conn, 'SELECT * FROM KhachHang WHERE TaiKhoan = $1 AND MatKhau = $2', [$username, $password]);
            $khach = $result ? pg_fetch_assoc($result) : false;
        }
        if (!$khach) {
            $admin = xacThucAdmin($conn, $username, $matKhauNhap);
            if ($admin) {
                unset($_SESSION['tokenDangNhap']);
                dangNhapAdmin($admin);
                header('Location: Admin/NguyenHueThuyLinh.TrangChuAdmin.php', true, 303);
                exit;
            }
            $thongbao = "Tên đăng nhập hoặc mật khẩu không đúng.";
        } else {
            dangNhapKhachHang($khach);
            $tokenDangNhap = $_SESSION['tokenDangNhap'] = bin2hex(random_bytes(32));
            // Nếu người dùng chọn checkbox nhớ đăng nhập, lưu thông tin vào cookies
            if ($remember) {
                $expire = time() + 60 * 60 * 24 * 30;
                setcookie('TenDN', $username, $expire); // Lưu cookie trong 30 ngày
                setcookie('MatKhau', $password, $expire);
            } else {
                // Nếu không chọn, xóa cookies nếu có
                if (isset($_COOKIE['TenDN'])) {
                    $expire = time() - 60 * 60 * 24;
                    setcookie('TenDN', '', $expire);
                    setcookie('MatKhau', '', $expire);
                }
            }
            unset($_COOKIE['TenDN'], $_COOKIE['MatKhau']);
            if (!empty($_SESSION['dangNhapDeDatHang'])) {
                unset($_SESSION['dangNhapDeDatHang']);
                header('Location: NguyenHueThuyLinh_datmua.php', true, 303);
                exit;
            }

            // Ở lại trang đăng nhập và hiện thông báo thành công
            $thongbao = "Đăng nhập thành công!";
            $thanhcong = true;
        }
    }
}
?>

<style>
.login-card { max-width: 400px; margin: 30px auto; background: #fff; border-radius: 10px; overflow: hidden;
              box-shadow: 0 6px 24px rgba(0,0,0,.12); }
.login-card .login-top { background: linear-gradient(135deg, #337ab7, #5bc0de); color: #fff; text-align: center; padding: 20px; }
.login-card .login-top h2 { margin: 0; font-weight: 600; letter-spacing: 1px; }
.login-card .login-body { padding: 20px 25px 25px; }
.login-card table { width: 100%; }
.login-card td { padding: 7px 4px; }
.login-card input[type=text], .login-card input[type=password] { width: 100%; height: 36px; padding: 6px 10px; border: 1px solid #ccc; border-radius: 4px; }
.login-card input[type=submit] { width: 100%; height: 40px; border: 0; border-radius: 20px; color: #fff; font-weight: 600;
                                 background: linear-gradient(135deg, #337ab7, #5bc0de); }
</style>

<div class="login-card">
    <div class="login-top"><h2>ĐĂNG NHẬP</h2></div>
    <div class="login-body">
        <?php if ($thongbao != "") echo "<div class='alert " . (!empty($thanhcong) ? "alert-success" : "alert-danger") . " text-center'>$thongbao</div>"; ?>

        <form action="NguyenHueThuyLinh_DangNhap.php" method="POST">
        <input type="hidden" name="tokenDangNhap" value="<?= adminH($tokenDangNhap) ?>">
        <table>
            <tr>
                <td>Tên đăng nhập:</td>
                <td>
                    <input type="text" name="TenDN" value="<?= adminH($_COOKIE['TenDN'] ?? '') ?>" autocomplete="username" required />
                </td>
            </tr>
            <tr>
                <td>Mật khẩu:</td>
                <td>
                    <input type="password" name="MatKhau" value="<?= adminH($_COOKIE['MatKhau'] ?? '') ?>" autocomplete="current-password" required />
                </td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <input type="checkbox" name="remember" <?php if (isset($_COOKIE['TenDN'])) echo "checked"; ?> />
                    <span style="font-style:italic;">Nhớ thông tin đăng nhập</span>
                </td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <input type="submit" value="Đăng nhập" />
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
