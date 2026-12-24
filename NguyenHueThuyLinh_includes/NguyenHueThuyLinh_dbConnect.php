<?php
    $databaseUrl = getenv('DATABASE_URL');
    $connection = $databaseUrl ?: sprintf(
        "host=%s password=%s port=5432 dbname=nguyenhuethuylinh_sachonline user=nguyenhuethuylinh options='-c TimeZone=Asia/Ho_Chi_Minh'",
        getenv('PGHOST') === false ? 'localhost' : getenv('PGHOST'),
        getenv('PGPASSWORD') === false ? 'nguyenhuethuylinh123' : getenv('PGPASSWORD')
    );
    $conn = @pg_connect($connection);
    if(!$conn){
        die('Kết nối thất bại: '.(error_get_last()['message'] ?? ''));
    }
?>
