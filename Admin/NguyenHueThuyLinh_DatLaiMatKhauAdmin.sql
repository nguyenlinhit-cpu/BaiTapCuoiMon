-- Chạy trong cơ sở dữ liệu SachOnline sau khi sao lưu.
UPDATE Admin
SET MatKhau = md5('12345678')
WHERE TenDN = 'NguyenHueThuyLinhAdmin';

-- Xác nhận đúng một tài khoản đã được cập nhật.
SELECT CASE WHEN COUNT(*) = 1
    THEN 'Đã cập nhật mật khẩu admin.'
    ELSE 'Không tìm thấy đúng một tài khoản admin; hãy kiểm tra TenDN.'
END AS ket_qua
FROM Admin
WHERE TenDN = 'NguyenHueThuyLinhAdmin';
