<?php
    session_start();
    require_once 'NguyenHueThuyLinh_includes/NguyenHueThuyLinh_DangNhapCookie.php';
    $tittle = "Trang chủ";
    ob_start();
?>

<?php
require_once 'NguyenHueThuyLinh_includes/NguyenHueThuyLinh_dbConnect.php';
// Lệnh SQL để lấy 6 cuốn sách mới nhất dựa trên trường NgayCapNhat
$sql = "SELECT MaSach, TenSach, AnhBia FROM Sach ORDER BY NgayCapNhat DESC NULLS LAST, MaSach DESC LIMIT 6";
$result = pg_query($conn, $sql);
?>

<h2 class="text-center">SÁCH MỚI</h2>
<hr>

<div class="row text-center">
    <?php
        $i = 0;
        while ($row = pg_fetch_assoc($result)){
            $i++;
    ?>
        <div class="col-sm-4 col-md-4 col-lg-4 col-xs-6 <?php if ($i % 3 == 0) echo "hidden-xs"; ?>">
            <div class="thumbnail">
                <a href="NguyenHueThuyLinh_Chitietsach.php?id=<?php echo $row['masach']; ?>">
                <img src="Images/<?php echo $row['anhbia'] ?: '100X125.gif'; ?>" alt="Thumbnail Image"
                class="img-responsive img-rounded imgbook" style="width:400px;">
                </a>
                <div class="caption">
                    <h4 style="min-height:70px;">
                        <a href="NguyenHueThuyLinh_Chitietsach.php?id=<?php echo $row['masach']; ?>"><?php echo htmlspecialchars($row['tensach']); ?></a>
                    </h4>
                    <?php include 'NguyenHueThuyLinh_includes/NguyenHueThuyLinh_NutThemSach.php'; ?>
                </div>
            </div>
        </div>

    <?php } ?>
</div>
<nav class="text-center">
    <!-- Add class .pagination-lg for larger blocks or .pagination-sm for smaller blocks-->
    <ul class="pagination">
        <li> <a href="#" aria-label="Previous"> <span aria-hidden="true">&laquo;</span> </a> </li>
        <li class="active"><a href="#">1</a></li>
        <li><a href="#">2</a></li>
        <li><a href="#">3</a></li>
        <li><a href="#">4</a></li>
        <li class="disabled"><a href="#">5</a></li>
        <li> <a href="#" aria-label="Next"> <span aria-hidden="true">&raquo;</span> </a> </li>
    </ul>
</nav>

<?php 
    $content = ob_get_clean();
    include 'NguyenHueThuyLinh_includes/NguyenHueThuyLinh_Layout.php';
?>
