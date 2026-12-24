-- LAB 02_b - Nguyễn Huệ Thùy Linh
-- Tạo user PostgreSQL mà NguyenHueThuyLinh_dbConnect.php sử dụng.
-- Chạy bằng tài khoản quản trị (postgres), SAU khi đã tạo cơ sở dữ liệu và các bảng.
\set ON_ERROR_STOP on
\connect nguyenhuethuylinh_sachonline

-- Chỉ tạo khi user chưa tồn tại, sau đó đặt lại mật khẩu cho khớp với dbConnect.
SELECT 'CREATE ROLE nguyenhuethuylinh'
WHERE NOT EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'nguyenhuethuylinh') \gexec
ALTER ROLE nguyenhuethuylinh LOGIN PASSWORD 'nguyenhuethuylinh123';

GRANT SELECT, INSERT, UPDATE, DELETE ON ALL TABLES IN SCHEMA public TO nguyenhuethuylinh;
GRANT USAGE, SELECT ON ALL SEQUENCES IN SCHEMA public TO nguyenhuethuylinh;
