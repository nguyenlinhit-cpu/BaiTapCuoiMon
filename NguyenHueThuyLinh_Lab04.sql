-- Chạy bằng tài khoản quản trị trên cơ sở dữ liệu nguyenhuethuylinh_sachonline đã tạo.
-- Các đơn cũ vẫn giữ nguyên thông tin và có thể để trống thông tin người nhận.
ALTER TABLE dondathang
    ADD COLUMN IF NOT EXISTS hotennguoinhan varchar(100),
    ADD COLUMN IF NOT EXISTS dienthoainguoinhan varchar(10),
    ADD COLUMN IF NOT EXISTS emailnguoinhan varchar(254),
    ADD COLUMN IF NOT EXISTS diachigiaohang varchar(250);
