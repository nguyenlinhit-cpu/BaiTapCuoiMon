<?php
// Lấy ảnh slider có status = 1 (có ảnh), status = 0 thì không hiện
$kqSlider = @pg_query($conn, "SELECT HinhAnh, TieuDe FROM Slider WHERE Status = 1 ORDER BY ThuTu, MaSlider");
$dsSlider = $kqSlider ? pg_fetch_all($kqSlider) : [];
$kqSliderInterval = @pg_query($conn, 'SELECT thoigian_giay FROM slider_cauhinh WHERE id = 1');
$sliderInterval = $kqSliderInterval ? (int)pg_fetch_result($kqSliderInterval, 0, 0) : 3;
?>
<?php if ($dsSlider) { ?>
<div class="container">
    <div class="row">
      <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
        <!-- data-ride: tự chạy khi tải trang; data-interval: đổi ảnh sau 3 giây; data-pause: dừng khi rê chuột vào -->
        <div id="carousel1" class="carousel slide" data-ride="carousel" data-interval="<?php echo $sliderInterval * 1000; ?>" data-pause="hover">
          <ol class="carousel-indicators">
            <?php foreach ($dsSlider as $i => $s) { ?>
              <li data-target="#carousel1" data-slide-to="<?php echo $i; ?>" class="<?php if ($i == 0) echo 'active'; ?>"> </li>
            <?php } ?>
          </ol>
          <div class="carousel-inner">
            <?php foreach ($dsSlider as $i => $s) { ?>
              <div class="item <?php if ($i == 0) echo 'active'; ?>">
                <img class="img-responsive" src="Images/Slider/<?php echo htmlspecialchars(rawurlencode($s['hinhanh'])); ?>" alt="<?php echo htmlspecialchars($s['tieude'] ?? 'Quảng cáo'); ?>">
                <?php if ($s['tieude'] != '') { ?>
                  <div class="carousel-caption"> <?php echo htmlspecialchars($s['tieude']); ?> </div>
                <?php } ?>
              </div>
            <?php } ?>
          </div>
          <a class="left carousel-control" href="#carousel1" data-slide="prev"><span class="icon-prev"></span></a> <a class="right carousel-control" href="#carousel1" data-slide="next"><span class="icon-next"></span></a></div>
      </div>
</div>
    <hr>
  </div>
<?php } ?>
