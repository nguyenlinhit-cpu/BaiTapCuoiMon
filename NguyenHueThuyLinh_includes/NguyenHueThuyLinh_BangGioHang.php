<?php
$stt = 0;
$tongTien = 0;
$tongSoLuong = array_sum(array_column($cart, 'soluong'));
$bangEmail = isset($anhEmail);
?>
<div class="table-responsive">
    <table class="table table-bordered table-striped"<?= $bangEmail ? ' border="1" cellpadding="7" cellspacing="0" style="border-collapse:collapse;width:100%"' : '' ?>>
        <thead>
            <tr>
                <th scope="col">STT</th>
                <th scope="col">Tên sách</th>
                <th scope="col">Hình sách</th>
                <th scope="col">Đơn giá (VNĐ)</th>
                <th scope="col">Số lượng</th>
                <th scope="col"><?= $chinhSuaGioHang ? 'Xóa' : 'Thành tiền (VNĐ)' ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cart as $id => $sach): ?>
                <?php
                $tenSach = htmlspecialchars($sach['tensach']);
                $thanhTien = $sach['giaban'] * $sach['soluong'];
                $tongTien += $thanhTien;
                ?>
                <tr>
                    <td class="text-center"><?= ++$stt ?></td>
                    <td>
                        <?php if ($bangEmail): ?>
                            <?= $tenSach ?>
                        <?php else: ?>
                            <a href="NguyenHueThuyLinh_Chitietsach.php?id=<?= $id ?>"><?= $tenSach ?></a>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if (!$bangEmail || isset($anhEmail[$id])): ?>
                            <img src="<?= $bangEmail ? 'cid:' . $anhEmail[$id] : 'Images/' . rawurlencode($sach['anhbia'] ?: '100X125.gif') ?>"
                                 width="100" alt="">
                        <?php endif; ?>
                    </td>
                    <td class="text-right"><?= number_format((float) $sach['giaban'], 0, ',', '.') ?></td>
                    <?php if ($chinhSuaGioHang): ?>
                        <td><input type="number" class="form-control" name="soluong[<?= $id ?>]"
                                   value="<?= $sach['soluong'] ?>" min="0" max="<?= SO_LUONG_SACH_TOI_DA ?>" required
                                   style="width:75px" aria-label="Số lượng <?= $tenSach ?>"></td>
                        <td class="text-center">
                            <button type="submit" class="btn btn-danger btn-sm" form="xoaSach"
                                    name="id" value="<?= $id ?>" aria-label="Xóa <?= $tenSach ?>">Xóa</button>
                        </td>
                    <?php else: ?>
                        <td class="text-center"><?= $sach['soluong'] ?></td>
                        <td class="text-right"><?= number_format($thanhTien, 0, ',', '.') ?></td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr><td colspan="6" class="text-right"><strong>Tổng số lượng: <?= $tongSoLuong ?> cuốn</strong></td></tr>
            <tr><td colspan="6" class="text-right"><strong>Tổng số tiền: <?= number_format($tongTien, 0, ',', '.') ?> VNĐ</strong></td></tr>
        </tfoot>
    </table>
</div>
