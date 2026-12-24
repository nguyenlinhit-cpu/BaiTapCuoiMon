#!/usr/bin/env bash
set -euo pipefail
cd -- "$(dirname -- "$0")"

mat_khau() {
    od -An -N16 -tx1 /dev/urandom | tr -d ' \n'
}

if [[ ! -e .env ]]; then
    (
        umask 077
        set -o noclobber
        postgres_password=$(mat_khau)
        db_password=$(mat_khau)
        admin_password=$(mat_khau)
        printf 'LAB5_POSTGRES_PASSWORD=%s\nLAB5_DB_PASSWORD=%s\nLAB5_ADMIN_PASSWORD=%s\n' \
            "$postgres_password" "$db_password" "$admin_password" > .env
    )
fi

docker compose up --build --wait --wait-timeout 120
dia_chi=$(docker compose port web 8000)
printf 'Trang chủ: http://%s/\n' "$dia_chi"
printf 'Quản trị: http://%s/Admin/NguyenHueThuyLinh.DangNhap.php\n' "$dia_chi"
printf 'Tên đăng nhập: admin. Mật khẩu: xem LAB5_ADMIN_PASSWORD trong docker/.env.\n'
