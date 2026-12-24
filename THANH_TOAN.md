# Cấu hình thanh toán

Với cơ sở dữ liệu đã có, chạy `NguyenHueThuyLinh_ThanhToan.sql` trên cơ sở dữ liệu của SachOnline. File tạo cơ sở dữ liệu mới đã gọi bản cập nhật này.

Trong pgAdmin, làm mới **Schemas → public → Views** rồi mở `dondathang_daydu`. Mỗi dòng gồm thông tin người nhận, phương thức và trạng thái thanh toán, tổng số lượng và tổng tiền tính theo số lượng và đơn giá đã lưu trong `chitietdathang`.

Đặt các biến sau trong môi trường của tiến trình PHP, cùng nơi đặt `SMTP_PASSWORD`. Khởi động lại PHP sau khi đổi cấu hình.

| Phương thức | Biến môi trường |
| --- | --- |
| Tiền mặt khi nhận hàng | Có sẵn |
| Chuyển khoản | `BANK_NAME`, `BANK_ACCOUNT`, `BANK_ACCOUNT_NAME`. Thêm `BANK_BIN` để hiện VietQR. |
| MoMo | `MOMO_PARTNER_CODE`, `MOMO_ACCESS_KEY`, `MOMO_SECRET_KEY` |
| ZaloPay | `ZALOPAY_APP_ID`, `ZALOPAY_KEY1`, `ZALOPAY_KEY2` |
| Dùng chung cho hai ví | `PAYMENT_BASE_URL`, `PAYMENT_MODE` |

Đặt `PAYMENT_BASE_URL` bằng địa chỉ gốc của web, ví dụ `http://127.0.0.1:8001` khi thử trên máy. `PAYMENT_MODE` mặc định là `sandbox`. Giao dịch thử thành công được hiển thị riêng và để đơn ở trạng thái chưa thu tiền thật.

Nút **Thanh toán MoMo** hoặc **Thanh toán ZaloPay** trên đơn mở cổng của ví đã chọn. **Xem mã QR** mở trang tạo và quét mã trên SachOnline.

Để chạy bản thử trên máy, khởi động riêng cổng 8001 trong thư mục dự án. Lệnh này dùng cấu hình công khai từ [SDK Java của MoMo](https://github.com/momo-wallet/java/blob/master/src/main/resources/environment.properties) và [tài liệu ZaloPay Sandbox](https://developers.zalopay.vn/v2/start/).

```bash
php -S 127.0.0.1:8001 -d auto_prepend_file=NguyenHueThuyLinh_includes/NguyenHueThuyLinh_MoMoSandbox.php
```

Mở [SachOnline Sandbox](http://127.0.0.1:8001/). Sau khi đăng nhập, tạo đơn từ 1.000 VNĐ trở lên, chọn ví rồi bấm nút thanh toán trên đơn. Địa chỉ localhost dùng cho bước quay về trên máy đang chạy web.

Khi mở thanh toán thật, dùng khóa merchant thật, đặt `PAYMENT_MODE=production` và dùng địa chỉ HTTPS công khai cho `PAYMENT_BASE_URL`. Cổng thanh toán cần truy cập được `thongbaoNguyenHueThuyLinh_NguyenHueThuyLinh_NguyenHueThuyLinh_thanhtoan.php?cong=momo` hoặc `thongbaoNguyenHueThuyLinh_NguyenHueThuyLinh_NguyenHueThuyLinh_thanhtoan.php?cong=zalopay` tại địa chỉ đó. Trang thanh toán cũng có nút tra cứu khi thông báo đến chậm. Mỗi đơn sử dụng một mã giao dịch. Nếu liên kết hết hạn, hãy đối soát giao dịch cũ trước khi lập đơn thay thế.

Đối với chuyển khoản, trang thanh toán hiển thị số tiền và nội dung `SACHONLINE <mã đơn>`. Cửa hàng đối chiếu tiền đã nhận trong tài khoản ngân hàng rồi cập nhật trạng thái đơn. Tiền mặt cũng được xác nhận sau khi thu.

Nút **Tôi đã chuyển tiền** lưu thời điểm khách báo chuyển khoản vào cột `dondathang.baochuyenkhoanluc`. Đơn chờ đối soát cho đến khi cửa hàng xác nhận tiền đã vào tài khoản. Khi dùng QR minh họa, nút chỉ ghi nhận thao tác trong phiên thử nghiệm.

`BANK_BIN` là mã định danh NAPAS gồm sáu chữ số của ngân hàng nhận. Dùng mã BIN khớp với số tài khoản được cấu hình. Web tạo VietQR từ số tài khoản, số tiền và nội dung của từng đơn. Khi chưa có mã BIN phù hợp, trang hiển thị thông tin để khách chuyển khoản thủ công.

Khi chọn chuyển khoản, nút **Đặt hàng** lưu đơn rồi mở ngay trang QR. Trong môi trường thử nghiệm, trang này hiển thị QR minh họa nếu cửa hàng chưa cấu hình tài khoản nhận tiền. Khi chạy với `PAYMENT_MODE=production`, chuyển khoản chỉ được chọn sau khi cấu hình tài khoản nhận tiền.
