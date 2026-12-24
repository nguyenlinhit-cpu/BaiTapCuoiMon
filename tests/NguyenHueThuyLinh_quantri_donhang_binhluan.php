<?php
// Chạy trong môi trường thử nghiệm có PostgreSQL và extension pgsql.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__ . '/../NguyenHueThuyLinh_includes/NguyenHueThuyLinh_dbConnect.php';
function check($ok, string $message): void {
    if (!$ok) { throw new RuntimeException($message); }
}
function sql(string $query, array $params = []) {
    global $conn;
    $r = pg_query_params($conn, $query, $params);
    check($r !== false, 'SQL thất bại');
    return $r;
}
function request(string $path, ?array $post = null, bool $auth = true): array {
    global $port, $sid;
    $context = stream_context_create(['http' => [
        'method' => $post === null ? 'GET' : 'POST',
        'header' => ($auth ? "Cookie: SachOnlineAdmin=$sid\r\n" : '') . "Content-Type: application/x-www-form-urlencoded\r\n",
        'content' => $post === null ? '' : http_build_query($post),
        'ignore_errors' => true, 'follow_location' => 0, 'timeout' => 5,
    ]]);
    $body = file_get_contents("http://127.0.0.1:$port/Admin/$path", false, $context);
    return [$http_response_header[0], $body];
}
$socket = stream_socket_server('tcp://127.0.0.1:0');
$port = (int)substr(strrchr(stream_socket_get_name($socket, false), ':'), 1);
fclose($socket);
$sessionDir = sys_get_temp_dir() . '/admin-check-' . bin2hex(random_bytes(6));
mkdir($sessionDir, 0700);
session_save_path($sessionDir);
session_name('SachOnlineAdmin');
session_start();
$sid = session_id();
$_SESSION = ['admin' => ['maad' => 1, 'hoten' => 'Kiểm tra'], 'tokenAdmin' => 'test-token'];
session_write_close();
$server = proc_open([PHP_BINARY, '-d', 'session.save_path=' . $sessionDir, '-S', "127.0.0.1:$port", '-t', dirname(__DIR__)], [0 => ['pipe', 'r'], 1 => ['file', $sessionDir . '/server.log', 'a'], 2 => ['file', $sessionDir . '/server.log', 'a']], $pipes);
$kh = $don = null;
try {
    for ($i = 0; $i < 50; $i++) {
        $ready = @fsockopen('127.0.0.1', $port);
        if ($ready) { fclose($ready); break; }
        usleep(100000);
    }
    $kh = pg_fetch_result(sql("INSERT INTO KhachHang (HoTen, MatKhau) VALUES ('Kiểm tra quản trị', 'test') RETURNING MaKH"), 0, 0);
    $sach = pg_fetch_result(sql('SELECT MaSach FROM Sach ORDER BY MaSach LIMIT 1'), 0, 0);
    $don = pg_fetch_result(sql('INSERT INTO DonDatHang (MaKH, NgayDat) VALUES ($1, now()) RETURNING MaDonHang', [$kh]), 0, 0);
    sql('INSERT INTO ChiTietDatHang (MaDonHang, MaSach, SoLuong, DonGia) VALUES ($1, $2, 2, 12000)', [$don, $sach]);
    $bl = pg_fetch_result(sql("INSERT INTO BinhLuan (MaKH, MaSach, NoiDung, Sao) VALUES ($1, $2, '<script>alert(1)</script>', 5) RETURNING MaBL", [$kh, $sach]), 0, 0);
    $tl = pg_fetch_result(sql("INSERT INTO TraLoiBL (MaBL, MaKH, NoiDung) VALUES ($1, $2, 'Trả lời thử') RETURNING MaTL", [$bl, $kh]), 0, 0);
    $order = 'NguyenHueThuyLinh_QuanLyDonHang.php';
    $comments = 'NguyenHueThuyLinh_QuanLyBinhLuan.php';
    foreach ([$order, $comments] as $page) {
        check(str_contains(request($page, null, false)[0], '303'), 'Phải yêu cầu đăng nhập');
        check(str_contains(request($page, [])[0], '403'), 'Phải kiểm tra token');
    }
    [$status, $body] = request($order . '?ma=' . $don);
    check(str_contains($status, '200') && str_contains($body, '24.000'), 'Chi tiết và tổng tiền đơn hàng');
    $response = request($order, ['token' => 'test-token', 'ma' => $don, 'thanhtoan' => '1', 'giaohang' => '3']);
    check(str_contains($response[0], '303'), 'Cập nhật đơn: ' . implode(' ', $response) . file_get_contents($sessionDir . '/server.log'));
    $row = pg_fetch_assoc(sql('SELECT * FROM DonDatHang WHERE MaDonHang = $1', [$don]));
    check($row['dathanhtoan'] === '1' && $row['tinhtranggiaohang'] === '3' && $row['ngaygiao'] !== null, 'Lưu trạng thái và ngày giao');
    request($order, ['token' => 'test-token', 'ma' => $don, 'thanhtoan' => '0', 'giaohang' => '999']);
    check(pg_fetch_result(sql('SELECT DaThanhToan FROM DonDatHang WHERE MaDonHang = $1', [$don]), 0, 0) === '1', 'Từ chối trạng thái không hợp lệ');
    request($order, ['token' => 'test-token', 'ma' => $don, 'thanhtoan' => '0', 'giaohang' => '1']);
    check(pg_fetch_result(sql('SELECT NgayGiao FROM DonDatHang WHERE MaDonHang = $1', [$don]), 0, 0) === null, 'Xóa ngày giao khi chưa giao');
    [$status, $body] = request($comments);
    check(str_contains($status, '200') && str_contains($body, '&lt;script&gt;alert(1)&lt;/script&gt;') && !str_contains($body, '<script>alert(1)</script>'), 'Escape nội dung bình luận');
    check(str_contains(request($comments . '?loai=traloi')[1], 'Trả lời thử'), 'Hiển thị câu trả lời');
    request($comments . '?xoa=' . $bl);
    check(pg_num_rows(sql('SELECT 1 FROM BinhLuan WHERE MaBL = $1', [$bl])) === 1, 'GET không xóa dữ liệu');
    request($comments . '?loai=traloi', ['token' => 'test-token', 'xoaId' => $tl]);
    check(pg_num_rows(sql('SELECT 1 FROM TraLoiBL WHERE MaTL = $1', [$tl])) === 0, 'Xóa riêng câu trả lời');
    sql("INSERT INTO TraLoiBL (MaBL, MaKH, NoiDung) VALUES ($1, $2, 'Xóa liên quan')", [$bl, $kh]);
    request($comments, ['token' => 'test-token', 'xoaId' => $bl]);
    check(pg_num_rows(sql('SELECT 1 FROM BinhLuan WHERE MaBL = $1', [$bl])) === 0 && pg_num_rows(sql('SELECT 1 FROM TraLoiBL WHERE MaBL = $1', [$bl])) === 0, 'Xóa bình luận và câu trả lời');
    echo "Đạt kiểm tra HTTP: xác thực, CSRF, đơn hàng, trạng thái, XSS, xóa bình luận và câu trả lời.\n";
} finally {
    if ($don) { sql('DELETE FROM ChiTietDatHang WHERE MaDonHang = $1', [$don]); sql('DELETE FROM DonDatHang WHERE MaDonHang = $1', [$don]); }
    if ($kh) { sql('DELETE FROM KhachHang WHERE MaKH = $1', [$kh]); }
    proc_terminate($server);
    proc_close($server);
    foreach (glob($sessionDir . '/*') as $file) { unlink($file); }
    rmdir($sessionDir);
}
