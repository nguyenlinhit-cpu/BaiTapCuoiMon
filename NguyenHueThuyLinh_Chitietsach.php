<?php
session_start();
require_once 'NguyenHueThuyLinh_includes/NguyenHueThuyLinh_DangNhapCookie.php';
$tittle = "Chi tiết sách";
ob_start();

require_once 'NguyenHueThuyLinh_includes/NguyenHueThuyLinh_dbConnect.php';
require_once 'NguyenHueThuyLinh_includes/NguyenHueThuyLinh_MoTaSach.php';

// Lấy id sách từ query string: NguyenHueThuyLinh_Chitietsach.php?id=...
$maSach = (int)($_GET['id'] ?? 0);

// Gửi bình luận: chỉ thành viên đã đăng nhập
$loiBL = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['NoiDung'])) {
    $noiDung = trim($_POST['NoiDung']);
    $soSao = (int)($_POST['Sao'] ?? 0);
    if (!isset($_SESSION['user'])) {
        $loiBL = "Bạn cần đăng nhập để bình luận.";
    } elseif ($soSao < 1 || $soSao > 5) {
        $loiBL = "Vui lòng chọn số sao đánh giá (1 đến 5).";
    } elseif ($noiDung == "") {
        $loiBL = "Nội dung bình luận không được để trống.";
    } elseif (mb_strlen($noiDung) > 1000) {
        $loiBL = "Bình luận tối đa 1000 ký tự.";
    } elseif (@pg_query_params($conn,
            // Mỗi người một đánh giá cho mỗi sách: đã có thì sửa lại đánh giá cũ
            "INSERT INTO BinhLuan (MaSach, MaKH, NoiDung, Sao) VALUES ($1, $2, $3, $4)
             ON CONFLICT (MaSach, MaKH) DO UPDATE SET NoiDung = EXCLUDED.NoiDung, Sao = EXCLUDED.Sao, NgaySua = now()",
            [$maSach, (int)$_SESSION['user']['makh'], $noiDung, $soSao])) {
        // Chuyển hướng để F5 không gửi lại bình luận
        header("Location: NguyenHueThuyLinh_Chitietsach.php?id=$maSach#binhluan");
        exit;
    } else {
        $loiBL = "Gửi bình luận thất bại, vui lòng thử lại.";
    }
}

// Trả lời bình luận (MaBL) hoặc trả lời một câu trả lời (MaTLCha): lỗi hiện ngay dưới chỗ đó
const CAP_TOI_DA = 3; // số cấp trả lời lồng nhau tối đa
$loiTL = "";
$loiChung = ""; // lỗi không gắn được vào bình luận nào: hiện ở đầu phần bình luận
$maBLLoi = 0;
$dichLoi = ""; // "bl<mã>" hoặc "tl<mã>": form đang báo lỗi
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['TraLoi'])) {
    $maBLLoi = (int)($_POST['MaBL'] ?? 0);
    $maTLCha = (int)($_POST['MaTLCha'] ?? 0);
    $dichLoi = $maTLCha ? "tl$maTLCha" : "bl$maBLLoi";
    $traLoi = trim($_POST['TraLoi']);
    if (!isset($_SESSION['user'])) {
        $loiChung = "Bạn cần đăng nhập để trả lời.";
    } elseif ($traLoi == "") {
        $loiTL = "Nội dung trả lời không được để trống.";
    } elseif (mb_strlen($traLoi) > 1000) {
        $loiTL = "Trả lời tối đa 1000 ký tự.";
    } else {
        $toi = (int)$_SESSION['user']['makh'];
        // Chỉ chèn khi chỗ được trả lời thuộc đúng sách đang xem, không phải của chính mình và chưa quá số cấp
        if ($maTLCha) {
            $kq = @pg_query_params($conn,
                "INSERT INTO TraLoiBL (MaBL, MaKH, NoiDung, MaTLCha, CapDo)
                 SELECT p.MaBL, $3, $4, p.MaTL, p.CapDo + 1
                 FROM TraLoiBL p JOIN BinhLuan bl ON bl.MaBL = p.MaBL
                 WHERE p.MaTL = $1 AND bl.MaSach = $2 AND p.MaKH IS DISTINCT FROM $3 AND p.CapDo < " . CAP_TOI_DA . "
                 RETURNING MaTL",
                [$maTLCha, $maSach, $toi, $traLoi]);
            $cha = pg_fetch_assoc(pg_query_params($conn,
                "SELECT COALESCE(p.MaKH, 0) AS MaKH, p.CapDo FROM TraLoiBL p JOIN BinhLuan bl ON bl.MaBL = p.MaBL WHERE p.MaTL = $1 AND bl.MaSach = $2",
                [$maTLCha, $maSach]));
        } else {
            $kq = @pg_query_params($conn,
                "INSERT INTO TraLoiBL (MaBL, MaKH, NoiDung)
                 SELECT MaBL, $3, $4 FROM BinhLuan WHERE MaBL = $1 AND MaSach = $2 AND MaKH <> $3
                 RETURNING MaTL",
                [$maBLLoi, $maSach, $toi, $traLoi]);
            $cha = pg_fetch_assoc(pg_query_params($conn,
                "SELECT MaKH, 0 AS CapDo FROM BinhLuan WHERE MaBL = $1 AND MaSach = $2", [$maBLLoi, $maSach]));
        }
        if ($kq && pg_num_rows($kq) == 1) {
            $moi = pg_fetch_result($kq, 0, 0);
            header("Location: NguyenHueThuyLinh_Chitietsach.php?id=$maSach#tl$moi");
            exit;
        }
        if (!$cha) {
            $loiChung = "Không tìm thấy bình luận để trả lời.";
        } elseif ((int)$cha['makh'] === $toi) {
            $loiChung = "Bạn không thể tự trả lời bình luận của mình.";
        } elseif ((int)$cha['capdo'] >= CAP_TOI_DA) {
            $loiChung = "Chỉ được trả lời tối đa " . CAP_TOI_DA . " cấp.";
        } else {
            $loiChung = "Gửi trả lời thất bại, vui lòng thử lại.";
        }
    }
}

// Lấy thông tin sách kèm tên chủ đề, nhà xuất bản và danh sách tác giả
$result = pg_query_params($conn,
    "SELECT s.*,
            cd.TenChuDe, nxb.TenNXB,
            string_agg(tg.TenTG, ', ') AS TacGia,
            (SELECT round(avg(Sao), 1) FROM BinhLuan WHERE MaSach = s.MaSach AND An = false) AS SaoTB,
            (SELECT count(Sao) FROM BinhLuan WHERE MaSach = s.MaSach AND An = false) AS SoDanhGia
     FROM Sach s
     LEFT JOIN ChuDe cd ON cd.MaCD = s.MaCD
     LEFT JOIN NhaXuatBan nxb ON nxb.MaNXB = s.MaNXB
     LEFT JOIN VietSach vs ON vs.MaSach = s.MaSach
     LEFT JOIN TacGia tg ON tg.MaTG = vs.MaTG
     WHERE s.MaSach = $1
     GROUP BY s.MaSach, cd.TenChuDe, nxb.TenNXB",
    [$maSach]);
$book = pg_fetch_assoc($result);

// Chuỗi 5 ngôi sao: $n sao vàng, còn lại sao rỗng
$veSao = fn($n) => '<span class="sao" aria-hidden="true">' . str_repeat('★', $n) . '<span class="sao-rong">' . str_repeat('★', 5 - $n) . '</span></span>';
$saoTB = $book ? (float)$book['saotb'] : 0;
$soDanhGia = $book ? (int)$book['sodanhgia'] : 0;
$tomTatSao = $soDanhGia
    ? $veSao((int)round($saoTB)) . ' <b>' . number_format($saoTB, 1, ',', '') . '/5</b> (' . $soDanhGia . ' đánh giá)'
    : '<i>Chưa có đánh giá</i>';
?>
<style type="text/css">
    h4.tensach {
        color: red;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        font-size: large;
        font-weight: bold;
        padding: 10px;
        background: linear-gradient(#69a1f8, #9ac1fc, #d9e7fe, #f6f8fb);
    }
    .motasach {
        text-align: justify;
    }
    .motasach img {
        max-width: 100%;
        height: auto;
    }
    .thumbnail > img {
        width: 200px;
        box-shadow: 0px 0px 30px 0px #808080;
        margin-bottom: 20px;
    }
    .thumbnail > p {
        text-align: right;
    }
    .thumbnail > p.ngaycapnhat,
    .thumbnail > p.giaban {
        margin-right: 120px;
        font-weight: bold;
    }
    .thumbnail > p.giaban > span {
        font-size: 20px;
        color: blue;
    }
    .thumbnail > .addtocart {
        text-align: right;
        margin-right: 150px;
        margin-bottom: 10px;
    }
    .addtocart .soluong {
        width: 130px;
        margin: 0 10px;
    }
    .sao { color: #f5a623; font-size: 18px; letter-spacing: 2px; }
    .sao-rong { color: #ccc; }
    /* Chọn sao: radio xếp ngược để :hover / :checked tô vàng các sao bên trái */
    .chon-sao { display: inline-flex; flex-direction: row-reverse; border: 0; padding: 0; margin: 0; }
    .chon-sao input { position: absolute; opacity: 0; }
    .chon-sao label { font-size: 28px; color: #ccc; cursor: pointer; padding: 0 2px; margin: 0; }
    .chon-sao label:hover, .chon-sao label:hover ~ label,
    .chon-sao input:checked ~ label { color: #f5a623; }
    .chon-sao input:focus-visible + label { outline: 2px solid #337ab7; }
</style>

<?php if (!$book) {
    http_response_code(404);
    echo '<div data-live-products="detail"><h2 class="text-danger">Không tìm thấy sách.</h2></div>';
} else { ?>
<div class="row text-center">
    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
        <div class="thumbnail" data-live-products="detail">
            <h4 class="tensach"><?php echo htmlspecialchars($book['tensach']); ?></h4>
            <img src="Images/<?php echo htmlspecialchars($book['anhbia'] ?: '100X125.gif'); ?>" alt="<?php echo htmlspecialchars($book['tensach']); ?>">
            <div class="motasach">
                <?php if (($book['motahtml'] ?? 'f') === 't'): ?>
                    <?= locMoTaSach($book['mota'] ?? '', rtrim(dirname($_SERVER['SCRIPT_NAME']), '/')) ?>
                <?php else: ?>
                    <p><?= nl2br(htmlspecialchars($book['mota'] ?? '')) ?></p>
                <?php endif; ?>
            </div>

            <p class="ngaycapnhat">Tác giả: <?php echo htmlspecialchars($book['tacgia'] ?? 'Đang cập nhật'); ?></p>
            <p class="ngaycapnhat">Chủ đề: <?php echo htmlspecialchars($book['tenchude'] ?? 'Đang cập nhật'); ?></p>
            <p class="ngaycapnhat">Nhà xuất bản: <?php echo htmlspecialchars($book['tennxb'] ?? 'Đang cập nhật'); ?></p>
            <p class="ngaycapnhat">Ngày cập nhật: <?php echo $book['ngaycapnhat'] ? date('d/m/Y', strtotime($book['ngaycapnhat'])) : 'Đang cập nhật'; ?></p>
            <p class="ngaycapnhat">Số lượng đã bán: <?php echo (int)$book['soluongban']; ?></p>
            <p class="ngaycapnhat">Đánh giá: <a href="#binhluan"><?php echo $tomTatSao; ?></a></p>
            <p class="giaban">Giá bán: <span><?php echo number_format((float)$book['giaban'], 0, ',', '.'); ?> VNĐ</span></p>
            <form class="addtocart form-inline" action="NguyenHueThuyLinh_ThemVaoGioHang.php?id=<?= $maSach ?>" method="post">
                <input type="hidden" name="token" value="<?= tokenGioHang() ?>">
                <label for="soluong">Số lượng:</label>
                <div class="input-group soluong">
                    <span class="input-group-btn">
                        <button type="button" class="btn btn-default" onclick="doiSoLuong(-1)" aria-label="Giảm số lượng">−</button>
                    </span>
                    <input type="number" id="soluong" name="soluong" class="form-control text-center" value="1" min="1" max="<?= SO_LUONG_SACH_TOI_DA ?>" required>
                    <span class="input-group-btn">
                        <button type="button" class="btn btn-default" onclick="doiSoLuong(1)" aria-label="Tăng số lượng">+</button>
                    </span>
                </div>
                <button type="submit" class="btn btn-primary">
                    <span class="glyphicon glyphicon-shopping-cart" aria-hidden="true"></span> Add to Cart
                </button>
            </form>
            <script>
            function doiSoLuong(buoc) {
                var o = document.getElementById('soluong');
                // Giữ trong khoảng min..max, ô trống hoặc chữ coi như 1
                o.value = Math.min(+o.max, Math.max(+o.min, (parseInt(o.value, 10) || 1) + buoc));
            }
            </script>
        </div>
    </div>
</div>

<?php
$maKH = isset($_SESSION['user']) ? (int)$_SESSION['user']['makh'] : 0;
// Đánh giá cũ của người đang đăng nhập (nếu có) để điền sẵn vào form sửa
$cuaToi = $maKH ? pg_fetch_assoc(pg_query_params($conn,
    "SELECT NoiDung, Sao FROM BinhLuan WHERE MaSach = $1 AND MaKH = $2", [$maSach, $maKH])) : false;
// Đang báo lỗi thì giữ dữ liệu vừa gửi, không thì lấy đánh giá cũ
$fNoiDung = $loiBL != "" ? ($_POST['NoiDung'] ?? '') : ($cuaToi['noidung'] ?? '');
$daChon = $loiBL != "" ? (int)($_POST['Sao'] ?? 0) : (int)($cuaToi['sao'] ?? 0);

$dsBL = pg_query_params($conn,
    "SELECT kh.HoTen, bl.MaBL, bl.MaKH, bl.NoiDung, bl.NgayBL, bl.NgaySua, bl.Sao, bl.An
     FROM BinhLuan bl JOIN KhachHang kh ON kh.MaKH = bl.MaKH
     WHERE bl.MaSach = $1 ORDER BY bl.NgayBL DESC",
    [$maSach]);

// Lấy tất cả trả lời của sách một lần, gom theo chỗ được trả lời: "bl<mã>" (bình luận) hoặc "tl<mã>" (câu trả lời)
$dsTL = [];
$kqTL = pg_query_params($conn,
    "SELECT tl.MaTL, tl.MaBL, tl.MaTLCha, tl.CapDo, tl.MaKH, tl.MaAd, COALESCE(kh.HoTen, ad.HoTen) AS HoTen, tl.NoiDung, tl.NgayTL, tl.An
     FROM TraLoiBL tl JOIN BinhLuan bl ON bl.MaBL = tl.MaBL LEFT JOIN KhachHang kh ON kh.MaKH = tl.MaKH LEFT JOIN Admin ad ON ad.MaAd = tl.MaAd
     WHERE bl.MaSach = $1 ORDER BY tl.NgayTL",
    [$maSach]);
while ($tl = pg_fetch_assoc($kqTL)) {
    $dsTL[$tl['matlcha'] ? 'tl' . $tl['matlcha'] : 'bl' . $tl['mabl']][] = $tl;
}

// Form trả lời. $maTLCha = 0: trả lời bình luận $maBL; khác 0: trả lời câu trả lời đó
$formTraLoi = function ($maBL, $maTLCha, $tenNguoi, $soTL) use ($maSach, $loiTL, $dichLoi) {
    $dich = $maTLCha ? "tl$maTLCha" : "bl$maBL";
    $coLoi = $loiTL != "" && $dichLoi === $dich;
    $ten = htmlspecialchars($tenNguoi); ?>
    <details class="form-traloi" <?php if ($coLoi) echo 'open'; ?>>
        <summary>Trả lời<?php if ($soTL) echo " ($soTL)"; ?></summary>
        <?php if ($coLoi) echo "<div class='alert alert-danger'>$loiTL</div>"; ?>
        <form action="NguyenHueThuyLinh_Chitietsach.php?id=<?php echo $maSach; ?>#<?php echo $dich; ?>" method="POST">
            <input type="hidden" name="MaBL" value="<?php echo $maBL; ?>">
            <?php if ($maTLCha) echo "<input type='hidden' name='MaTLCha' value='$maTLCha'>"; ?>
            <label for="TraLoi<?php echo $dich; ?>" class="sr-only">Trả lời <?php echo $ten; ?></label>
            <textarea id="TraLoi<?php echo $dich; ?>" name="TraLoi" class="form-control" rows="2" maxlength="1000"
                      placeholder="Trả lời <?php echo $ten; ?>..." required><?php if ($coLoi) echo htmlspecialchars($_POST['TraLoi'] ?? ''); ?></textarea>
            <button type="submit" class="btn btn-default btn-sm" style="margin-top:5px;">Gửi trả lời</button>
        </form>
    </details>
<?php };

// Hiện các trả lời của một chỗ ($khoa), mỗi cấp lồng trong khung .traloi nên lùi vào thêm
$hienTraLoi = function ($khoa) use (&$hienTraLoi, $dsTL, $maKH, $formTraLoi) {
    foreach ($dsTL[$khoa] ?? [] as $tl) {
        $con = 'tl' . $tl['matl']; ?>
        <div class="media" id="<?php echo $con; ?>">
            <div class="media-body">
                <h5 class="media-heading">
                    <span class="glyphicon glyphicon-share-alt" aria-hidden="true"></span>
                    <b><?php echo htmlspecialchars($tl['hoten'] ?? 'Quản trị viên'); ?></b>
                    <?php if ($tl['maad'] !== null) echo '<span class="label label-primary">Quản trị viên</span>'; elseif ((int)$tl['makh'] === $maKH) echo '<span class="label label-info">Của bạn</span>'; ?>
                    <small class="text-muted"><?php echo date('d/m/Y H:i', strtotime($tl['ngaytl'])); ?></small>
                </h5>
                <p><?php echo $tl['an'] === 't' ? '<em>Nội dung đã được ẩn bởi quản trị viên.</em>' : nl2br(htmlspecialchars($tl['noidung'])); ?></p>
                <?php $coTraLoi = !empty($dsTL[$con]);
                // Không tự trả lời mình, không quá số cấp tối đa
                $duocTraLoi = $maKH && (int)$tl['makh'] !== $maKH && (int)$tl['capdo'] < CAP_TOI_DA;
                if ($coTraLoi || $duocTraLoi) { ?>
                    <div class="traloi">
                        <?php $hienTraLoi($con);
                        if ($duocTraLoi) $formTraLoi((int)$tl['mabl'], (int)$tl['matl'], $tl['hoten'], count($dsTL[$con] ?? [])); ?>
                    </div>
                <?php } ?>
            </div>
        </div>
    <?php }
};
?>
<style>
    /* Mỗi cấp trả lời lùi vào 40px so với cấp trên, mỗi câu có vạch xanh và nền nhạt */
    .traloi { margin: 8px 0 0 40px; }
    .traloi > .media { margin-top: 8px; padding: 6px 12px; border-left: 3px solid #69a1f8; background: #f4f8ff; border-radius: 0 4px 4px 0; }
    .traloi .traloi > .media { background: #eaf2ff; }
    .traloi .traloi .traloi > .media { background: #e0ebff; }
    .traloi > .media p { margin-bottom: 0; }
    details.form-traloi summary { cursor: pointer; color: #337ab7; display: inline-block; }
    details.form-traloi form { margin-top: 6px; }
</style>
<div class="panel panel-primary" id="binhluan">
    <div class="panel-heading"><b>BÌNH LUẬN (<?php echo pg_num_rows($dsBL); ?>)</b></div>
    <div class="panel-body">
        <p>Trung bình: <?php echo $tomTatSao; ?></p>
        <?php if ($loiBL != "") echo "<div class='alert alert-danger'>$loiBL</div>"; ?>
        <?php if ($loiChung != "") echo "<div class='alert alert-danger'>$loiChung</div>"; ?>

        <?php if (isset($_SESSION['user'])) { ?>
            <form action="NguyenHueThuyLinh_Chitietsach.php?id=<?php echo $maSach; ?>#binhluan" method="POST">
                <?php if ($cuaToi) echo "<p class='text-info'><i>Bạn đã đánh giá sách này. Mỗi người chỉ có một đánh giá, bạn có thể sửa lại bên dưới.</i></p>"; ?>
                <div class="form-group">
                    <b>Đánh giá của bạn:</b>
                    <fieldset class="chon-sao">
                        <legend class="sr-only">Chọn số sao</legend>
                        <?php for ($i = 5; $i >= 1; $i--) { ?>
                            <input type="radio" id="sao<?php echo $i; ?>" name="Sao" value="<?php echo $i; ?>" <?php if ($i == $daChon) echo 'checked'; ?> required>
                            <label for="sao<?php echo $i; ?>" title="<?php echo $i; ?> sao"><span aria-hidden="true">★</span><span class="sr-only"><?php echo $i; ?> sao</span></label>
                        <?php } ?>
                    </fieldset>
                </div>
                <div class="form-group">
                    <label for="NoiDung"><?php echo htmlspecialchars($_SESSION['user']['hoten']); ?>:</label>
                    <textarea id="NoiDung" name="NoiDung" class="form-control" rows="3" maxlength="1000" placeholder="Viết bình luận của bạn..." required><?php echo htmlspecialchars($fNoiDung); ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary"><?php echo $cuaToi ? 'Cập nhật đánh giá' : 'Gửi bình luận'; ?></button>
            </form>
        <?php } else { ?>
            <p>Vui lòng <a href="NguyenHueThuyLinh_DangNhap.php">đăng nhập</a> để bình luận.</p>
        <?php } ?>
        <hr>

        <?php if (pg_num_rows($dsBL) == 0) echo "<p><i>Chưa có bình luận nào.</i></p>"; ?>
        <?php while ($bl = pg_fetch_assoc($dsBL)) { ?>
            <?php $maBL = (int)$bl['mabl']; ?>
            <div class="media" id="bl<?php echo $maBL; ?>">
                <div class="media-body">
                    <h5 class="media-heading">
                        <b><?php echo htmlspecialchars($bl['hoten']); ?></b>
                        <?php if ($bl['sao']) echo $veSao((int)$bl['sao']) . '<span class="sr-only">' . (int)$bl['sao'] . ' sao</span>'; ?>
                        <?php if ((int)$bl['makh'] === $maKH) echo '<span class="label label-info">Của bạn</span>'; ?>
                        <small class="text-muted"><?php echo date('d/m/Y H:i', strtotime($bl['ngaybl']));
                            if ($bl['ngaysua']) echo ' · đã sửa ' . date('d/m/Y H:i', strtotime($bl['ngaysua'])); ?></small>
                    </h5>
                <p><?php echo $bl['an'] === 't' ? '<em>Bình luận đã được ẩn bởi quản trị viên.</em>' : nl2br(htmlspecialchars($bl['noidung'])); ?></p>

                    <div class="traloi">
                        <?php $hienTraLoi("bl$maBL");
                        // Người viết bình luận gốc không tự trả lời được
                        if ($maKH && (int)$bl['makh'] !== $maKH) $formTraLoi($maBL, 0, $bl['hoten'], count($dsTL["bl$maBL"] ?? [])); ?>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>
<?php }

$content = ob_get_clean();
include 'NguyenHueThuyLinh_includes/NguyenHueThuyLinh_Layout.php';
?>
