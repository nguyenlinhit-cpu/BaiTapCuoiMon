<?php
$sql = "SELECT MaSach, TenSach, MoTa, AnhBia FROM SACH ORDER BY SoLuongBan DESC NULLS LAST LIMIT 6";
$result = pg_query($conn, $sql);
?>

<style>
    .sach-item {
        display: flex;
        align-items: flex-start;
        margin-bottom: 24px;
    }
    .sach-item .media-left {
        padding-right: 15px;
        flex-shrink: 0;
    }
    .sach-item .sach-thumb {
        width: 85px;
        height: 115px;
        object-fit: cover;
        border: 1px solid #ddd;
        border-radius: 3px;
        display: block;
    }
    .sach-item .sach-title {
        margin-top: 0;
        margin-bottom: 6px;
        font-size: 16px;
        font-weight: 600;
    }
    .sach-item .sach-title a {
        color: #337ab7;
        text-decoration: none;
    }
    .sach-item .sach-title a:hover {
        text-decoration: underline;
    }
    .sach-item .sach-desc {
        margin-bottom: 0;
        color: #555;
        font-size: 13px;
        line-height: 1.45;
        display: -webkit-box;
        -webkit-line-clamp: 4;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>

<div class="container" data-live-products="bestsellers">

<h2 class="text-center" style="letter-spacing: 1px; margin-bottom: 15px;">SÁCH BÁN NHIỀU</h2>
<hr>

<div class="row" style="margin-bottom: 30px;">
<?php if ($result && pg_num_rows($result) > 0): ?>
<?php while ($row = pg_fetch_assoc($result)): ?>
    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">

        <div class="media-object-default">
            <div class="media sach-item">
                <div class="media-left">
                    <a href="NguyenHueThuyLinh_Chitietsach.php?id=<?php echo (int)$row['masach']; ?>">
                        <img class="media-object imgsachbannhieu sach-thumb"
                             src="Images/<?php echo htmlspecialchars($row['anhbia'] ?: '100X125.gif', ENT_QUOTES, 'UTF-8'); ?>"
                             alt="<?php echo htmlspecialchars($row['tensach'], ENT_QUOTES, 'UTF-8'); ?>">
                    </a>
                </div>
                <div class="media-body">
                    <h4 class="media-heading sach-title">
                        <a href="NguyenHueThuyLinh_Chitietsach.php?id=<?php echo (int)$row['masach']; ?>"><?php echo htmlspecialchars($row['tensach'], ENT_QUOTES, 'UTF-8'); ?></a>
                    </h4>
                    <p class="sach-desc"><?php echo htmlspecialchars(strip_tags((string)$row['mota']), ENT_QUOTES, 'UTF-8') ?: 'Chưa có mô tả chi tiết cho sản phẩm này.'; ?></p>
                </div>
            </div>
        </div>

    </div>
<?php endwhile; ?>
<?php else: ?>
    <div class="col-xs-12"><p class="text-center">Không có sách nào để hiển thị.</p></div>
<?php endif; ?>
</div>
<hr>
</div>
