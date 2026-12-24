<ul class="list-group">
    <li class="list-group-item active" style="font-weight:bold; text-align:center">SÁCH THEO CHỦ ĐỀ</li>
    <li class="list-group-item">Nguyễn Huệ Thùy Linh</li>

    <?php
        $sql = "SELECT MaCD, TenChuDe FROM ChuDe ORDER BY MaCD";
        $result = pg_query($conn, $sql);
        while ($row = pg_fetch_assoc($result))
        {
            echo '<a href="NguyenHueThuyLinh_sachtheochude.php?id='.$row['macd'].'" class="list-group-item">'.$row['tenchude'].'</a>';
        }
    ?>
</ul>

