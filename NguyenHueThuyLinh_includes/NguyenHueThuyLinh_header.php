<nav class="navbar navbar-inverse"> <!--navbar-fixed-top-->
  <div class="container"> 
    
    <!-- Brand and toggle get grouped for better mobile display -->
    <div class="navbar-header">
      <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar1" aria-expanded="false"> 
      	<span class="icon-bar"></span> 
        <span class="icon-bar"></span> 
        <span class="icon-bar"></span> 
      </button>  
      <a class="navbar-brand" href="#">SachOnline</a>
      </div>
    
    <!-- Collect the nav links, forms, and other content for toggling -->
    <div class="collapse navbar-collapse" id="navbar1">
      <ul class="nav navbar-nav">
        <li class="active"><a href="#">TRANG CHỦ</a> </li>
        <li><a href="#">GIỚI THIỆU</a> </li>
        <li><a href="NguyenHueThuyLinh_GuiMail.php">LIÊN HỆ</a> </li>
        <li><a href="NguyenHueThuyLinh_uploadfile.php">TẢI ẢNH</a></li>
        <li class="dropdown"> <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false" aria-haspopup="true">SÁCH THEO CHỦ ĐỀ<span class="caret"></span></a>
          <ul class="dropdown-menu">
            <li><a href="#">Tin học</a> </li>
            <li role="separator" class="divider"></li>
            <li><a href="#">Văn học Việt Nam </a> </li>
            <li role="separator" class="divider"></li>
            <li><a href="#">Nghệ thuật</a> </li>
           
          </ul>
        </li>
         <li class="dropdown"> <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false" aria-haspopup="true">SÁCH THEO NHÀ XUẤT BẢN<span class="caret"></span></a>
          <ul class="dropdown-menu">
            <li><a href="#">Kim đồng</a> </li>
            <li role="separator" class="divider"></li>
            <li><a href="#">Đại học Sư Phạm</a> </li>
            <li role="separator" class="divider"></li>
            <li><a href="#">Giáo dục</a> </li>
             <li role="separator" class="divider"></li>
            <li><a href="#">Thanh niên</a> </li>
           
          </ul>
        </li>
      </ul>
      <ul class="nav navbar-nav navbar-right">
        <li class="dropdown">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false" aria-haspopup="true">
            <?= htmlspecialchars($_SESSION['user']['hoten'] ?? 'Người dùng') ?> <span class="caret"></span>
          </a>
          <ul class="dropdown-menu">
            <?php if (isset($_SESSION['user'])): ?>
              <li><a href="NguyenHueThuyLinh_DangXuat.php"><span class="glyphicon glyphicon-log-out"></span> Đăng xuất</a></li>
            <?php else: ?>
              <li><a href="NguyenHueThuyLinh_DangKy.php"><span class="glyphicon glyphicon-user"></span> Đăng ký</a></li>
              <li role="separator" class="divider"></li>
              <li><a href="NguyenHueThuyLinh_DangNhap.php"><span class="glyphicon glyphicon-log-in"></span> Đăng nhập</a></li>
            <?php endif; ?>
          </ul>
        </li>
        <li><a href="NguyenHueThuyLinh_Giohang.php"><span class="glyphicon glyphicon-shopping-cart" aria-hidden="true"></span> Giỏ hàng (<?= array_sum(array_column(gioHangHienTai(), 'soluong')) ?>)</a></li>
      </ul>
      <form class="navbar-form navbar-right" role="search" action="NguyenHueThuyLinh_Search.php" method="GET">
        <?php $searchScope = filter_input(INPUT_GET, 'searchBy'); ?>
        <div class="form-group">
          <select name="searchBy" class="form-control" aria-label="Tìm theo">
            <option value="">Tất cả</option>
            <option value="tenSach" <?= $searchScope === 'tenSach' ? 'selected' : '' ?>>Tên sách</option>
            <option value="nhaXuatBan" <?= $searchScope === 'nhaXuatBan' ? 'selected' : '' ?>>Nhà xuất bản</option>
            <option value="chuDe" <?= $searchScope === 'chuDe' ? 'selected' : '' ?>>Chủ đề</option>
            <option value="moTa" <?= $searchScope === 'moTa' ? 'selected' : '' ?>>Mô tả</option>
          </select>
        </div>
        <div class="form-group">
          <input type="text" name="strSearch" class="form-control" placeholder="Tìm kiếm" aria-label="Tìm sách" value="<?php echo htmlspecialchars(filter_input(INPUT_GET, 'strSearch') ?? ''); ?>">
        </div>
        <button type="submit" class="btn btn-default">Tìm</button>
      </form>
      
    </div>
    <!-- /.navbar-collapse --> 
  </div>
  <!-- /.container--> 
</nav>