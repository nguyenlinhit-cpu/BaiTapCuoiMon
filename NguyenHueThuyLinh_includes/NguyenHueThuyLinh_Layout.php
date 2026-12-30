<?php require_once __DIR__ . '/NguyenHueThuyLinh_DangNhapCookie.php'; ?>
<?php
$trangSanPham = basename($_SERVER['SCRIPT_NAME']);
$danhSachSanPham = in_array($trangSanPham, ['NguyenHueThuyLinh_index.php', 'NguyenHueThuyLinh_sachtheochude.php', 'NguyenHueThuyLinh_sachtheonxb.php'], true);
$capNhatSanPham = $danhSachSanPham || in_array($trangSanPham, ['NguyenHueThuyLinh_Search.php', 'NguyenHueThuyLinh_SearchPhanTrang.php', 'NguyenHueThuyLinh_Chitietsach.php'], true);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" name="viewport" content="width=device-width, initial-scale=1">
<title>Nguyễn Huệ Thùy Linh <?php echo $tittle ?>  </title>


<!-- Latest compiled and minified CSS -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<!-- jQuery library -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<!-- Latest compiled JavaScript -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>




<style type="text/css">
.imgbook{
	transition:all 1s ease-in;
	width:400px;
}
.imgbook:hover{
	transform:scale(0.9);
	cursor:pointer;
}
.imgsachbannhieu{
	width:100px;
}
</style>

<?php require_once 'NguyenHueThuyLinh_dbConnect.php'; ?>

</head>
<body>

    <?php include "NguyenHueThuyLinh_header.php" ?>

    <?php include "NguyenHueThuyLinh_Slider.php" ?>

<div class="container">
  <div class="row">
    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" data-live-products="categories">

      <?php include "NguyenHueThuyLinh_ChuDe.php" ?>
      <br>
      <?php include "NguyenHueThuyLinh_NhaXuatBan.php" ?>

    </div>
    <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12">

      <?php if (empty($_SERVER['HTTP_X_PRODUCTS_REFRESH']) && !empty($_SESSION['thongbao'])) { echo '<div class="alert alert-success text-center">' . $_SESSION['thongbao'] . '</div>'; unset($_SESSION['thongbao']); } ?>
      <?php if ($danhSachSanPham): ?><div data-live-products="catalog"><?php endif; ?>
      <?php echo $content; ?>
      <?php if ($danhSachSanPham): ?></div><?php endif; ?>

    </div>
    <hr>
  </div>
</div>

<?php include "NguyenHueThuyLinh_BanNhieu.php" ?>
<?php include "NguyenHueThuyLinh_footer.php" ?>

<?php if ($capNhatSanPham): ?>
<script src="js/products-live.js" defer></script>
<?php endif; ?>
</body>
</html>
