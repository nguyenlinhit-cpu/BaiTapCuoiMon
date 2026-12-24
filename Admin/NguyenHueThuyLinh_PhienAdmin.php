<?php

function batDauPhienAdmin(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_name('SachOnlineAdmin');
        session_start([
            'use_strict_mode' => 1,
            'cookie_httponly' => true,
            'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'cookie_samesite' => 'Lax',
            'cookie_path' => '/',
        ]);
    }
}

function yeuCauAdmin(): void
{
    batDauPhienAdmin();
    if (!isset($_SESSION['admin']['maad'])) {
        header('Location: NguyenHueThuyLinh.DangNhap.php', true, 303);
        exit;
    }
}

function GetMD5(string $str): string
{
    return md5($str);
}

function xacThucAdmin($conn, string $tenDN, string $matKhau): ?array
{
    $result = @pg_query_params($conn, 'SELECT MaAd, HoTen, MatKhau FROM Admin WHERE TenDN = $1', [$tenDN]);
    $admin = $result ? pg_fetch_assoc($result) : false;
    if (!$admin || !hash_equals($admin['matkhau'], GetMD5($matKhau))) {
        return null;
    }
    return ['maad' => $admin['maad'], 'hoten' => $admin['hoten']];
}

function dangNhapAdmin(array $admin): void
{
    if (session_status() === PHP_SESSION_ACTIVE && session_name() !== 'SachOnlineAdmin') {
        session_write_close();
        session_id('');
    }
    batDauPhienAdmin();
    session_regenerate_id(true);
    $_SESSION['admin'] = $admin;
    unset($_SESSION['tokenAdmin']);
}

function tokenAdmin(): string
{
    return $_SESSION['tokenAdmin'] ??= bin2hex(random_bytes(32));
}

function kiemTraTokenAdmin(): void
{
    $token = filter_input(INPUT_POST, 'token');
    if (!is_string($token) || !hash_equals(tokenAdmin(), $token)) {
        http_response_code(403);
        exit('Phiên biểu mẫu không hợp lệ. Vui lòng tải lại trang.');
    }
}

function adminH($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function maAdmin(int $nguon, string $ten): ?int
{
    return filter_input($nguon, $ten, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 2147483647],
    ]) ?: null;
}

function quayLaiAdmin(string $url, string $thongBao, bool $thanhCong = true): never
{
    $_SESSION['thongBaoAdmin'] = [$thongBao, $thanhCong];
    header('Location: ' . $url, true, 303);
    exit;
}

function xoaBanGhiAdmin(string $sql, int $ma, string $url, string $nhan, string $lyDoChan): never
{
    global $conn;
    require_once __DIR__ . '/../NguyenHueThuyLinh_includes/NguyenHueThuyLinh_dbConnect.php';
    $ketQua = pg_send_query_params($conn, $sql, [$ma]) ? pg_get_result($conn) : false;
    if ($ketQua && pg_result_error_field($ketQua, PGSQL_DIAG_SQLSTATE) === '23503') {
        quayLaiAdmin($url, $lyDoChan, false);
    }
    if (!$ketQua || pg_result_status($ketQua) !== PGSQL_COMMAND_OK) {
        error_log($ketQua ? pg_result_error($ketQua) : pg_last_error($conn));
        quayLaiAdmin($url, 'Không thể xóa ' . $nhan . '. Vui lòng thử lại.', false);
    }
    if (pg_affected_rows($ketQua) === 0) {
        quayLaiAdmin($url, 'Không tìm thấy ' . $nhan . '.', false);
    }
    quayLaiAdmin($url, 'Đã xóa ' . $nhan . '.');
}

function truyVanAdmin(string $sql, array $thamSo = [])
{
    global $conn;
    require_once __DIR__ . '/../NguyenHueThuyLinh_includes/NguyenHueThuyLinh_dbConnect.php';
    $result = @pg_query_params($conn, $sql, $thamSo);
    if ($result === false) {
        error_log(pg_last_error($conn));
        http_response_code(500);
        exit('Không thể truy cập dữ liệu quản trị. Hãy kiểm tra cài đặt CSDL Buổi 5.');
    }
    return $result;
}
