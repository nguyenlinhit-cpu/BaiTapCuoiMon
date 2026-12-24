<?php
    $host = getenv('PGHOST') === false ? 'host=localhost' : '';
    $password = getenv('PGPASSWORD') === false ? 'password=nguyenhuethuylinh123' : '';
    $conn = @pg_connect("$host $password port=5432 dbname=nguyenhuethuylinh_sachonline user=nguyenhuethuylinh options='-c TimeZone=Asia/Ho_Chi_Minh'");
    if(!$conn){
        die('Kết nối thất bại: '.(error_get_last()['message'] ?? ''));
    }
?>
