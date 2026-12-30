#!/usr/bin/env bash
set -euo pipefail

db=nguyenhuethuylinh_sachonline
psql --username "$POSTGRES_USER" --dbname postgres --file /lab/NguyenHueThuyLinh_SachOnline.sql
psql --username "$POSTGRES_USER" --dbname "$db" \
    --file /lab/NguyenHueThuyLinh_DuLieuMau_Lab02b.sql \
    --file /lab/NguyenHueThuyLinh_ThemSach.sql \
    --file /lab/NguyenHueThuyLinh_BinhLuan.sql \
    --file /lab/NguyenHueThuyLinh_TaoUser.sql \
    --file /lab/NguyenHueThuyLinh_Slider.sql \
    --file /lab/NguyenHueThuyLinh_Lab05.sql \
    --file /lab/NguyenHueThuyLinh_TaoUser.sql

psql --username "$POSTGRES_USER" --dbname "$db" --set ON_ERROR_STOP=1 <<'SQL'
\getenv app_password LAB5_DB_PASSWORD
\getenv admin_password LAB5_ADMIN_PASSWORD
BEGIN;
ALTER ROLE nguyenhuethuylinh PASSWORD :'app_password';
INSERT INTO admin (hoten, tendn, matkhau)
VALUES ('Nguyễn Huệ Thùy Linh', 'admin', md5(:'admin_password'));
COMMIT;
SQL

psql --username "$POSTGRES_USER" --dbname "$db" --file /lab/NguyenHueThuyLinh_DuLieuMauMoRong.sql

psql --username "$POSTGRES_USER" --dbname "$db" --file /lab/realtime/products.sql
