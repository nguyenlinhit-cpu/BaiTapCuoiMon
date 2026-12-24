ALTER TABLE dondathang
    ADD COLUMN IF NOT EXISTS phuongthucthanhtoan varchar(10) NOT NULL DEFAULT 'cod'
        CHECK (phuongthucthanhtoan IN ('cod', 'bank', 'momo', 'zalopay')),
    ADD COLUMN IF NOT EXISTS moitruongthanhtoan varchar(10)
        CHECK (moitruongthanhtoan IN ('sandbox', 'production')),
    ADD COLUMN IF NOT EXISTS mayeucauthanhtoan varchar(40) UNIQUE,
    ADD COLUMN IF NOT EXISTS thoigianthanhtoan bigint,
    ADD COLUMN IF NOT EXISTS lienketthanhtoan text,
    ADD COLUMN IF NOT EXISTS dulieuqrthanhtoan text,
    ADD COLUMN IF NOT EXISTS magiaodichthanhtoan varchar(40),
    ADD COLUMN IF NOT EXISTS baochuyenkhoanluc timestamptz;

CREATE OR REPLACE VIEW dondathang_daydu AS
SELECT don.madonhang, don.makh, don.ngaydat, don.ngaygiao, don.tinhtranggiaohang,
       don.hotennguoinhan, don.dienthoainguoinhan, don.emailnguoinhan, don.diachigiaohang,
       don.phuongthucthanhtoan, don.dathanhtoan, don.moitruongthanhtoan,
       don.magiaodichthanhtoan, don.baochuyenkhoanluc,
       COALESCE(tong.tongsoluong, 0) AS tongsoluong,
       COALESCE(tong.tongtien, 0) AS tongtien
FROM dondathang AS don
LEFT JOIN (
    SELECT madonhang, SUM(soluong) AS tongsoluong, ROUND(SUM(soluong * dongia)) AS tongtien
    FROM chitietdathang
    GROUP BY madonhang
) AS tong USING (madonhang);
