<?php
require_once __DIR__ . '/NguyenHueThuyLinh_PhienAdmin.php';
batDauPhienAdmin();

if (isset($_SESSION['admin']['maad'])) {
    header('Location: NguyenHueThuyLinh.TrangChuAdmin.php', true, 303);
    exit;
}

$loi = '';
$tenDN = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    kiemTraTokenAdmin();
    $tenDN = trim(filter_input(INPUT_POST, 'TenDN') ?? '');
    $matKhau = filter_input(INPUT_POST, 'MatKhau') ?? '';
    if ($tenDN === '' || $matKhau === '') {
        $loi = 'Vui lòng nhập tên đăng nhập và mật khẩu.';
    } else {
        require_once __DIR__ . '/../NguyenHueThuyLinh_includes/NguyenHueThuyLinh_dbConnect.php';
        $admin = xacThucAdmin($conn, $tenDN, $matKhau);
        if ($admin) {
            dangNhapAdmin($admin);
            header('Location: NguyenHueThuyLinh.TrangChuAdmin.php', true, 303);
            exit;
        }
        $loi = 'Tên đăng nhập hoặc mật khẩu không đúng.';
    }
}

$tieuDe = 'Đăng nhập quản trị';
$trangDangNhap = true;
ob_start();
?>
<form class="admin-panel admin-login-form" method="post">
    <?php if ($loi !== ''): ?>
        <p class="alert alert-danger" role="alert"><?= adminH($loi) ?></p>
    <?php endif; ?>
    <input type="hidden" name="token" value="<?= adminH(tokenAdmin()) ?>">
    <div class="form-group">
        <label for="TenDN">Tên đăng nhập</label>
        <input type="text" id="TenDN" name="TenDN" class="form-control" maxlength="15"
               autocomplete="username" required value="<?= adminH($tenDN) ?>">
    </div>
    <div class="form-group">
        <label for="MatKhau">Mật khẩu</label>
        <input type="password" id="MatKhau" name="MatKhau" class="form-control"
               autocomplete="current-password" required>
    </div>
    <button type="submit" class="btn btn-primary btn-block">Đăng nhập</button>
</form>
<?php
$noiDung = ob_get_clean();
require __DIR__ . '/NguyenHueThuyLinh_LayoutNguyenHueThuyLinhAdmin.php';
