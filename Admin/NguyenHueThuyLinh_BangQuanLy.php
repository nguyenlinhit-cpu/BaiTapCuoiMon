<?php
require_once __DIR__ . '/NguyenHueThuyLinh_PhienAdmin.php';
yeuCauAdmin();
if (!isset($sql, $tieuDeCot)) {
    http_response_code(404);
    exit;
}

$ketQua = truyVanAdmin($sql);
ob_start();
?>
<div class="admin-panel admin-table">
    <table class="table table-striped">
        <thead>
        <tr>
            <?php foreach ($tieuDeCot as $tenCot): ?>
                <th scope="col"><?= adminH($tenCot) ?></th>
            <?php endforeach; ?>
        </tr>
        </thead>
        <tbody>
        <?php while ($row = pg_fetch_row($ketQua)): ?>
            <tr>
                <?php foreach ($row as $giaTri): ?>
                    <td><?= adminH($giaTri ?? '—') ?></td>
                <?php endforeach; ?>
            </tr>
        <?php endwhile; ?>
        <?php if (pg_num_rows($ketQua) === 0): ?>
            <tr><td colspan="<?= count($tieuDeCot) ?>">Chưa có dữ liệu.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<?php
$noiDung = ob_get_clean();
require __DIR__ . '/NguyenHueThuyLinh_LayoutNguyenHueThuyLinhAdmin.php';
