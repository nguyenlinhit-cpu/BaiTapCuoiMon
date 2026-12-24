-- LAB 02_b - Nguyễn Huệ Thùy Linh
-- Dữ liệu mẫu SachOnline cho PostgreSQL.
-- Chạy SAU NguyenHueThuyLinh_SachOnline.sql, khi đang kết nối tới nguyenhuethuylinh_sachonline.
\set ON_ERROR_STOP on
BEGIN;
SET client_encoding = 'UTF8';

DELETE FROM vietsach;

INSERT INTO chude (macd, tenchude) VALUES (1, 'Ngoại ngữ')
ON CONFLICT (macd) DO UPDATE SET tenchude = EXCLUDED.tenchude;
INSERT INTO chude (macd, tenchude) VALUES (2, 'Công nghệ thông tin')
ON CONFLICT (macd) DO UPDATE SET tenchude = EXCLUDED.tenchude;
INSERT INTO chude (macd, tenchude) VALUES (3, 'Luật')
ON CONFLICT (macd) DO UPDATE SET tenchude = EXCLUDED.tenchude;
INSERT INTO chude (macd, tenchude) VALUES (4, 'Văn học')
ON CONFLICT (macd) DO UPDATE SET tenchude = EXCLUDED.tenchude;
INSERT INTO chude (macd, tenchude) VALUES (5, 'Khoa học kỹ thuật')
ON CONFLICT (macd) DO UPDATE SET tenchude = EXCLUDED.tenchude;
INSERT INTO chude (macd, tenchude) VALUES (6, 'Nông nghiệp')
ON CONFLICT (macd) DO UPDATE SET tenchude = EXCLUDED.tenchude;
INSERT INTO chude (macd, tenchude) VALUES (7, 'Triết học-Chính trị')
ON CONFLICT (macd) DO UPDATE SET tenchude = EXCLUDED.tenchude;
INSERT INTO chude (macd, tenchude) VALUES (8, 'Lịch sử, địa lý')
ON CONFLICT (macd) DO UPDATE SET tenchude = EXCLUDED.tenchude;
INSERT INTO chude (macd, tenchude) VALUES (9, 'Kinh tế')
ON CONFLICT (macd) DO UPDATE SET tenchude = EXCLUDED.tenchude;
INSERT INTO chude (macd, tenchude) VALUES (10, 'Sách giáo khoa')
ON CONFLICT (macd) DO UPDATE SET tenchude = EXCLUDED.tenchude;
INSERT INTO chude (macd, tenchude) VALUES (11, 'Nghệ thuật sống')
ON CONFLICT (macd) DO UPDATE SET tenchude = EXCLUDED.tenchude;

INSERT INTO nhaxuatban (manxb, tennxb, diachi, dienthoai) VALUES (1, 'Nhà xuất bản Trẻ', '124 Nguyễn Văn Cừ Q.1 Tp.HCM', '19001560')
ON CONFLICT (manxb) DO UPDATE SET tennxb = EXCLUDED.tennxb, diachi = EXCLUDED.diachi, dienthoai = EXCLUDED.dienthoai;
INSERT INTO nhaxuatban (manxb, tennxb, diachi, dienthoai) VALUES (2, 'NXB Thống kê', 'Đồng Nai', '19001511')
ON CONFLICT (manxb) DO UPDATE SET tennxb = EXCLUDED.tennxb, diachi = EXCLUDED.diachi, dienthoai = EXCLUDED.dienthoai;
INSERT INTO nhaxuatban (manxb, tennxb, diachi, dienthoai) VALUES (3, 'Kim đồng', 'Tp.HCM', '19001570')
ON CONFLICT (manxb) DO UPDATE SET tennxb = EXCLUDED.tennxb, diachi = EXCLUDED.diachi, dienthoai = EXCLUDED.dienthoai;
INSERT INTO nhaxuatban (manxb, tennxb, diachi, dienthoai) VALUES (4, 'Đại học quốc gia', 'Tp.HCM', '0908419981')
ON CONFLICT (manxb) DO UPDATE SET tennxb = EXCLUDED.tennxb, diachi = EXCLUDED.diachi, dienthoai = EXCLUDED.dienthoai;
INSERT INTO nhaxuatban (manxb, tennxb, diachi, dienthoai) VALUES (5, 'Văn hóa nghệ thuật', 'Đà Nẵng', '0903118833')
ON CONFLICT (manxb) DO UPDATE SET tennxb = EXCLUDED.tennxb, diachi = EXCLUDED.diachi, dienthoai = EXCLUDED.dienthoai;
INSERT INTO nhaxuatban (manxb, tennxb, diachi, dienthoai) VALUES (6, 'Văn hóa', 'Bình Dương', '0913336677')
ON CONFLICT (manxb) DO UPDATE SET tennxb = EXCLUDED.tennxb, diachi = EXCLUDED.diachi, dienthoai = EXCLUDED.dienthoai;
INSERT INTO nhaxuatban (manxb, tennxb, diachi, dienthoai) VALUES (7, 'Lao động - Xã hội', 'Tp.HCM', '0989888888')
ON CONFLICT (manxb) DO UPDATE SET tennxb = EXCLUDED.tennxb, diachi = EXCLUDED.diachi, dienthoai = EXCLUDED.dienthoai;
INSERT INTO nhaxuatban (manxb, tennxb, diachi, dienthoai) VALUES (8, 'Khoa Học & Kỹ Thuật', 'Hà Nội', '8351056')
ON CONFLICT (manxb) DO UPDATE SET tennxb = EXCLUDED.tennxb, diachi = EXCLUDED.diachi, dienthoai = EXCLUDED.dienthoai;

INSERT INTO sach (masach, tensach, giaban, mota, anhbia, macd, manxb, ngaycapnhat, soluongban) VALUES (1, 'Giáo trình Tin học cơ bản', 26000, 'Nội dung của cuốn: Tin Học Cơ Bản Windows XP gồm có 7 chương:
Chương 1: Một số vấn đề cơ bản.     
Chương 2: Sử dụng nhanh thanh công cụ và thanh thực đơn trong My Computer và Windows Explorer.    
Chương 3: Các thao tác trong windows XP. 
Chương 4: Các thiết lập trong Windows XP. 
Chương 5: Bảo trì máy tính. 
Chương 6: Các phím tắt 
Chương 7: Hỏi và đáp các thắc mắc.
Xin trân trọng giới thiệu cuốn sách cùng bạn', 'THCB.jpg', 7, 1, '2021-04-12', 120),

(2, 'Giáo trình Tin học văn phòng', 12000, 'Cuốn sách này gồm 3 phần sau:
Phần 1: Xử lý văn bản trong Microsoft Office Word 2007. 
Phần 2: Xử lý bảng tính trong Microsoft Office Excel 2007. 
Phần 3: Quản lý cơ sở dữ liệu trong Microsoft Office Access 2007.
Xin trân trọng giới thiệu cùng các bạn.', 'TH004.jpg', 3, 2, '2020-04-12', 25),

(3, 'Lập Trình Cơ Sở Dữ Liệu Với Visual Basic 2005 Và ADO.NET 2.0', 11500, 'Cuốn sách "Lập Trình Cơ Sở Dữ Liệu Với Visual Basic 2005 Và ADO.NET 2.0" này giới thiệu các nội dung sau:
Chương 1: Căn bản về cơ sở dữ liệu.
Chương 2: Các bộ kết nối và tương tác dữ liệu.
Chương 3: Bộ chứa dữ liệu DataSet.
Chương 4: Bộ điều hợp dữ liệu DataAdapter.
Chương 5: Sử dụng các điều khiển ràng buộc dữ liệu.
Chương 6: Tạo báo cáo với Crystal Report.
Chương 7: ADO.NET và XML.
Xin trân trọng giới thiệu cùng các bạn.', 'Gt_Thcb.jpg', 7, 3, '2021-04-20', 23),

(4, 'Visual Basic 2005 Tập 3, Quyển 2: Lập Trình Web', 20000, '"Visual Basic 2005 Tập 3, Quyển 2: Lập Trình Web Với Cơ Sở Dữ Liệu" sẽ cung cấp kỹ thuật và hướng dẫn bạn:
Tự học xây dựng ứng dụng Web quản lý CSDL toàn diện với ADO.NET 2.0 và ASP.NET. 
Khai thác các đối tượng và nguồn dữ liệu dành cho WebForm. 
Sử dụng các điều khiển dữ liệu đặc thù dành riêng cho ASP.NET và Web. 
Làm quen với những khái niệm xử lý dữ liệu hoàn toàn mới. 
Ràng buộc dữ liệu với các thành phần giao diện Web Forms. 
Thiết kế ứng dụng Web "Quản lý CD Shop" trực quan và thực tế. 
Cung cấp một kiến thức hoàn chỉnh về Web cho các bạn yêu thích ngôn ngữ Visual Basic và .NET Framework.
Sách có kèm theo CD-ROM bài tập.
Xin trân trọng giới thiệu cùng các bạn.', 'LTWeb2005.jpg', 8, 4, '2019-05-12', 240),

(5, 'Giáo trình Tin học quản lý 1', 21000, 'Mạng Máy Tính Và Hệ Thống Bảo Mật gồm 7 chương:
Chương I: Tổng quan về công nghệ mạng máy tính và mạng cục bộ.
Chương II: Các thiết bị mạng thông dụng và các chuẩn kết nối vật lý.
Chương III: TCP/IP và mạng Internet.
Chương IV: Hệ điều hành mạng đặc điểm của hệ điều hành mạng.
Chương V: Một số vấn đề an toàn và bảo mật thông tin trên mạng máy tính.
Chương VI: Giới thiệu hệ điều hành Windows NT.
Chương VII: Giới thiệu hệ điều hành UNIX.
Trân trọng giới thiệu.', 'TH001.jpg', 3, 1, '2021-04-10', 16),

(6, 'Giáo trình Tin học quản lý 2', 21000, 'Mục đích của bộ sách này giúp bạn trở nên thành thạo cơ sở dữ liệu (CSDL) Oracle9i, đề cập đến tất cả những kiến thức cần thiết từ mô hình dữ liệu, quản trị CSDL, sao lưu phục hồi, mạng và xử lý sự cố cũng như hiệu chỉnh hiệu suất thực thi..., với sự kết hợp lý thuyết và thực hành về điều mà Nhà quản trị CSDL Oracle9i cần biết để sử dụng CSDL Oracle9i một cách hiệu quả từ chính bộ sách này.
Bộ sách được chia làm 2 tập, tập 1 đề cập các kiến thức cơ bản về CSDL, mô hình dữ liệu. Bạn sẽ được biết về hệ quản trị CSDL Oracle9i, tạo CSDL, kết nối và quản lý người dùng. Tập 2 hướng dẫn bạn cách nạp, sao lưu và phục hồi dữ liệu, quản lý hoạt động CSDL Oracle9i, thực hiện hiệu chỉnh hiệu suất thực thi và xử lý sự cố cho CSDL.
Xin trân trọng giới thiệu Tập 1 cùng các bạn.', '130499.jpg', 10, 5, '2020-10-12', 65),

(7, 'Giáo trình SQL Server', 18000, 'Hệ quản trị cơ sở dữ liệu SQL Server 2003 Test thu', 'Gt_Thcb.jpg', 3, 6, '2003-04-12', 5),

(8, 'Phong Cách Quản Lý Kinh Doanh Hiện Đại', 61000, 'Cuốn sách này không đi vào chi tiết những chủ đề quản lý cổ điển đã được nhắc đến trong nhiều cuốn sách khác như tổ chức cuộc họp, cung cấp số liệu, quản lý thời gian. Mục đích của cuốn sách này là mang lại cho bạn "nhiều hơn", một giá trị gia tăng so với những gì bạn đã biết và đã áp dụng, và giúp bạn tối ưu hóa việc quản lý chuyên môn và quản lý nhân sự.
Nội dung sách bao gồm 9 chương:
Chương 1: Bốn cách nhìn quản lý theo sắc màu.
Chương 2: Quản lý các sắc màu của một cộng tác viên.
Chương 3: Quản lý nhóm theo màu sắc.
Chương 4: Quyết định cách thích hợp dựa vào bản thân, người khác và hoàn cảnh.
Chương 5: Phát triển hiệu quả tối ưu theo sắc màu.
Chương 6: Hiểu rõ những sai lệch trong cách quản lý của mình.
Chương 7: Nền tảng cơ sở của hệ thống Success Insights: Bốn màu với tám kiểu.
Chương 8: Nhận biết và quản lý tám kiểu cộng tác viên.
Chương 9: Cải thiện người quản lý.
Xin trân trọng giới thiệu.', 'KT0002.jpg', 9, 8, '2021-01-10', 5),

(10, 'Cán Bộ Quản Lý Trong Sản Xuất Công Nghiệp', 25000, 'Cuốn sách này gồm những nội dung chính sau:...
- Nội dung và tính chất của những công việc mà cán bộ quản lý sản xuất công nghiệp phải đảm nhiệm, hoàn thành.
- Kinh nghiệm đào tạo và đánh giá cán bộ quản lý kinh doanh ở Nhật.
Phần 2: Thực trạng và một số giải pháp nhằm nâng cao chất lượng đội ngũ cán bộ quản lý sản xuất công nghiệp Việt Nam
- Thực trạng cán bộ quản lý doanh nghiệp công nghiệp của Việt Nam
- Tiêu chuẩn hóa cán bộ quản lý sản xuất công nghiệp Việt Nam
- Đổi mới căn bản nội dung và phương pháp đào tạo cán bộ quản lý sản xuất công nghiệp Việt Nam
Xin trân trọng giới thiệu. 
', 'KT0001.jpg', 5, 6, '2018-04-12', 89),

(11, 'Tư Duy Chiến Lược (Quản Lý - Tại Sao? Thế Nào?)', 18000, 'Khả năng hoạch định dài hạn đồng thời tối ưu hóa tình hình hoạt động ngắn hạn là một yêu cầu bắt buộc phải có đối với các nhà quản lý. Tư Duy Chiến Lược sẽ giúp bạn vạch ra con đường đến thành công đồng thời giúp hình thành các kỹ năng phân tích và hoạch định theo nhóm...', 'KT0001.jpg', 11, 3, '2000-09-29', 8),

(12, 'Quản Lý Dự Án (Quản Lý - Tại Sao? Thế Nào?) ', 61000, 'Để thành công trong môi trường kinh doanh cạnh tranh hiện nay, các giám đốc dự án phải đạt được kết quả trong phạm thời gian và ngân sách đưa ra...', 'KT0001.jpg', 4, 8, '2020-12-02', 4),

(13, 'Điều Chỉnh Một Số Chính Sách Kinh Tế Ở Trung Quốc (Giai Đoạn 1992 - 2010)', 21000, 'Cuốn sách này tập trung vào một số nội dung chính sau đây: Tìm hiểu về những nhân tố đòi hỏi Trung Quốc phải điều chỉnh chính sách kinh tế...', 'KT0001.jpg', 1, 7, '2021-02-04', 19),

(14, '30 phút mỗi ngày để luyện kỹ năng viết câu tiếng Anh', 85000, '30 phút mỗi ngày để luyện kỹ năng viết câu tiếng Anh là một cuốn sách bài tập dành cho những học sinh/sinh viên nghiêm túc quan tâm đến tầm quan trọng của việc nâng cao những yếu tố kỹ thuật cho kỹ năng viết của mình...', 'TiengAnh01.jpg', 2, 1, '2016-10-02', 7),

(15, 'Tin Học Ứng Dụng: Thành Thạo Oracle 9i - Quản Trị Cơ Sở Dữ Liệu (Tập 1)', 21000, 'Mục đích của bộ sách này giúp bạn trở nên thành thạo cơ sở dữ liệu (CSDL) Oracle9i, đề cập đến tất cả những kiến thức cần thiết từ mô hình dữ liệu, quản trị CSDL, sao lưu phục hồi, mạng và xử lý sự cố cũng như hiệu chỉnh hiệu suất thực thi...', 'TH001.jpg', 1, 2, '2019-12-04', 28),

(16, 'Mạng Máy Tính Và Hệ Thống Bảo Mật', 23000, 'Mạng Máy Tính Và Hệ Thống Bảo Mật gồm 7 chương:
Chương I: Tổng quan về công nghệ mạng máy tính và mạng cục bộ.
Chương II: Các thiết bị mạng thông dụng và các chuẩn kết nối vật lý.
Chương III: TCP/IP và mạng Internet.
Chương IV: Hệ điều hành mạng đặc điểm của hệ điều hành mạng.
Chương V: Một số vấn đề an toàn và bảo mật thông tin trên mạng máy tính.
Chương VI: Giới thiệu hệ điều hành Windows NT.
Chương VII: Giới thiệu hệ điều hành UNIX.
Trân trọng giới thiệu.', 'TH001.jpg', 4, 1, '2020-04-29', 4),

(17, 'Thủ Thuật Lập Trình Visual Basic 6', 18000, 'Mục Lục:
Chương 1: Multimedia.
Chương 2: String.
Chương 3: Form.
Chương 4:Windows Control.
Chương 5: Common Control.
Chương 6: System.
Chương 7: Disk - File.
Chương 8: Graphics.
Chương 9: Internet.
Chương 10: Microsoft Office.
Chương 11: Database.
Chương 12: Clipboard.
Chương 13: Các vấn đề khác.
Phụ lục A: Giới thiệu một số ActiveX Control.
Phụ lục B: Một số tiện ích hỗ trợ lập trình Win32 API.
Phụ lục C: Một số vấn đề về đóng gói phần mềm.
Phụ lục D: Giới thiệu một số Website về Visual Basic.
Trân trọng giới thiệu.', 'TH001.jpg', 6, 7, '2020-07-29', 5),

(18, 'Lập Trình Mạng Trên Windows (Ấn bản dành cho sinh viên)', 16800, 'Chào mừng đến với "Lập Trình Mạng Trên Windows (Ấn bản dành cho sinh viên)". Quyển sách này sẽ hướng dẫn bạn sử dụng một cách hiệu quả bao gồm một số lượng lớn và đa dạng các hàm mạng sẵn có trong Windows 95, Windows 98, Windows NT 4, Windows CE, và Windows 2000/XP/. NET. Sách được chủ định viết dành cho những lập trình viên từ trung cấp đến cao cấp, tuy nhiên những lập trình viên mới bắt đầu tìm hiểu lập trình mạng cũng sẽ nhận thấy đây là một quyển sách không thể thiếu cho các bước xây dựng ứng dụng mạng sau này.', 'TH001.jpg', 5, 5, '2020-03-29', 8),


(19, 'Căn Bản Về Photoshop CS Tinh Chỉnh Và Xử Lý Màu', 25000, '"Căn Bản Về Photoshop CS Tinh Chỉnh Và Xử Lý Màu" gồm 12 chương:
Chương 1: Những điểm cơ bản.
Chương 2: Màu Photoshop.
Chương 3: Các tác vụ xử lý ảnh căn bản.
Chương 4: Các điểm cơ bản về pixel.
Chương 5: Các điểm cơ bản về lớp.
Chương 6: Làm việc với các công cụ chọn.
Chương 7: Ghép ảnh.
Chương 8: Làm việc với các palette History.
Chương 9: Các kỹ thuật điều chỉnh hình ảnh.
Chương 10: Chọn các màu.
Chương 11: Tô màu lại.
Chương 12: Làm việc với các công cụ tô vẽ.
Xin trân trọng giới thiệu.', 'TH002.jpg', 1, 6, '2019-07-23', 56),

(20, 'Hướng Dẫn Sử Dụng Norton AntiVirus 2004 (Hướng dẫn bằng hình)', 16800, '"Hướng Dẫn Sử Dụng Norton AntiVirus 2004 (Hướng dẫn bằng hình)" bao gồm 6 phần, 23 chương:
Phần I: Bắt đầu với Norton AntiVirus 2004.
Chương 1: Bắt đầu với Norton AntiVirus 2004.
Chương 2: Cài đặt Norton System Works Professional.
Chương 3: Các điểm cơ bản về Norton AntiVirus 2004.
Chương 4: Các tùy chọn trong Norton SystemWorks.
Chương 5: Cải tiến sự trình duyệt Web và phục hồi đĩa cứng.
Chương 6: Duy trì tính bảo mật password và cập nhật với LiveUpdate.
Phần II: Làm việc với Norton AntiVirus 2004.
Chương 7: Bảo vệ đĩa, file và dữ liệu để tránh bị nhiễm Virus.
Chương 8: Những điều cần làm nếu phát hiện virus.', 'TH002.jpg', 5, 7, '2020-07-29', 4),

(21, 'Tin Học Văn Phòng - Microsoft Word 2000 (Tái Bản Lần Thứ Nhất)', 15600, '', 'TH002.jpg', 2, 8, '2020-02-23', 6),

(22, 'Adobe Photoshop 6.0 và ImageReady 3.0', 21000, 'Cuốn sách Adobe Photoshop 6.0 và ImageReady 3.0 này sẽ giúp bạn tìm hiểu những tính năng tuyệt vời của phiên bản 6.0, nó cũng là con đường ngắn nhất cho những người mới sử dụng Photoshop lần đầu. Với bạn đọc đã sử dụng cuốn sách "Adobe Photoshop 5.5 và ImageReady 2.0" do MK.PUB biên soạn trước đây, cuốn sách này là một cách cập nhật nhanh chóng nhất.
Adobe Photoshop 6.0 và ImageReady 3.0 gồm hai phần chính, đan xen nhau: 

Adobe Photoshop 6.0: trình bày các kỹ thuật xử lý ảnh cao cấp, các tính năng mới, giúp bạn tạo được các ảnh đẹp, rõ nét và mang tính mỹ thuật cao, hỗ trợ đắc lực cho các chương trình dàn trang và tách màu điện tử. Đặc biệt trong phiên bản này, để đáp ứng cho mong mỏi từ lâu của người dùng, các hình thể vector bắt đầu được đưa vào sử dụng trong môi trường Photoshop.', 'TH002.jpg', 5, 5, '2020-02-20', 8),

(23, 'Hướng Dẫn Tự Học Photoshop CS (Photoshop 8.0)', 25000, '', 'TH003.jpg', 8, 4, '2019-07-29', 9),

(24, 'Tin Học Văn Phòng - Microsoft Excel 2000 (Tái Bản Lần Thứ Nhất)', 16800, 'Cuốn sách này gồm những nội dung chính sau:
Chương 1: Giới thiệu
Chương 2: Soạn thảo văn bản
Chương 3: Trình bày Font chữ
Chương 4: Trình bày Paragraph
Chương 5: Trình bày trang in
Chương 6: Bảng biểu - Table
Chương 7: Cột chữ - Column
Chương 8: Hình vẽ
Chương 9: Microsoft Equation
Chương 10: Trình bày văn bản nhanh
Chương 11: Bài tập mẫu
Xin trân trọng giới thiệu.', 'TH003.jpg', 6, 5, '2020-01-29', 1)
ON CONFLICT (masach) DO UPDATE SET tensach = EXCLUDED.tensach, giaban = EXCLUDED.giaban, mota = EXCLUDED.mota, anhbia = EXCLUDED.anhbia, macd = EXCLUDED.macd, manxb = EXCLUDED.manxb, ngaycapnhat = EXCLUDED.ngaycapnhat, soluongban = EXCLUDED.soluongban;

INSERT INTO tacgia (matg, tentg, diachi, dienthoai) VALUES (1, 'Phạm Công Anh', '197 Trần Hưng Đạo', '98877668')
ON CONFLICT (matg) DO UPDATE SET tentg = EXCLUDED.tentg, diachi = EXCLUDED.diachi, dienthoai = EXCLUDED.dienthoai;
INSERT INTO tacgia (matg, tentg, diachi, dienthoai) VALUES (2, 'Nguyễn Thế Giang', '179 Chánh hưng - F.4 - Q.8 Tp.HCM', '19001611')
ON CONFLICT (matg) DO UPDATE SET tentg = EXCLUDED.tentg, diachi = EXCLUDED.diachi, dienthoai = EXCLUDED.dienthoai;
INSERT INTO tacgia (matg, tentg, diachi, dienthoai) VALUES (3, 'Lê Việt Nhân', '45 Lý Thái Tổ-F2.Q.3 Tp.HCM', '19001570')
ON CONFLICT (matg) DO UPDATE SET tentg = EXCLUDED.tentg, diachi = EXCLUDED.diachi, dienthoai = EXCLUDED.dienthoai;
INSERT INTO tacgia (matg, tentg, diachi, dienthoai) VALUES (4, 'Hồng Phúc', '', '')
ON CONFLICT (matg) DO UPDATE SET tentg = EXCLUDED.tentg, diachi = EXCLUDED.diachi, dienthoai = EXCLUDED.dienthoai;
INSERT INTO tacgia (matg, tentg, diachi, dienthoai) VALUES (5, 'Ks.Phạm Quang Huy', '', '')
ON CONFLICT (matg) DO UPDATE SET tentg = EXCLUDED.tentg, diachi = EXCLUDED.diachi, dienthoai = EXCLUDED.dienthoai;
INSERT INTO tacgia (matg, tentg, diachi, dienthoai) VALUES (6, 'Nguyễn Bá Tiến', '', '')
ON CONFLICT (matg) DO UPDATE SET tentg = EXCLUDED.tentg, diachi = EXCLUDED.diachi, dienthoai = EXCLUDED.dienthoai;
INSERT INTO tacgia (matg, tentg, diachi, dienthoai) VALUES (7, 'Phạm Hữu Khang', '', '')
ON CONFLICT (matg) DO UPDATE SET tentg = EXCLUDED.tentg, diachi = EXCLUDED.diachi, dienthoai = EXCLUDED.dienthoai;
INSERT INTO tacgia (matg, tentg, diachi, dienthoai) VALUES (8, 'Nguyễn Minh Đức', NULL, NULL)
ON CONFLICT (matg) DO UPDATE SET tentg = EXCLUDED.tentg, diachi = EXCLUDED.diachi, dienthoai = EXCLUDED.dienthoai;
INSERT INTO tacgia (matg, tentg, diachi, dienthoai) VALUES (9, 'Trần Văn Lăng', NULL, NULL)
ON CONFLICT (matg) DO UPDATE SET tentg = EXCLUDED.tentg, diachi = EXCLUDED.diachi, dienthoai = EXCLUDED.dienthoai;
INSERT INTO tacgia (matg, tentg, diachi, dienthoai) VALUES (10, 'Quách Tuấn Ngọc', NULL, NULL)
ON CONFLICT (matg) DO UPDATE SET tentg = EXCLUDED.tentg, diachi = EXCLUDED.diachi, dienthoai = EXCLUDED.dienthoai;
INSERT INTO tacgia (matg, tentg, diachi, dienthoai) VALUES (11, 'Nguyễn Xuân Huy', NULL, NULL)
ON CONFLICT (matg) DO UPDATE SET tentg = EXCLUDED.tentg, diachi = EXCLUDED.diachi, dienthoai = EXCLUDED.dienthoai;
INSERT INTO tacgia (matg, tentg, diachi, dienthoai) VALUES (12, 'Đoàn Khắc Độ', NULL, NULL)
ON CONFLICT (matg) DO UPDATE SET tentg = EXCLUDED.tentg, diachi = EXCLUDED.diachi, dienthoai = EXCLUDED.dienthoai;
INSERT INTO tacgia (matg, tentg, diachi, dienthoai) VALUES (13, 'Nguyễn Tấn Tín', '179 Chánh Hưng F.4 Q.8 Tp.HCM', '8504122')
ON CONFLICT (matg) DO UPDATE SET tentg = EXCLUDED.tentg, diachi = EXCLUDED.diachi, dienthoai = EXCLUDED.dienthoai;
INSERT INTO tacgia (matg, tentg, diachi, dienthoai) VALUES (14, 'Phạm Phan Trung', '124 Bắc Hải P.6 Q.TB', '0918121188')
ON CONFLICT (matg) DO UPDATE SET tentg = EXCLUDED.tentg, diachi = EXCLUDED.diachi, dienthoai = EXCLUDED.dienthoai;
INSERT INTO tacgia (matg, tentg, diachi, dienthoai) VALUES (15, 'TS. Nguyễn Phương Liên', '', '')
ON CONFLICT (matg) DO UPDATE SET tentg = EXCLUDED.tentg, diachi = EXCLUDED.diachi, dienthoai = EXCLUDED.dienthoai;
INSERT INTO tacgia (matg, tentg, diachi, dienthoai) VALUES (16, 'BS. Vũ Thị Uyên Thanh', '', '')
ON CONFLICT (matg) DO UPDATE SET tentg = EXCLUDED.tentg, diachi = EXCLUDED.diachi, dienthoai = EXCLUDED.dienthoai;

INSERT INTO vietsach (masach, matg, vaitro, vitri) VALUES (1, 1, 'Tác giả', '');
INSERT INTO vietsach (masach, matg, vaitro, vitri) VALUES (1, 3, 'Đồng tác giả', '');
INSERT INTO vietsach (masach, matg, vaitro, vitri) VALUES (1, 4, 'Hiệu đính', '');
INSERT INTO vietsach (masach, matg, vaitro, vitri) VALUES (1, 10, 'Chủ biên', '');
INSERT INTO vietsach (masach, matg, vaitro, vitri) VALUES (2, 3, 'Tác giả', '');
INSERT INTO vietsach (masach, matg, vaitro, vitri) VALUES (2, 14, 'Đồng tác giả', '');
INSERT INTO vietsach (masach, matg, vaitro, vitri) VALUES (3, 5, 'Tác giả', '');
INSERT INTO vietsach (masach, matg, vaitro, vitri) VALUES (3, 6, 'Hiệu đính', '');
INSERT INTO vietsach (masach, matg, vaitro, vitri) VALUES (4, 5, 'Tác giả', '');
INSERT INTO vietsach (masach, matg, vaitro, vitri) VALUES (5, 6, 'Tác giả', '');
INSERT INTO vietsach (masach, matg, vaitro, vitri) VALUES (5, 12, 'Chủ biên', '');
INSERT INTO vietsach (masach, matg, vaitro, vitri) VALUES (6, 14, 'Sưu tầm và biên soạn', '');
INSERT INTO vietsach (masach, matg, vaitro, vitri) VALUES (7, 8, 'Tác giả', '');
INSERT INTO vietsach (masach, matg, vaitro, vitri) VALUES (8, 7, 'Tác giả', '');
INSERT INTO vietsach (masach, matg, vaitro, vitri) VALUES (10, 11, 'Tác giả', '');
INSERT INTO vietsach (masach, matg, vaitro, vitri) VALUES (11, 6, 'Tác giả', '');
INSERT INTO vietsach (masach, matg, vaitro, vitri) VALUES (12, 13, 'Tác giả', '');
INSERT INTO vietsach (masach, matg, vaitro, vitri) VALUES (13, 16, 'Tác giả', '');
INSERT INTO vietsach (masach, matg, vaitro, vitri) VALUES (14, 7, 'Tác giả', '');
INSERT INTO vietsach (masach, matg, vaitro, vitri) VALUES (15, 12, 'Tác giả', '');
INSERT INTO vietsach (masach, matg, vaitro, vitri) VALUES (16, 14, 'Tác giả', '');
INSERT INTO vietsach (masach, matg, vaitro, vitri) VALUES (17, 14, 'Chủ biên', '');
INSERT INTO vietsach (masach, matg, vaitro, vitri) VALUES (17, 15, 'Tác giả', '');
INSERT INTO vietsach (masach, matg, vaitro, vitri) VALUES (18, 15, 'Tác giả', '');
INSERT INTO vietsach (masach, matg, vaitro, vitri) VALUES (19, 5, 'Tác giả', '');
INSERT INTO vietsach (masach, matg, vaitro, vitri) VALUES (20, 8, 'Tác giả', '');
INSERT INTO vietsach (masach, matg, vaitro, vitri) VALUES (21, 13, 'Tác giả', '');
INSERT INTO vietsach (masach, matg, vaitro, vitri) VALUES (22, 10, 'Tác giả', '');
INSERT INTO vietsach (masach, matg, vaitro, vitri) VALUES (23, 11, 'Tác giả', '');
INSERT INTO vietsach (masach, matg, vaitro, vitri) VALUES (24, 2, 'Tác giả', '');

CREATE TABLE IF NOT EXISTS menu (
    id integer GENERATED BY DEFAULT AS IDENTITY PRIMARY KEY,
    menuname varchar(50),
    menulink varchar(100),
    parentid integer,
    ordernumber integer
);

INSERT INTO menu (id, menuname, menulink, parentid, ordernumber) VALUES
(1, 'TRANG CHỦ', '', NULL, 1),
(2, 'GIỚI THIỆU', 'gioi-thieu', NULL, 2),
(3, 'DANH MỤC', 'danh-muc', NULL, 3),
(6, 'Sách Ngoại ngữ', 'sach-theo-chu-de-1', 3, 1),
(7, 'Sách CNTT', 'sach-theo-chu-de-2', 3, 2),
(8, 'Tin học văn phòng', 'chi-tiet-sach-21', 7, 1),
(9, 'Tin học ứng dụng', 'chi-tiet-sach-15', 7, 2),
(4, 'LIÊN HỆ', 'lien-he', NULL, 4),
(5, 'TDMU Link tự do', 'https://tdmu.edu.vn', NULL, 5)
ON CONFLICT (id) DO NOTHING;

CREATE TABLE IF NOT EXISTS trangtin (
    matt integer GENERATED BY DEFAULT AS IDENTITY PRIMARY KEY,
    tentrang varchar(100) NOT NULL,
    noidung text,
    ngaytao timestamp,
    metatitle varchar(100)
);

INSERT INTO trangtin (matt, tentrang, noidung, ngaytao, metatitle) VALUES
(1, 'GIỚI THIỆU', 'Đây là nội dung trang giới thiệu', '2021-04-12 00:00:00', 'gioi-thieu'),
(2, 'LIÊN HỆ', 'Đây là nội dung trang liên hệ', '2022-04-10 00:00:00', 'lien-he')
ON CONFLICT (matt) DO NOTHING;

-- Cập nhật lại giá trị các cột identity.
SELECT setval('public.chude_macd_seq', (SELECT MAX(macd) FROM chude), true);
SELECT setval('public.nhaxuatban_manxb_seq', (SELECT MAX(manxb) FROM nhaxuatban), true);
SELECT setval('public.sach_masach_seq', (SELECT MAX(masach) FROM sach), true);
SELECT setval('public.tacgia_matg_seq', (SELECT MAX(matg) FROM tacgia), true);
SELECT setval('public.menu_id_seq', (SELECT MAX(id) FROM menu), true);
SELECT setval('public.trangtin_matt_seq', (SELECT MAX(matt) FROM trangtin), true);
COMMIT;
