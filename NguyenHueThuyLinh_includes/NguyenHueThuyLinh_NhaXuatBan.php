<ul class="list-group">
    <li class="list-group-item active" style="font-weight:bold; text-align:center">SÁCH THEO NHÀ XUẤT BẢN</li>
    <li class="list-group-item">Nguyễn Huệ Thùy Linh</li>

    <?php
        $sql = "SELECT MaNXB, TenNXB FROM NHAXUATBAN ORDER BY MaNXB";
        $result = pg_query($conn, $sql);
        if ($result) {
            while ($row = pg_fetch_assoc($result)) {
                $maNXB = (int)$row['manxb'];
                $tenNXB = htmlspecialchars($row['tennxb'], ENT_QUOTES, 'UTF-8');
                echo '<a href="NguyenHueThuyLinh_sachtheonxb.php?id=' . $maNXB . '" class="list-group-item">' . $tenNXB . '</a>';
            }
        }
    ?>
</ul>