<form action="NguyenHueThuyLinh_ThemVaoGioHang.php?id=<?= (int) $row['masach'] ?>" method="post">
    <input type="hidden" name="token" value="<?= tokenGioHang() ?>">
    <button type="submit" class="btn btn-primary">
        <span class="glyphicon glyphicon-shopping-cart" aria-hidden="true"></span> Add to Cart
    </button>
</form>
