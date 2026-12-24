-- LAB 02_b - Nguyễn Huệ Thùy Linh
-- Thêm sách hiển thị đầu mục SÁCH MỚI và SÁCH BÁN NHIỀU.
-- Chạy SAU NguyenHueThuyLinh_DuLieuMau_Lab02b.sql. Chạy lại nhiều lần không bị trùng sách.
\set ON_ERROR_STOP on
\connect nguyenhuethuylinh_sachonline
SET client_encoding = 'UTF8';

INSERT INTO sach (tensach, giaban, anhbia, macd, manxb, ngaycapnhat, soluongban)
SELECT 'Nguyễn Huệ Thùy Linh', 11,
       'NguyenHueThuyLinh.jpg', 2, 1, now(), 11
WHERE NOT EXISTS (SELECT 1 FROM sach WHERE anhbia = 'NguyenHueThuyLinh.jpg');

-- Tên sách là họ tên, mô tả lặp lại họ tên 100 lần.
UPDATE sach
SET tensach = 'Nguyễn Huệ Thùy Linh',
    mota = rtrim(repeat('Nguyễn Huệ Thùy Linh ', 100))
WHERE anhbia = 'NguyenHueThuyLinh.jpg';

-- Tài khoản đăng nhập của Nguyễn Huệ Thùy Linh (nới cột cho DB đã tạo trước đó).
ALTER TABLE khachhang ALTER COLUMN taikhoan TYPE varchar(30), ALTER COLUMN matkhau TYPE varchar(30);
INSERT INTO khachhang (hoten, taikhoan, matkhau, email)
VALUES ('Nguyễn Huệ Thùy Linh', 'nguyenhuethuylinh', 'nguyenhuethuylinh123', 'nguyenhuethuylinh@example.com')
ON CONFLICT (taikhoan) DO NOTHING;
