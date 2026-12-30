<?php
session_start();
require_once 'NguyenHueThuyLinh_includes/NguyenHueThuyLinh_DangNhapCookie.php';
$tittle = "Sách theo nhà xuất bản";
ob_start();

require_once 'NguyenHueThuyLinh_includes/NguyenHueThuyLinh_dbConnect.php';

// Lấy mã nhà xuất bản truyền từ menu trái: NguyenHueThuyLinh_sachtheonxb.php?id=...
$id = (int)($_GET['id'] ?? 0);

$result = pg_query_params($conn, "SELECT TenNXB FROM NhaXuatBan WHERE MaNXB = $1", [$id]);
$nxb = pg_fetch_assoc($result);

if (!$nxb) {
    http_response_code(404);
    echo "<h2 style='color:red;'>Không tìm thấy nhà xuất bản.</h2>";
} else {
    $result = pg_query_params($conn,
        "SELECT MaSach, TenSach, AnhBia FROM Sach WHERE MaNXB = $1 ORDER BY NgayCapNhat DESC NULLS LAST, MaSach DESC",
        [$id]);
?>
    <h2 class="text-center">Sách theo nhà xuất bản: <?php echo htmlspecialchars($nxb['tennxb']); ?></h2>
    <hr>

    <div class="row text-center">
    <?php if (pg_num_rows($result) == 0) echo "<p>Chưa có sách của nhà xuất bản này.</p>"; ?>
    <?php while ($row = pg_fetch_assoc($result)) { ?>
        <div class="col-sm-4 col-md-4 col-lg-4 col-xs-6">
            <div class="thumbnail">
                <a href="NguyenHueThuyLinh_Chitietsach.php?id=<?php echo (int)$row['masach']; ?>">
                    <img src="Images/<?php echo htmlspecialchars($row['anhbia'] ?: '100X125.gif'); ?>" alt="<?php echo htmlspecialchars($row['tensach']); ?>"
                         class="img-responsive img-rounded imgbook" style="width:400px;">
                </a>
                <div class="caption">
                    <h4 style="min-height:70px;">
                        <a href="NguyenHueThuyLinh_Chitietsach.php?id=<?php echo (int)$row['masach']; ?>"><?php echo htmlspecialchars($row['tensach']); ?></a>
                    </h4>
                    <?php include 'NguyenHueThuyLinh_includes/NguyenHueThuyLinh_NutThemSach.php'; ?>
                </div>
            </div>
        </div>
    <?php } ?>
    </div>
<?php
}

$content = ob_get_clean();
include 'NguyenHueThuyLinh_includes/NguyenHueThuyLinh_Layout.php';
?>
