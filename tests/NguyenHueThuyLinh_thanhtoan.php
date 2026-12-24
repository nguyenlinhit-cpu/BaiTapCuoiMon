<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../NguyenHueThuyLinh_includes/NguyenHueThuyLinh_ThanhToan.php';

putenv('PAYMENT_MODE=sandbox');
putenv('PAYMENT_BASE_URL=http://127.0.0.1:8001');
putenv('MOMO_PARTNER_CODE=merchant');
putenv('MOMO_ACCESS_KEY=access');
putenv('MOMO_SECRET_KEY=secret');
putenv('ZALOPAY_APP_ID=100');
putenv('ZALOPAY_KEY1=key1');
putenv('ZALOPAY_KEY2=key2');

$ma = '261217_abcdef123456abcdef123456';
$don = ['madonhang' => 18, 'makh' => 2, 'phuongthucthanhtoan' => 'momo',
    'mayeucauthanhtoan' => $ma, 'thoigianthanhtoan' => '1797480000000', 'sotien' => '50000'];
$momo = cauHinhCongThanhToan('momo');
$yeuCau = taoYeuCauThanhToan($don, $momo);
$redirect = 'http://127.0.0.1:8001/NguyenHueThuyLinh_thanhtoan.php?don=18&kiemtra=1';
$callback = 'http://127.0.0.1:8001/thongbaoNguyenHueThuyLinh_NguyenHueThuyLinh_NguyenHueThuyLinh_thanhtoan.php?cong=momo';
$chuoiKy = "accessKey=access&amount=50000&extraData=&ipnUrl=$callback&orderId=$ma&orderInfo=SachOnline - Đơn hàng 18"
    . "&partnerCode=merchant&redirectUrl=$redirect&requestId=$ma&requestType=captureWallet";
assert($yeuCau['signature'] === hash_hmac('sha256', $chuoiKy, 'secret'));
assert(loiPhuongThucThanhToan('momo', 999) !== '' && loiPhuongThucThanhToan('momo', 1000) === '');
assert(loiPhuongThucThanhToan('cod', 11) === '' && loiPhuongThucThanhToan('invalid', 50000) !== '');
putenv('BANK_NAME');
putenv('BANK_ACCOUNT');
putenv('BANK_ACCOUNT_NAME');
assert(loiPhuongThucThanhToan('bank', 1000) === '');
assert(lienKetViHopLe('momo', 'https://test-payment.momo.vn/pay?id=18'));
assert(!lienKetViHopLe('momo', 'https://test-payment.momo.vn.other.invalid/pay'));
assert(!lienKetViHopLe('momo', 'https://user@test-payment.momo.vn/pay'));
$lienKetMoMo = 'https://test-payment.momo.vn/pay?id=18';
assert(duLieuQrThanhToan('momo', 'momo://?sid=ma-giao-dich', $lienKetMoMo) === 'momo://?sid=ma-giao-dich');
assert(duLieuQrThanhToan('momo', 'https://other.invalid/pay', $lienKetMoMo) === $lienKetMoMo);
assert(duLieuQrThanhToan('momo', str_repeat('x', 2301), $lienKetMoMo) === $lienKetMoMo);
assert(duLieuQrThanhToan('zalopay', null, 'https://sbgateway.zalopay.vn/openinapp?order=18')
    === 'https://sbgateway.zalopay.vn/openinapp?order=18');
assert(duLieuQrThanhToan('cod', null, $lienKetMoMo) === null);

$nganHang = ['bin' => '970407', 'soTaiKhoan' => '19036688889999'];
$vietQr = duLieuVietQr($nganHang, 2500000, 'HD0012');
assert($vietQr === '00020101021238580010A000000727012800069704070114190366888899990208QRIBFTTA5303704540725000005802VN62100806HD00126304A938');
assert(duLieuVietQr(['soTaiKhoan' => '00123456789'], 1000, 'SACHONLINE 32') === null);
assert(str_contains(duLieuVietQr(['bin' => '970407', 'soTaiKhoan' => '00123456789'], 1000, 'SACHONLINE 32'), '011100123456789'));
assert(duLieuVietQr($nganHang, 500000000, 'SACHONLINE 32') === null);

$ipn = $yeuCau + ['message' => 'ok', 'orderType' => 'momo_wallet', 'payType' => 'qr',
    'responseTime' => 1797480500000, 'resultCode' => 0, 'transId' => 199];
$chuoiKy = "accessKey=access&amount=50000&extraData=&message=ok&orderId=$ma&orderInfo=SachOnline - Đơn hàng 18"
    . "&orderType=momo_wallet&partnerCode=merchant&payType=qr&requestId=$ma&responseTime=1797480500000&resultCode=0&transId=199";
$ipn['signature'] = hash_hmac('sha256', $chuoiKy, 'secret');
assert(docThongBaoThanhToan('momo', $momo, $ipn) === [$ma, 50000, 199]);
$ipn['amount'] = 1;
assert(docThongBaoThanhToan('momo', $momo, $ipn) === null);

$don['phuongthucthanhtoan'] = 'zalopay';
$zaloPay = cauHinhCongThanhToan('zalopay');
$yeuCau = taoYeuCauThanhToan($don, $zaloPay);
assert($yeuCau['mac'] === hash_hmac('sha256', "100|$ma|khach2|50000|1797480000000|{$yeuCau['embed_data']}|[]", 'key1'));
$thongBao = ['type' => 1, 'data' => json_encode(['app_id' => 100, 'app_trans_id' => $ma, 'amount' => 50000, 'zp_trans_id' => 201])];
$thongBao['mac'] = hash_hmac('sha256', $thongBao['data'], 'key2');
assert(docThongBaoThanhToan('zalopay', $zaloPay, $thongBao) === [$ma, 50000, 201]);
$thongBao['mac'] = 'fake';
assert(docThongBaoThanhToan('zalopay', $zaloPay, $thongBao) === null);

putenv('PAYMENT_MODE=production');
assert(cauHinhCongThanhToan('momo') === []);
assert(loiPhuongThucThanhToan('bank', 1000) !== '');

$maDon = 32;
$qrChuyenKhoan = 'SACHONLINE DEMO DON 32 - KHONG CHUYEN TIEN';
$soTienHienThi = '1.000';
$noiDungChuyenKhoan = 'SACHONLINE 32';
$coChiTiet = true;
$daBaoChuyenTien = true;
$daBaoChuyenTienThat = false;
$mauVietQr = __DIR__ . '/../NguyenHueThuyLinh_includes/NguyenHueThuyLinh_VietQr.php';
ob_start();
require $mauVietQr;
$minhHoa = ob_get_clean();
assert(str_contains($minhHoa, '<h1>Thanh toán thành công</h1>') && str_contains($minhHoa, 'Giao dịch minh họa'));

$daBaoChuyenTienThat = true;
ob_start();
require $mauVietQr;
$choDoiSoat = ob_get_clean();
assert(str_contains($choDoiSoat, 'Đơn hàng đang chờ cửa hàng đối soát.'));
assert(!str_contains($choDoiSoat, '<h1>Thanh toán thành công</h1>'));
