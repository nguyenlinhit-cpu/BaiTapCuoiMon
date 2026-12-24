<?php 
    session_start();
    $tittle = "Giới thiệu";
    ob_start();
?>

<p>Đây là trang giới thiệu của Nguyễn Huệ Thùy Linh.</p>

<?php 
    $content = ob_get_clean();
    include 'NguyenHueThuyLinh_includes/NguyenHueThuyLinh_Layout.php';
?>