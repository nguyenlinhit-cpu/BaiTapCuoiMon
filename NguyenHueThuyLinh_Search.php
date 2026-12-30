<?php
session_start();
$tittle = 'Tìm kiếm';
$paginateSearch = $paginateSearch ?? false;
$searchPage = $paginateSearch ? 'NguyenHueThuyLinh_SearchPhanTrang.php' : 'NguyenHueThuyLinh_Search.php';

$filters = [
    'strSearch' => trim(filter_input(INPUT_GET, 'strSearch') ?? ''),
    'tenSach' => trim(filter_input(INPUT_GET, 'tenSach') ?? ''),
    'nhaXuatBan' => trim(filter_input(INPUT_GET, 'nhaXuatBan') ?? ''),
    'chuDe' => trim(filter_input(INPUT_GET, 'chuDe') ?? ''),
    'moTa' => trim(filter_input(INPUT_GET, 'moTa') ?? ''),
];
$terms = array_filter($filters, 'strlen');
$keyword = htmlspecialchars(implode(', ', $terms));
$conditions = [
    'strSearch' => '(s.TenSach ILIKE %1$s OR nxb.TenNXB ILIKE %1$s OR cd.TenChuDe ILIKE %1$s OR s.MoTa ILIKE %1$s)',
    'tenSach' => 's.TenSach ILIKE %s',
    'nhaXuatBan' => 'nxb.TenNXB ILIKE %s',
    'chuDe' => 'cd.TenChuDe ILIKE %s',
    'moTa' => 's.MoTa ILIKE %s',
];
$searchBy = filter_input(INPUT_GET, 'searchBy') ?: '';
$queryParams = $terms;
if (isset($terms['strSearch'], $conditions[$searchBy])) {
    $conditions['strSearch'] = $conditions[$searchBy];
    $queryParams['searchBy'] = $searchBy;
}
$query = htmlspecialchars(http_build_query($queryParams));

$result = null;
$page = 1;
$totalPages = 0;
if ($terms) {
    require_once __DIR__ . '/NguyenHueThuyLinh_includes/NguyenHueThuyLinh_dbConnect.php';
    $params = [];
    $where = [];
    foreach ($terms as $field => $term) {
        $params[] = '%' . addcslashes($term, '\\%_') . '%';
        $where[] = sprintf($conditions[$field], '$' . count($params));
    }
    $from = ' FROM Sach s
        LEFT JOIN NhaXuatBan nxb ON nxb.MaNXB = s.MaNXB
        LEFT JOIN ChuDe cd ON cd.MaCD = s.MaCD
        WHERE ' . implode(' AND ', $where);
    $sql = 'SELECT s.MaSach, s.TenSach, s.AnhBia, s.GiaBan' . $from . ' ORDER BY s.MaSach';

    if ($paginateSearch) {
        $pageSize = 4;
        $count = pg_query_params($conn, 'SELECT COUNT(*)' . $from, $params);
        if ($count !== false) {
            $totalPages = (int) ceil((int) pg_fetch_result($count, 0, 0) / $pageSize);
            $requestedPage = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT) ?: 1;
            $page = max(1, min($requestedPage, $totalPages));
            $params[] = ($page - 1) * $pageSize;
            // Số sách mỗi trang cố định, vị trí bắt đầu được truyền qua tham số.
            $sql .= ' LIMIT ' . $pageSize . ' OFFSET $' . count($params);
            $result = pg_query_params($conn, $sql, $params);
        }
    } else {
        $result = pg_query_params($conn, $sql, $params);
    }
}
ob_start();
?>
<form class="form-inline" method="get" action="<?= $searchPage ?>" style="margin-bottom:15px;">
    <input type="text" name="tenSach" class="form-control" placeholder="Tên sách"
           aria-label="Tên sách" value="<?= htmlspecialchars($filters['tenSach']) ?>">
    <input type="text" name="nhaXuatBan" class="form-control" placeholder="Nhà xuất bản"
           aria-label="Nhà xuất bản" value="<?= htmlspecialchars($filters['nhaXuatBan']) ?>">
    <input type="text" name="chuDe" class="form-control" placeholder="Chủ đề"
           aria-label="Chủ đề" value="<?= htmlspecialchars($filters['chuDe']) ?>">
    <input type="text" name="moTa" class="form-control" placeholder="Mô tả"
           aria-label="Mô tả" value="<?= htmlspecialchars($filters['moTa']) ?>">
    <button type="submit" class="btn btn-primary">Tìm kiếm</button>
</form>

<div data-live-products="search">

<?php if (!$terms): ?>
    <h2 class="text-danger">Vui lòng nhập từ khóa cần tìm.</h2>
<?php elseif (!$result): ?>
    <p class="alert alert-danger">Có lỗi khi tìm kiếm sách. Vui lòng thử lại.</p>
<?php elseif (pg_num_rows($result) === 0): ?>
    <h2 class="text-danger">Không tìm thấy kết quả nào với từ khóa <?= $keyword ?></h2>
<?php else: ?>
    <h2 class="text-danger">Kết quả tìm được với từ khóa <?= $keyword ?></h2>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr><th>Tên sách</th><th>Hình sách</th><th>Giá bán (VNĐ)</th><th>Xem chi tiết</th></tr>
            </thead>
            <tbody>
                <?php while ($row = pg_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['tensach']) ?></td>
                        <td><img src="Images/<?= rawurlencode($row['anhbia'] ?: '100X125.gif') ?>"
                                 alt="<?= htmlspecialchars($row['tensach']) ?>" width="90" loading="lazy"></td>
                        <td><?= number_format((float) $row['giaban'], 0, ',', '.') ?></td>
                        <td><a href="NguyenHueThuyLinh_Chitietsach.php?id=<?= (int) $row['masach'] ?>"
                               aria-label="Xem chi tiết <?= htmlspecialchars($row['tensach']) ?>">Xem chi tiết</a></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <?php if (!$paginateSearch): ?>
        <p><a href="NguyenHueThuyLinh_SearchPhanTrang.php?<?= $query ?>">Xem kết quả theo trang</a></p>
    <?php elseif ($totalPages > 1): ?>
        <nav class="text-center" aria-label="Trang kết quả tìm kiếm">
            <ul class="pagination">
                <?php if ($page > 1): ?>
                    <li><a href="?<?= $query ?>&amp;page=<?= $page - 1 ?>" aria-label="Trang trước">&laquo;</a></li>
                <?php endif; ?>
                <?php for ($number = 1; $number <= $totalPages; $number++): ?>
                    <?php if ($number === $page): ?>
                        <li class="active"><span aria-current="page"><?= $number ?></span></li>
                    <?php else: ?>
                        <li><a href="?<?= $query ?>&amp;page=<?= $number ?>"><?= $number ?></a></li>
                    <?php endif; ?>
                <?php endfor; ?>
                <?php if ($page < $totalPages): ?>
                    <li><a href="?<?= $query ?>&amp;page=<?= $page + 1 ?>" aria-label="Trang sau">&raquo;</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    <?php endif; ?>
<?php endif; ?>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/NguyenHueThuyLinh_includes/NguyenHueThuyLinh_Layout.php';
