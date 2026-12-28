-- Dữ liệu mẫu mở rộng cho SachOnline (PostgreSQL)
-- Chạy SAU toàn bộ các file tạo bảng và dữ liệu gốc (kể cả BinhLuan, Lab04, Lab05, ThanhToan).
-- An toàn khi chạy lại nhiều lần (idempotent).
\set ON_ERROR_STOP on

BEGIN;
SET client_encoding = 'UTF8';
SET search_path TO public;

-- 1. Chủ đề bổ sung (tổng 16 chủ đề)
INSERT INTO chude (macd, tenchude) VALUES
    (12, 'Tâm lý - Kỹ năng sống'),
    (13, 'Thiếu nhi'),
    (14, 'Y học - Sức khỏe'),
    (15, 'Kiến trúc - Mỹ thuật'),
    (16, 'Du lịch - Ẩm thực')
ON CONFLICT (macd) DO UPDATE SET tenchude = EXCLUDED.tenchude;

-- 2. Nhà xuất bản bổ sung (tổng 14 nhà xuất bản)
INSERT INTO nhaxuatban (manxb, tennxb, diachi, dienthoai) VALUES
    (9,  'NXB Thế Giới', '46 Trần Hưng Đạo, Hoàn Kiếm, Hà Nội', '02438253841'),
    (10, 'NXB Tổng Hợp TP.HCM', '62 Nguyễn Thị Minh Khai, Q.1, TP.HCM', '02838225340'),
    (11, 'NXB Phụ Nữ Việt Nam', '39 Hàng Chuối, Hai Bà Trưng, Hà Nội', '02439710717'),
    (12, 'NXB Chính Trị Quốc Gia', '6/86 Duy Tân, Cầu Giấy, Hà Nội', '02438221633'),
    (13, 'NXB Hội Nhà Văn', '65 Nguyễn Du, Hai Bà Trưng, Hà Nội', '02438222135'),
    (14, 'NXB Dân Trí', '9/26 Đỗ Quang, Cầu Giấy, Hà Nội', '02466860751')
ON CONFLICT (manxb) DO UPDATE SET tennxb = EXCLUDED.tennxb, diachi = EXCLUDED.diachi, dienthoai = EXCLUDED.dienthoai;

-- 3. Tác giả bổ sung (tổng 30 tác giả)
INSERT INTO tacgia (matg, tentg, diachi, tieusu, dienthoai) VALUES
    (17, 'Nguyễn Nhật Ánh', 'Q.3, TP.HCM', 'Nhà văn nổi tiếng với nhiều tác phẩm văn học tuổi thơ và thanh thiếu niên.', '0901234517'),
    (18, 'TS. Trần Minh Tuấn', 'Q.10, TP.HCM', 'Giảng viên ngành Khoa học máy tính, chuyên sâu về cơ sở dữ liệu và hệ thống phân tán.', '0901234518'),
    (19, 'PGS.TS. Lê Quang Huy', 'Cầu Giấy, Hà Nội', 'Chuyên gia tài chính doanh nghiệp và phân tích kinh tế vĩ mô.', '0901234519'),
    (20, 'ThS. Phạm Thanh Thảo', 'Q.Bình Thạnh, TP.HCM', 'Chuyên gia giảng dạy tiếng Anh học thuật và luyện thi IELTS.', '0901234520'),
    (21, 'Đặng Hoàng Giang', 'Ba Đình, Hà Nội', 'Tác giả các cuốn sách tâm lý xã hội và kỹ năng tư duy phản biện.', '0901234521'),
    (22, 'Luật sư Võ Quốc Bảo', 'Q.1, TP.HCM', 'Hơn 15 năm tư vấn pháp luật doanh nghiệp, thương mại và sở hữu trí tuệ.', '0901234522'),
    (23, 'BS.CKII. Nguyễn Thu Hương', 'Hai Bà Trưng, Hà Nội', 'Bác sĩ chuyên khoa nội tổng quát và dinh dưỡng cộng đồng.', '0901234523'),
    (24, 'KTS. Bùi Anh Khoa', 'Hải Châu, Đà Nẵng', 'Kiến trúc sư thiết kế công trình xanh và nghiên cứu mỹ thuật ứng dụng.', '0901234524'),
    (25, 'KS. Huỳnh Văn Tấn', 'Ninh Kiều, Cần Thơ', 'Kỹ sư nông nghiệp công nghệ cao tại khu vực Đồng bằng sông Cửu Long.', '0901234525'),
    (26, 'GS. Phan Đình Khải', 'Đống Đa, Hà Nội', 'Nhà nghiên cứu lịch sử Việt Nam cận đại và địa lý nhân văn.', '0901234526'),
    (27, 'Trịnh Minh Châu', 'Q.Phú Nhuận, TP.HCM', 'Tác giả sách du ký, khám phá văn hóa vùng miền và ẩm thực Việt.', '0901234527'),
    (28, 'Vũ Hải Nam', 'TP.Thủ Đức, TP.HCM', 'Kỹ sư phần mềm cao cấp, tác giả nhiều giáo trình phát triển web hiện đại.', '0901234528'),
    (29, 'Hoàng Ngọc Diệp', 'Q.5, TP.HCM', 'Biên tập viên và dịch giả sách kỹ năng sống, phát triển bản thân.', '0901234529'),
    (30, 'Ngô Đức Thịnh', 'Thanh Xuân, Hà Nội', 'Giảng viên vật lý ứng dụng và kỹ thuật tự động hóa.', '0901234530')
ON CONFLICT (matg) DO UPDATE SET tentg = EXCLUDED.tentg, diachi = EXCLUDED.diachi, tieusu = EXCLUDED.tieusu, dienthoai = EXCLUDED.dienthoai;

-- 4. Sách bổ sung: 36 đầu sách phủ đủ 16 chủ đề và 14 nhà xuất bản (tổng 61 đầu sách)
-- Toàn bộ ngaycapnhat trước thời điểm hiện tại để sách 'Nguyễn Huệ Thùy Linh' giữ vị trí đầu mục SÁCH MỚI.
INSERT INTO sach (masach, tensach, giaban, mota, anhbia, macd, manxb, ngaycapnhat, soluongban) VALUES
    (30, 'Lập Trình Web Hiện Đại Với PHP 8 Và PostgreSQL', 165000,
     'Hướng dẫn xây dựng ứng dụng web hoàn chỉnh từ thiết kế lược đồ PostgreSQL, bảo mật truy vấn tham số hóa, quản lý phiên đến tối ưu hiệu năng thực tế.',
     'LTWeb2005.jpg', 2, 4, '2026-12-18 09:00:00', 210),

    (31, 'Kiến Trúc MVC Trong Phát Triển Ứng Dụng Web', 148000,
     'Phân tích chi tiết mô hình Model-View-Controller, tổ chức mã nguồn sạch, tách lớp nghiệp vụ và triển khai dự án thực tiễn.',
     'mvc.jpg', 2, 8, '2026-12-15 14:30:00', 185),

    (32, 'Quản Trị Cơ Sở Dữ Liệu Oracle Thực Hành', 189000,
     'Cẩm nang thực hành cài đặt, sao lưu, phục hồi, đánh chỉ mục và tối ưu câu lệnh SQL cho quản trị viên cơ sở dữ liệu.',
     'Oracle.png', 2, 4, '2026-12-12 10:15:00', 142),

    (33, 'Học Cách Học Lại - Phương Pháp Tự Học Hiệu Quả', 98000,
     'Tổng hợp các kỹ thuật ghi nhớ chủ động, lập kế hoạch học tập thông minh và vượt qua sự trì hoãn cho học sinh, sinh viên và người đi làm.',
     'Hoccachhoclai.jpg', 12, 1, '2026-12-10 08:45:00', 196),

    (34, 'Ngữ Pháp Tiếng Anh Ứng Dụng Giao Tiếp', 112000,
     'Hệ thống hóa 24 chủ điểm ngữ pháp trọng tâm đi kèm tình huống hội thoại thực tế nơi công sở và du lịch.',
     'TiengAnh01.jpg', 1, 9, '2026-12-06 16:00:00', 154),

    (35, 'Tự Học IELTS Writing Task 1 & 2 Toàn Tập', 155000,
     'Hướng dẫn lập dàn ý, mở rộng từ vựng học thuật và phân tích 40 bài mẫu đạt band 7.5+ kèm nhận xét chi tiết.',
     'TiengAnh01.jpg', 1, 10, '2026-11-28 11:20:00', 128),

    (36, 'Kinh Tế Vĩ Mô Cho Người Mới Bắt Đầu', 135000,
     'Giải thích trực quan về lạm phát, lãi suất, tỷ giá, chính sách tiền tệ và chu kỳ kinh tế qua các ví dụ tại Việt Nam và thế giới.',
     'KT0003.jpg', 9, 2, '2026-11-25 09:30:00', 118),

    (37, 'Phân Tích Báo Cáo Tài Chính Doanh Nghiệp', 175000,
     'Đọc hiểu bảng cân đối kế toán, báo cáo kết quả kinh doanh và lưu chuyển tiền tệ để đánh giá sức khỏe doanh nghiệp.',
     'KT0004.jpg', 9, 7, '2026-11-20 15:10:00', 164),

    (38, 'Quản Trị Marketing Trong Kỷ Nguyên Số', 142000,
     'Chiến lược xây dựng thương hiệu, hành trình khách hàng đa kênh và đo lường hiệu quả chiến dịch truyền thông trực tuyến.',
     'KT0005.jpg', 9, 10, '2026-11-14 13:45:00', 97),

    (39, 'Khởi Nghiệp Tinh Gọn Tại Thị Trường Việt Nam', 129000,
     'Từ kiểm chứng ý tưởng sản phẩm tối thiểu đến gọi vốn và vận hành đội ngũ nhỏ bền vững.',
     'KT0006.jpg', 9, 14, '2026-11-08 10:00:00', 84),

    (40, 'Pháp Luật Doanh Nghiệp Và Hợp Đồng Thương Mại', 160000,
     'Cập nhật quy định mới nhất về thành lập doanh nghiệp, quản trị cổ đông, đàm phán điều khoản hợp đồng và giải quyết tranh chấp.',
     'KT0007.jpg', 3, 12, '2026-11-02 09:00:00', 62),

    (41, 'Cẩm Nang Pháp Luật Lao Động Dành Cho Người Đi Làm', 95000,
     'Giải đáp dễ hiểu về hợp đồng lao động, bảo hiểm xã hội, tiền lương tăng ca và quyền lợi khi chấm dứt hợp đồng.',
     'KT0008.jpg', 3, 7, '2026-10-26 14:00:00', 74),

    (42, 'Mùa Hạ Năm Ấy Dưới Hàng Phượng Vĩ', 88000,
     'Tập truyện dài giàu cảm xúc về tình bạn trong trẻo, những rung động đầu đời và ký ức khó quên của tuổi học trò.',
     '130318.jpg', 4, 1, '2026-10-20 17:30:00', 173),

    (43, 'Những Trang Viết Từ Thành Phố Mưa', 92000,
     'Tuyển tập tản văn nhẹ nhàng khắc họa nhịp sống đô thị, những cuộc gặp gỡ tình cờ và khoảng lặng bình yên.',
     '130499.jpg', 4, 13, '2026-10-14 08:15:00', 67),

    (44, 'Chuyện Kể Bên Dòng Sông Hậu', 105000,
     'Bức tranh sinh động về con người miền Tây hào sảng, nghĩa tình qua ba thế hệ gắn bó với sông nước phù sa.',
     '130318.jpg', 4, 13, '2026-10-08 11:00:00', 59),

    (45, 'Cơ Sở Tự Động Hóa Và Điều Khiển Thông Minh', 172000,
     'Giới thiệu cảm biến công nghiệp, bộ điều khiển PLC, mạng truyền thông công nghiệp và ứng dụng IoT trong nhà máy.',
     'TH005.jpg', 5, 8, '2026-10-01 09:40:00', 48),

    (46, 'Năng Lượng Tái Tạo Và Lưới Điện Xanh', 158000,
     'Nguyên lý hoạt động của điện mặt trời, điện gió, hệ thống lưu trữ năng lượng và xu hướng chuyển dịch xanh toàn cầu.',
     'TH006.jpg', 5, 8, '2026-09-24 15:20:00', 53),

    (47, 'Kỹ Thuật Canh Tác Nông Nghiệp Hữu Cơ Bền Vững', 118000,
     'Quy trình cải tạo đất, ủ phân vi sinh, phòng trừ sâu bệnh sinh học và đạt chuẩn chất lượng nông sản sạch.',
     'TH007.jpg', 6, 6, '2026-09-18 10:10:00', 44),

    (48, 'Trồng Cây Ăn Trái Công Nghệ Cao Vùng Nhiệt Đới', 124000,
     'Ứng dụng tưới nhỏ giọt tự động, nhà màng và nhật ký canh tác số nhằm nâng cao năng suất và chất lượng trái cây xuất khẩu.',
     'TH008.jpg', 6, 2, '2026-09-12 08:30:00', 39),

    (49, 'Nhập Môn Triết Học Phương Đông Và Tư Tưởng Nhân Sinh', 132000,
     'Khái lược các trường phái tư tưởng lớn ở phương Đông và ảnh hưởng của chúng tới văn hóa, đạo đức hiện đại.',
     'KT0009.jpg', 7, 12, '2026-09-05 16:40:00', 51),

    (50, 'Lịch Sử Các Triều Đại Việt Nam Qua Tư Liệu', 185000,
     'Trình bày mạch lạc các mốc son lịch sử dựng nước và giữ nước kèm bản đồ, niên biểu và chú giải nguồn sử liệu.',
     'Kt.jpg', 8, 10, '2026-08-29 14:15:00', 112),

    (51, 'Địa Lý Tự Nhiên Và Bản Sắc Các Vùng Miền Việt Nam', 146000,
     'Khám phá địa hình, khí hậu, hệ sinh thái và đời sống kinh tế - xã hội từ miền núi phía Bắc đến đồng bằng Nam Bộ.',
     'KT0009.jpg', 8, 4, '2026-08-22 09:00:00', 68),

    (52, 'Bài Tập Thực Hành Toán Rời Rạc Đại Học', 96000,
     'Hơn 300 bài tập có lời giải chi tiết về logic mệnh đề, lý thuyết đồ thị, tổ hợp và quan hệ tương đương.',
     'TH004.jpg', 10, 4, '2026-08-15 13:00:00', 104),

    (53, 'Ôn Luyện Ngữ Văn Trung Học Phổ Thông Theo Chuyên Đề', 89000,
     'Hệ thống kiến thức đọc hiểu, nghị luận xã hội và nghị luận văn học với sơ đồ tư duy trực quan.',
     'TH005.jpg', 10, 1, '2026-08-08 10:30:00', 93),

    (54, 'Sống Tối Giản Để Hạnh Phúc Hơn Mỗi Ngày', 102000,
     'Gợi ý từng bước tinh giản không gian sống, sắp xếp thời gian và tập trung năng lượng vào những giá trị thực sự quan trọng.',
     'Hoccachhoclai.jpg', 11, 11, '2026-08-01 09:20:00', 147),

    (55, 'Nghệ Thuật Giao Tiếp Tinh Tế Nơi Công Sở', 115000,
     'Kỹ năng lắng nghe chủ động, phản hồi xây dựng, thuyết trình tự tin và xử lý bất đồng chuyên nghiệp.',
     'KT0002.jpg', 11, 14, '2026-07-24 15:00:00', 131),

    (56, 'Hiểu Cảm Xúc Để Làm Chủ Cuộc Sống', 119000,
     'Giải mã cơ chế hình thành căng thẳng, thực hành chánh niệm và rèn luyện trí tuệ cảm xúc trong công việc lẫn gia đình.',
     'KT0003.jpg', 12, 9, '2026-07-18 11:45:00', 122),

    (57, 'Tư Duy Phản Biện Trong Thời Đại Quá Tải Thông Tin', 126000,
     'Nhận diện ngụy biện phổ biến, kiểm chứng nguồn tin và xây dựng lập luận chặt chẽ trước các vấn đề phức tạp.',
     'KT0004.jpg', 12, 14, '2026-07-11 08:50:00', 138),

    (58, 'Cuộc Phiêu Lưu Của Chú Mèo Mướp Trên Mái Nhà', 68000,
     'Câu chuyện thiếu nhi dí dỏm, ấm áp về lòng dũng cảm và tình bạn giữa những người bạn nhỏ trong khu phố cổ.',
     'TH006.jpg', 13, 3, '2026-07-04 10:00:00', 162),

    (59, '100 Câu Hỏi Vì Sao Về Vũ Trụ Dành Cho Thiếu Nhi', 79000,
     'Giải đáp ngắn gọn, dễ hiểu về các hành tinh, ngôi sao, tàu vũ trụ và hiện tượng kỳ thú trên bầu trời đêm.',
     'TH007.jpg', 13, 3, '2026-06-27 14:30:00', 149),

    (60, 'Dinh Dưỡng Khoa Học Cho Gia Đình Hiện Đại', 134000,
     'Hướng dẫn xây dựng thực đơn cân bằng cho từng độ tuổi, đọc nhãn thực phẩm và phòng ngừa bệnh mạn tính từ bữa ăn hằng ngày.',
     'KT0005.jpg', 14, 11, '2026-06-20 09:15:00', 87),

    (61, 'Giấc Ngủ Chất Lượng Và Phục Hồi Năng Lượng', 108000,
     'Kiến thức y học phổ thông về nhịp sinh học, vệ sinh giấc ngủ và thói quen giúp cải thiện sự tỉnh táo mỗi sáng.',
     'KT0006.jpg', 14, 9, '2026-06-12 16:20:00', 79),

    (62, 'Thiết Kế Kiến Trúc Nhà Ở Nhiệt Đới Bền Vững', 215000,
     'Phân tích giải pháp thông gió tự nhiên, chiếu sáng, vật liệu địa phương và cảnh quan xanh cho nhà phố đô thị.',
     'TH008.jpg', 15, 5, '2026-06-05 11:00:00', 46),

    (63, 'Nguyên Lý Màu Sắc Và Bố Cục Trong Thiết Kế Đồ Họa', 168000,
     'Nền tảng thị giác, phối màu hài hòa, hệ thống lưới và nghệ thuật chữ dành cho sinh viên mỹ thuật và nhà thiết kế trẻ.',
     'TH003.jpg', 15, 5, '2026-05-28 13:40:00', 91),

    (64, 'Hành Trình Xuyên Việt Qua 30 Món Ngon Vùng Miền', 145000,
     'Khám phá câu chuyện văn hóa, nguyên liệu đặc trưng và địa chỉ ẩm thực nổi tiếng từ phở Hà Nội đến bún mắm miền Tây.',
     'KT0007.jpg', 16, 6, '2026-05-20 09:30:00', 109),

    (65, 'Sổ Tay Du Lịch Bụi An Toàn Và Tiết Kiệm', 99000,
     'Kinh nghiệm lập lịch trình, dự trù ngân sách, chuẩn bị hành lý gọn nhẹ và lưu giữ ký ức trên mỗi cung đường.',
     'KT0008.jpg', 16, 11, '2026-05-12 15:00:00', 83)
ON CONFLICT (masach) DO UPDATE SET
    tensach = EXCLUDED.tensach,
    giaban = EXCLUDED.giaban,
    mota = EXCLUDED.mota,
    anhbia = EXCLUDED.anhbia,
    macd = EXCLUDED.macd,
    manxb = EXCLUDED.manxb,
    ngaycapnhat = EXCLUDED.ngaycapnhat,
    soluongban = EXCLUDED.soluongban;

-- 5. Liên kết tác giả - sách (vietsach) cho các sách bổ sung
INSERT INTO vietsach (masach, matg, vaitro, vitri) VALUES
    (30, 18, 'Chủ biên', 'Chương 1-5'),
    (30, 28, 'Đồng tác giả', 'Chương 6-10'),
    (31, 28, 'Tác giả', ''),
    (32, 18, 'Tác giả', ''),
    (33, 21, 'Tác giả', ''),
    (33, 29, 'Hiệu đính', ''),
    (34, 20, 'Tác giả', ''),
    (35, 20, 'Tác giả', ''),
    (36, 19, 'Tác giả', ''),
    (37, 19, 'Chủ biên', ''),
    (38, 19, 'Tác giả', ''),
    (39, 19, 'Đồng tác giả', ''),
    (39, 29, 'Đồng tác giả', ''),
    (40, 22, 'Tác giả', ''),
    (41, 22, 'Tác giả', ''),
    (42, 17, 'Tác giả', ''),
    (43, 17, 'Tác giả', ''),
    (44, 27, 'Tác giả', ''),
    (45, 30, 'Tác giả', ''),
    (46, 30, 'Tác giả', ''),
    (47, 25, 'Tác giả', ''),
    (48, 25, 'Tác giả', ''),
    (49, 26, 'Tác giả', ''),
    (50, 26, 'Tác giả', ''),
    (51, 26, 'Tác giả', ''),
    (52, 18, 'Tác giả', ''),
    (53, 17, 'Biên soạn', ''),
    (54, 29, 'Tác giả', ''),
    (55, 29, 'Tác giả', ''),
    (56, 21, 'Tác giả', ''),
    (57, 21, 'Tác giả', ''),
    (58, 17, 'Tác giả', ''),
    (59, 30, 'Tác giả', ''),
    (60, 23, 'Tác giả', ''),
    (61, 23, 'Tác giả', ''),
    (62, 24, 'Tác giả', ''),
    (63, 24, 'Tác giả', ''),
    (64, 27, 'Tác giả', ''),
    (65, 27, 'Tác giả', '')
ON CONFLICT (matg, masach) DO NOTHING;

-- 6. Khách hàng bổ sung (17 tài khoản mới -> tổng 20 khách hàng)
INSERT INTO khachhang (makh, hoten, taikhoan, matkhau, email, diachi, dienthoai, ngaysinh) VALUES
    (4,  'Trần Quốc Minh',    'quocminh',   'Minh@2026',   'quocminh@example.com',   '12 Lê Lợi, Q.1, TP.HCM',            '0912345604', '1998-03-15'),
    (5,  'Nguyễn Thảo Vy',    'thaovy',     'Vy@2026',     'thaovy@example.com',     '45 Điện Biên Phủ, Bình Thạnh',      '0912345605', '2001-07-22'),
    (6,  'Võ Thành Đạt',      'thanhdat',   'Dat@2026',    'thanhdat@example.com',   '88 Võ Văn Ngân, TP.Thủ Đức',        '0912345606', '1999-11-05'),
    (7,  'Đặng Minh Thư',     'minhthu',    'Thu@2026',    'minhthu@example.com',    '23 Cầu Giấy, Hà Nội',               '0912345607', '2002-01-19'),
    (8,  'Bùi Gia Bảo',       'giabao',     'Bao@2026',    'giabao@example.com',     '19 Nguyễn Văn Linh, Đà Nẵng',       '0912345608', '1997-09-12'),
    (9,  'Huỳnh Ngọc Ánh',    'ngocanh',    'Anh@2026',    'ngocanh@example.com',    '102 Trần Hưng Đạo, Cần Thơ',        '0912345609', '2000-05-30'),
    (10, 'Phan Đức Anh',      'ducanh',     'DucAnh@2026', 'ducanh@example.com',     '56 Láng Hạ, Đống Đa, Hà Nội',       '0912345610', '1996-12-08'),
    (11, 'Lý Khánh Linh',     'khanhlinh',  'Linh@2026',   'khanhlinh@example.com',  '77 Cách Mạng Tháng 8, Q.3',         '0912345611', '2003-04-14'),
    (12, 'Đỗ Hoàng Phúc',     'hoangphuc',  'Phuc@2026',   'hoangphuc@example.com',  '15 Đại lộ Bình Dương, TDM',         '0912345612', '2001-08-27'),
    (13, 'Ngô Phương Nhi',    'phuongnhi',  'Nhi@2026',    'phuongnhi@example.com',  '34 Phan Xích Long, Phú Nhuận',      '0912345613', '2002-10-03'),
    (14, 'Trương Tấn Phát',   'tanphat',    'Phat@2026',   'tanphat@example.com',    '91 Hùng Vương, TP.Huế',             '0912345614', '1995-06-17'),
    (15, 'Dương Mỹ Duyên',    'myduyen',    'Duyen@2026',  'myduyen@example.com',    '64 Nguyễn Huệ, TP.Vũng Tàu',        '0912345615', '1999-02-25'),
    (16, 'Cao Hữu Nghĩa',     'huunghia',   'Nghia@2026',  'huunghia@example.com',   '28 Quang Trung, Gò Vấp',            '0912345616', '2000-09-09'),
    (17, 'Tô Bảo Trâm',       'baotram',    'Tram@2026',   'baotram@example.com',    '140 Nguyễn Trãi, Thanh Xuân',       '0912345617', '2004-01-11'),
    (18, 'Lâm Nhật Hào',      'nhathao',    'Hao@2026',    'nhathao@example.com',    '73 Trần Phú, Nha Trang',            '0912345618', '1998-07-04'),
    (19, 'Mai Thanh Trúc',    'thanhtruc',  'Truc@2026',   'thanhtruc@example.com',  '209 Hai Bà Trưng, Q.1, TP.HCM',     '0912345619', '2001-11-29'),
    (20, 'Hồ Quang Khải',     'quangkhai',  'Khai@2026',   'quangkhai@example.com',  '18 Yersin, Thủ Dầu Một',            '0912345620', '2002-06-06')
ON CONFLICT (makh) DO NOTHING;

-- 7. Đơn đặt hàng bổ sung (25 đơn mới -> tổng 30 đơn, đủ các trạng thái & phương thức thanh toán)
INSERT INTO dondathang (
    madonhang, dathanhtoan, tinhtranggiaohang, ngaydat, ngaygiao, makh,
    hotennguoinhan, dienthoainguoinhan, emailnguoinhan, diachigiaohang,
    phuongthucthanhtoan, moitruongthanhtoan, mayeucauthanhtoan, magiaodichthanhtoan, baochuyenkhoanluc
) VALUES
    (6,  1, 3, '2026-06-15 09:20:00', '2026-06-18 14:30:00', 4,
     'Trần Quốc Minh', '0912345604', 'quocminh@example.com', '12 Lê Lợi, Phường Bến Nghé, Quận 1, TP.HCM',
     'bank', 'production', 'REQ-2026-0006', 'VCB202606150006', '2026-06-15 09:25:00+07'),

    (7,  1, 3, '2026-07-02 15:10:00', '2026-07-05 10:00:00', 5,
     'Nguyễn Thảo Vy', '0912345605', 'thaovy@example.com', '45 Điện Biên Phủ, Bình Thạnh, TP.HCM',
     'momo', 'sandbox', 'REQ-2026-0007', 'MOMO202607020007', NULL),

    (8,  1, 3, '2026-07-19 11:45:00', '2026-07-22 16:15:00', 6,
     'Võ Thành Đạt', '0912345606', 'thanhdat@example.com', '88 Võ Văn Ngân, TP.Thủ Đức, TP.HCM',
     'cod', NULL, NULL, NULL, NULL),

    (9,  1, 3, '2026-08-04 08:30:00', '2026-08-07 09:40:00', 7,
     'Đặng Minh Thư', '0912345607', 'minhthu@example.com', '23 Cầu Giấy, Quận Cầu Giấy, Hà Nội',
     'zalopay', 'sandbox', 'REQ-2026-0009', 'ZLP202608040009', NULL),

    (10, 1, 3, '2026-08-18 19:05:00', '2026-08-21 11:20:00', 8,
     'Bùi Gia Bảo', '0912345608', 'giabao@example.com', '19 Nguyễn Văn Linh, Hải Châu, Đà Nẵng',
     'bank', 'production', 'REQ-2026-0010', 'TCB202608180010', '2026-08-18 19:12:00+07'),

    (11, 0, 1, '2026-09-01 10:15:00', NULL, 9,
     'Huỳnh Ngọc Ánh', '0912345609', 'ngocanh@example.com', '102 Trần Hưng Đạo, Ninh Kiều, Cần Thơ',
     'cod', NULL, NULL, NULL, NULL),

    (12, 1, 3, '2026-09-10 14:22:00', '2026-09-13 15:00:00', 10,
     'Phan Đức Anh', '0912345610', 'ducanh@example.com', '56 Láng Hạ, Đống Đa, Hà Nội',
     'momo', 'sandbox', 'REQ-2026-0012', 'MOMO202609100012', NULL),

    (13, 1, 3, '2026-09-21 16:40:00', '2026-09-24 10:30:00', 11,
     'Lý Khánh Linh', '0912345611', 'khanhlinh@example.com', '77 Cách Mạng Tháng 8, Quận 3, TP.HCM',
     'bank', 'production', 'REQ-2026-0013', 'ACB202609210013', '2026-09-21 16:44:00+07'),

    (14, 1, 3, '2026-10-03 09:00:00', '2026-10-06 13:50:00', 12,
     'Đỗ Hoàng Phúc', '0912345612', 'hoangphuc@example.com', '15 Đại lộ Bình Dương, Thủ Dầu Một, Bình Dương',
     'cod', NULL, NULL, NULL, NULL),

    (15, 1, 3, '2026-10-12 20:10:00', '2026-10-15 17:05:00', 13,
     'Ngô Phương Nhi', '0912345613', 'phuongnhi@example.com', '34 Phan Xích Long, Phú Nhuận, TP.HCM',
     'zalopay', 'sandbox', 'REQ-2026-0015', 'ZLP202610120015', NULL),

    (16, 0, 2, '2026-10-25 13:30:00', NULL, 14,
     'Trương Tấn Phát', '0912345614', 'tanphat@example.com', '91 Hùng Vương, TP.Huế, Thừa Thiên Huế',
     'cod', NULL, NULL, NULL, NULL),

    (17, 1, 3, '2026-11-04 08:45:00', '2026-11-07 09:20:00', 15,
     'Dương Mỹ Duyên', '0912345615', 'myduyen@example.com', '64 Nguyễn Huệ, TP.Vũng Tàu, Bà Rịa - Vũng Tàu',
     'bank', 'production', 'REQ-2026-0017', 'MB202611040017', '2026-11-04 08:50:00+07'),

    (18, 1, 3, '2026-11-11 21:00:00', '2026-11-14 14:10:00', 16,
     'Cao Hữu Nghĩa', '0912345616', 'huunghia@example.com', '28 Quang Trung, Gò Vấp, TP.HCM',
     'momo', 'sandbox', 'REQ-2026-0018', 'MOMO202611110018', NULL),

    (19, 1, 3, '2026-11-18 12:15:00', '2026-11-21 16:00:00', 17,
     'Tô Bảo Trâm', '0912345617', 'baotram@example.com', '140 Nguyễn Trãi, Thanh Xuân, Hà Nội',
     'cod', NULL, NULL, NULL, NULL),

    (20, 1, 3, '2026-11-25 10:05:00', '2026-11-28 11:30:00', 18,
     'Lâm Nhật Hào', '0912345618', 'nhathao@example.com', '73 Trần Phú, Nha Trang, Khánh Hòa',
     'bank', 'production', 'REQ-2026-0020', 'BIDV202611250020', '2026-11-25 10:09:00+07'),

    (21, 1, 3, '2026-12-01 15:50:00', '2026-12-04 10:25:00', 19,
     'Mai Thanh Trúc', '0912345619', 'thanhtruc@example.com', '209 Hai Bà Trưng, Quận 1, TP.HCM',
     'zalopay', 'sandbox', 'REQ-2026-0021', 'ZLP202612010021', NULL),

    (22, 1, 2, '2026-12-08 09:40:00', NULL, 20,
     'Hồ Quang Khải', '0912345620', 'quangkhai@example.com', '18 Yersin, Thủ Dầu Một, Bình Dương',
     'momo', 'sandbox', 'REQ-2026-0022', 'MOMO202612080022', NULL),

    (23, 1, 2, '2026-12-11 17:20:00', NULL, 3,
     'Nguyễn Huệ Thùy Linh', '0909888777', 'nguyenhuethuylinh@example.com', '06 Trần Văn Ơn, Phú Hòa, Thủ Dầu Một, Bình Dương',
     'bank', 'production', 'REQ-2026-0023', 'VCB202612110023', '2026-12-11 17:25:00+07'),

    (24, 0, 1, '2026-12-14 14:00:00', NULL, 4,
     'Trần Quốc Minh', '0912345604', 'quocminh@example.com', '12 Lê Lợi, Phường Bến Nghé, Quận 1, TP.HCM',
     'bank', 'production', 'REQ-2026-0024', NULL, '2026-12-14 14:07:00+07'),

    (25, 0, 1, '2026-12-16 08:15:00', NULL, 5,
     'Nguyễn Thảo Vy', '0912345605', 'thaovy@example.com', '45 Điện Biên Phủ, Bình Thạnh, TP.HCM',
     'cod', NULL, NULL, NULL, NULL),

    (26, 1, 2, '2026-12-18 19:30:00', NULL, 6,
     'Võ Thành Đạt', '0912345606', 'thanhdat@example.com', '88 Võ Văn Ngân, TP.Thủ Đức, TP.HCM',
     'momo', 'sandbox', 'REQ-2026-0026', 'MOMO202612180026', NULL),

    (27, 0, 0, '2026-12-20 11:10:00', NULL, 7,
     'Đặng Minh Thư', '0912345607', 'minhthu@example.com', '23 Cầu Giấy, Quận Cầu Giấy, Hà Nội',
     'cod', NULL, NULL, NULL, NULL),

    (28, 1, 1, '2026-12-22 16:05:00', NULL, 10,
     'Phan Đức Anh', '0912345610', 'ducanh@example.com', '56 Láng Hạ, Đống Đa, Hà Nội',
     'zalopay', 'sandbox', 'REQ-2026-0028', 'ZLP202612220028', NULL),

    (29, 0, 0, '2026-12-24 09:50:00', NULL, 12,
     'Đỗ Hoàng Phúc', '0912345612', 'hoangphuc@example.com', '15 Đại lộ Bình Dương, Thủ Dầu Một, Bình Dương',
     'bank', 'production', 'REQ-2026-0029', NULL, NULL),

    (30, 1, 2, '2026-12-26 20:40:00', NULL, 19,
     'Mai Thanh Trúc', '0912345619', 'thanhtruc@example.com', '209 Hai Bà Trưng, Quận 1, TP.HCM',
     'momo', 'sandbox', 'REQ-2026-0030', 'MOMO202612260030', NULL)
ON CONFLICT (madonhang) DO NOTHING;

-- 8. Chi tiết đơn đặt hàng bổ sung (60 dòng chi tiết, nhiều đơn có 2-4 đầu sách)
INSERT INTO chitietdathang (madonhang, masach, soluong, dongia) VALUES
    (6,  30, 1, 165000), (6,  31, 1, 148000), (6,  33, 2, 98000),
    (7,  34, 1, 112000), (7,  35, 1, 155000),
    (8,  32, 1, 189000), (8,  52, 2, 96000),
    (9,  42, 2, 88000),  (9,  54, 1, 102000), (9,  56, 1, 119000),
    (10, 36, 1, 135000), (10, 37, 1, 175000),
    (11, 58, 2, 68000),  (11, 59, 1, 79000),
    (12, 30, 1, 165000), (12, 45, 1, 172000), (12, 57, 1, 126000),
    (13, 43, 1, 92000),  (13, 55, 1, 115000),
    (14, 38, 1, 142000), (14, 39, 1, 129000), (14, 8,  1, 61000),
    (15, 60, 1, 134000), (15, 61, 1, 108000),
    (16, 50, 1, 185000), (16, 51, 1, 146000),
    (17, 64, 2, 145000), (17, 65, 1, 99000),
    (18, 31, 1, 148000), (18, 32, 1, 189000), (18, 1,  1, 26000),
    (19, 40, 1, 160000), (19, 41, 2, 95000),
    (20, 47, 1, 118000), (20, 48, 1, 124000),
    (21, 62, 1, 215000), (21, 63, 1, 168000),
    (22, 33, 1, 98000),  (22, 53, 2, 89000),
    (23, 30, 1, 165000), (23, 33, 1, 98000),  (23, 42, 1, 88000), (23, 64, 1, 145000),
    (24, 37, 1, 175000), (24, 49, 1, 132000),
    (25, 44, 1, 105000), (25, 54, 1, 102000),
    (26, 30, 2, 165000), (26, 46, 1, 158000),
    (27, 35, 1, 155000), (27, 56, 1, 119000),
    (28, 31, 1, 148000), (28, 57, 1, 126000), (28, 63, 1, 168000),
    (29, 58, 1, 68000),  (29, 59, 2, 79000),
    (30, 33, 1, 98000),  (30, 55, 1, 115000), (30, 60, 1, 134000), (30, 65, 1, 99000)
ON CONFLICT (madonhang, masach) DO NOTHING;

-- 9. Bình luận và đánh giá sao đa dạng từ nhiều khách hàng (có cả bình luận ẩn để minh họa kiểm duyệt)
INSERT INTO binhluan (masach, makh, noidung, sao, ngaybl, an) VALUES
    (30, 4,  'Ví dụ PHP 8 và PostgreSQL rất sát thực tế, có cả phần truy vấn tham số hóa chống SQL Injection.', 5, '2026-12-19 10:15:00', false),
    (30, 6,  'Mình đang làm đồ án web, đọc xong chương kết nối CSDL và tối ưu câu truy vấn là áp dụng được ngay.', 5, '2026-12-20 14:20:00', false),
    (30, 10, 'Sách trình bày mạch lạc, giá hợp lý, giao hàng nhanh và đóng gói cẩn thận.', 4, '2026-12-21 09:05:00', false),
    (30, 12, 'Giá như có thêm một chương ngắn về triển khai Docker nữa thì trọn vẹn luôn.', 4, '2026-12-23 18:40:00', false),

    (31, 4,  'Giải thích tách bạch giữa Controller và tầng truy cập dữ liệu, rất dễ hiểu cho sinh viên năm 3.', 5, '2026-12-16 11:30:00', false),
    (31, 16, 'Các sơ đồ luồng xử lý rõ ràng, đọc một lượt là nắm được cách tổ chức dự án MVC.', 5, '2026-12-18 20:10:00', false),
    (31, 10, 'Một vài ví dụ hơi ngắn nhưng phần kiến thức nền tảng rất chắc.', 4, '2026-12-22 15:00:00', false),

    (32, 6,  'Tài liệu quý cho ai học quản trị CSDL, phần sao lưu phục hồi hướng dẫn từng bước cụ thể.', 5, '2026-12-14 08:50:00', false),
    (32, 16, 'Giấy in đẹp, bảng lệnh tổng hợp ở cuối mỗi chương rất tiện tra cứu.', 4, '2026-12-17 13:25:00', false),

    (33, 4,  'Cuốn sách làm mình thay đổi hẳn cách ghi chép và ôn thi cuối kỳ, đọc cực kỳ cuốn.', 5, '2026-12-11 19:00:00', false),
    (33, 5,  'Nhiều phương pháp đơn giản mà hiệu quả ngay tuần đầu áp dụng, rất đáng tiền.', 5, '2026-12-12 21:15:00', false),
    (33, 11, 'Sách nhẹ nhàng, không sáo rỗng, có bài tập thực hành cuối mỗi chương.', 5, '2026-12-15 10:40:00', false),
    (33, 19, 'Mua tặng em trai học cấp 3 mà mình đọc ké xong cũng mê luôn.', 5, '2026-12-20 16:30:00', false),
    (33, 20, 'Bình luận quảng cáo không liên quan nội dung sách (mẫu kiểm duyệt ẩn).', 1, '2026-12-21 07:10:00', true),

    (34, 5,  'Các mẫu câu giao tiếp rất tự nhiên, hay dùng trong email và họp nhóm.', 5, '2026-12-08 09:30:00', false),
    (34, 13, 'Bố cục rõ ràng, dễ tự học mỗi tối 30 phút.', 4, '2026-12-10 22:00:00', false),

    (35, 5,  'Phần phân tích lỗi sai thường gặp trong IELTS Writing Task 2 cực kỳ hữu ích.', 5, '2026-12-02 14:45:00', false),
    (35, 7,  'Bài mẫu chất lượng, có bảng đối chiếu từ vựng nâng cấp từ band 6 lên 7.5.', 5, '2026-12-09 17:10:00', false),

    (36, 8,  'Kiến thức vĩ mô được giải thích bằng ví dụ đời thường nên người trái ngành vẫn đọc hiểu.', 5, '2026-11-28 10:00:00', false),
    (36, 14, 'Sách hay, phần biểu đồ minh họa sắc nét.', 4, '2026-12-04 12:20:00', false),

    (37, 8,  'Hướng dẫn đọc báo cáo tài chính bài bản, có case study doanh nghiệp niêm yết.', 5, '2026-11-24 16:15:00', false),
    (37, 4,  'Rất hữu ích cho nhà đầu tư cá nhân mới tìm hiểu phân tích cơ bản.', 4, '2026-12-16 09:40:00', false),

    (38, 12, 'Cập nhật nhiều kênh marketing số hiện đại, ví dụ thực chiến ở Việt Nam.', 4, '2026-11-19 15:30:00', false),
    (39, 12, 'Phù hợp cho sinh viên chuẩn bị thi ý tưởng khởi nghiệp, rất thực tế.', 5, '2026-11-15 11:00:00', false),

    (40, 17, 'Trích dẫn điều luật rõ ràng, phân tích tình huống hợp đồng dễ theo dõi.', 5, '2026-11-10 14:10:00', false),
    (41, 17, 'Người đi làm nào cũng nên đọc một lần để nắm rõ quyền lợi bảo hiểm và hợp đồng.', 5, '2026-11-22 18:20:00', false),

    (42, 7,  'Đọc mà nhớ lại cả một bầu trời kỷ niệm thời đi học, văn phong ấm áp lắm.', 5, '2026-10-25 20:00:00', false),
    (42, 11, 'Bìa đẹp, truyện nhẹ nhàng và có nhiều đoạn khiến mình mỉm cười.', 5, '2026-11-03 19:35:00', false),
    (42, 19, 'Một cuốn sách tuyệt vời để thư giãn cuối tuần.', 4, '2026-12-13 10:50:00', false),

    (43, 11, 'Những tản văn ngắn rất hợp đọc buổi sáng bên ly cà phê.', 4, '2026-10-20 08:15:00', false),
    (44, 5,  'Ngôn ngữ đậm chất Nam Bộ, đọc thấy gần gũi và xúc động.', 5, '2026-12-17 21:05:00', false),

    (45, 10, 'Kiến thức PLC và cảm biến trình bày cô đọng, phù hợp sinh viên kỹ thuật.', 4, '2026-10-12 13:00:00', false),
    (46, 6,  'Góc nhìn tổng quan tốt về điện mặt trời và hệ thống lưu trữ năng lượng.', 4, '2026-12-19 16:45:00', false),

    (47, 18, 'Quy trình làm phân hữu cơ và phòng bệnh sinh học viết rất dễ áp dụng tại vườn.', 5, '2026-11-29 09:20:00', false),
    (48, 18, 'Nhiều kinh nghiệm thực tế về tưới nhỏ giọt giúp tiết kiệm công chăm sóc.', 4, '2026-12-01 11:10:00', false),

    (49, 4,  'Sách dẫn nhập tốt, diễn đạt sáng rõ không bị hàn lâm quá mức.', 4, '2026-12-15 20:30:00', false),
    (50, 14, 'Có niên biểu và bản đồ đi kèm nên tra cứu các mốc lịch sử rất nhanh.', 5, '2026-10-28 15:40:00', false),
    (51, 14, 'Thông tin địa lý vùng miền phong phú, đọc mở mang thêm nhiều điều thú vị.', 4, '2026-10-30 09:10:00', false),

    (52, 6,  'Phần bài tập lý thuyết đồ thị có lời giải rõ, giúp mình qua môn nhẹ nhàng.', 5, '2026-08-25 14:00:00', false),
    (52, 20, 'Rất đáng mua để tự ôn thi cuối kỳ môn Toán rời rạc.', 5, '2026-12-09 19:20:00', false),

    (53, 20, 'Sơ đồ tư duy giúp nhớ luận điểm tác phẩm văn học nhanh hơn hẳn.', 4, '2026-12-10 10:15:00', false),
    (54, 7,  'Đọc xong mình dọn lại toàn bộ góc học tập, cảm giác nhẹ đầu hơn nhiều.', 5, '2026-08-12 21:00:00', false),
    (54, 15, 'Thông điệp tích cực, dễ thực hành từng bước nhỏ mỗi ngày.', 4, '2026-11-08 16:30:00', false),

    (55, 11, 'Tình huống giao tiếp nơi công sở sát thực tế, đặc biệt là phần phản hồi đồng nghiệp.', 5, '2026-09-26 12:40:00', false),
    (55, 19, 'Ngắn gọn, súc tích, nhiều mẹo giao tiếp áp dụng được ngay.', 5, '2026-12-27 09:00:00', false),

    (56, 7,  'Giúp mình nhận diện cảm xúc tốt hơn khi gặp áp lực công việc.', 5, '2026-08-09 18:10:00', false),
    (57, 10, 'Rất cần thiết trong thời đại mạng xã hội, chương về các lỗi ngụy biện cực hay.', 5, '2026-09-15 10:25:00', false),
    (57, 16, 'Lập luận sắc bén, ví dụ gần gũi, chấm 5 sao.', 5, '2026-11-16 14:50:00', false),

    (58, 9,  'Bé nhà mình thích mê cuốn này, tối nào cũng đòi đọc trước khi đi ngủ.', 5, '2026-09-05 20:15:00', false),
    (59, 9,  'Tranh minh họa sinh động, bé hỏi đủ thứ về các hành tinh sau khi đọc.', 5, '2026-09-06 19:40:00', false),
    (59, 12, 'Sách thiếu nhi chất lượng, giấy dày dặn không bị chói mắt.', 5, '2026-12-25 10:00:00', false),

    (60, 13, 'Thực đơn mẫu dễ nấu, nguyên liệu quen thuộc ở chợ Việt Nam.', 5, '2026-10-17 11:30:00', false),
    (61, 13, 'Mình áp dụng thói quen tắt màn hình trước khi ngủ theo sách và ngủ sâu hơn hẳn.', 4, '2026-10-18 07:45:00', false),

    (62, 19, 'Nhiều hình ảnh công trình nhà phố nhiệt đới đẹp và giải pháp thông gió thông minh.', 5, '2026-12-06 15:20:00', false),
    (63, 19, 'Tài liệu nền tảng tuyệt vời cho bạn nào mới học thiết kế đồ họa.', 5, '2026-12-07 09:10:00', false),
    (63, 10, 'Phần phối màu và hệ thống lưới trình bày trực quan, dễ tham khảo.', 4, '2026-12-24 14:30:00', false),

    (64, 15, 'Đọc buổi tối mà đói bụng luôn, giới thiệu món ngon khắp 3 miền quá hấp dẫn.', 5, '2026-11-09 21:30:00', false),
    (65, 15, 'Checklist chuẩn bị hành lý rất chi tiết, giúp chuyến đi vừa rồi gọn nhẹ hơn nhiều.', 4, '2026-11-10 08:20:00', false),

    -- Thêm đánh giá mới cho một số sách gốc bán chạy
    (1,  4,  'Giáo trình kinh điển cho người mới làm quen tin học văn phòng.', 4, '2026-11-12 09:00:00', false),
    (1,  8,  'Nội dung cơ bản, dễ tra cứu, giá rất sinh viên.', 4, '2026-11-20 14:15:00', false),
    (4,  6,  'Tuy phiên bản cũ nhưng tư duy tổ chức WebForm và ADO.NET vẫn giúp hiểu rõ nền tảng.', 4, '2026-10-11 10:40:00', false),
    (8,  12, 'Ý tưởng quản lý theo bốn sắc màu khá thú vị và dễ liên hệ trong nhóm làm việc.', 5, '2026-10-14 16:05:00', false),
    (14, 5,  'Mỗi ngày luyện 30 phút viết câu tiếng Anh thấy tiến bộ rõ sau một tháng.', 5, '2026-09-19 20:00:00', false),
    (19, 13, 'Mình thích phần chỉnh màu và làm việc với layer, hướng dẫn từng bước rất kỹ.', 4, '2026-10-02 11:25:00', false),
    (1,  15, 'Nội dung spam thử nghiệm để kiểm tra nút Hiện lại trong trang quản trị.', 2, '2026-12-22 08:00:00', true)
ON CONFLICT (masach, makh) DO NOTHING;

-- 10. Câu trả lời bình luận lồng nhau (cấp 1, cấp 2, cấp 3; có cả phản hồi từ Admin và khách hàng)
-- Cấp 1: Phản hồi từ quản trị viên (chỉ chèn khi đã có tài khoản Admin và chưa tồn tại phản hồi mẫu)
INSERT INTO traloibl (mabl, maad, noidung, ngaytl, capdo, an)
SELECT bl.mabl, ad.maad, v.noidung, v.ngaytl, 1, false
FROM (VALUES
    (30, 4,  'Cảm ơn bạn Minh đã ủng hộ SachOnline! Chúc bạn hoàn thành tốt các dự án PHP và PostgreSQL nhé.', TIMESTAMP '2026-12-19 11:00:00'),
    (30, 12, 'Cảm ơn góp ý của bạn Phúc, shop sẽ ghi nhận và sớm giới thiệu thêm đầu sách chuyên về Docker.', TIMESTAMP '2026-12-23 19:15:00'),
    (33, 5,  'Cảm ơn bạn Thảo Vy đã chia sẻ trải nghiệm đọc sách tích cực cùng cộng đồng SachOnline!', TIMESTAMP '2026-12-13 08:30:00'),
    (42, 7,  'Rất vui vì cuốn sách đã mang lại cho bạn những cảm xúc thật đẹp. Hẹn gặp bạn ở các đơn hàng tiếp theo!', TIMESTAMP '2026-10-26 09:00:00'),
    (58, 9,  'Cảm ơn gia đình bạn Ngọc Ánh đã tin tưởng chọn sách thiếu nhi tại SachOnline ạ!', TIMESTAMP '2026-09-06 08:45:00'),
    (64, 15, 'Cảm ơn bạn Mỹ Duyên! Bộ sách du lịch - ẩm thực hiện đang có thêm nhiều đầu sách mới rất hấp dẫn đó ạ.', TIMESTAMP '2026-11-10 09:10:00')
) AS v(masach, makh_bl, noidung, ngaytl)
JOIN binhluan bl ON bl.masach = v.masach AND bl.makh = v.makh_bl
CROSS JOIN (SELECT maad FROM admin ORDER BY maad LIMIT 1) ad
WHERE NOT EXISTS (
    SELECT 1 FROM traloibl t WHERE t.mabl = bl.mabl AND t.noidung = v.noidung
);

-- Cấp 1: Phản hồi từ các khách hàng khác
INSERT INTO traloibl (mabl, makh, noidung, ngaytl, capdo, an)
SELECT bl.mabl, v.makh_tl, v.noidung, v.ngaytl, 1, v.an
FROM (VALUES
    (30, 4,  6,  'Đồng ý luôn, phần phân quyền và chuẩn hóa truy vấn trong sách này giải thích cực kỳ dễ hiểu.', TIMESTAMP '2026-12-19 15:20:00', false),
    (31, 4,  10, 'Bạn cho mình hỏi sách này có kèm ví dụ dự án mẫu hoàn chỉnh không ạ?', TIMESTAMP '2026-12-17 09:10:00', false),
    (33, 4,  11, 'Mình cũng áp dụng phương pháp lặp lại ngắt quãng trong chương 3, nhớ bài lâu hơn hẳn.', TIMESTAMP '2026-12-12 10:05:00', false),
    (35, 5,  13, 'Cho mình hỏi người mới ở mức 5.5 đọc cuốn này có bị quá sức không bạn?', TIMESTAMP '2026-12-03 18:30:00', false),
    (37, 8,  12, 'Mình cũng đang cân nhắc mua cuốn này, cảm ơn review chi tiết của bạn nhé!', TIMESTAMP '2026-11-25 11:00:00', false),
    (52, 6,  16, 'Bộ bài tập cuối chương đồ thị có sát đề thi đại học không bạn?', TIMESTAMP '2026-08-26 16:40:00', false),
    (57, 10, 4,  'Cuốn này mình đọc lại lần 2 vẫn thấy nhiều ý hay để áp dụng khi họp nhóm.', TIMESTAMP '2026-09-16 14:00:00', false),
    (30, 6,  20, 'Câu trả lời spam thử nghiệm (đang ẩn để kiểm tra giao diện quản trị).', TIMESTAMP '2026-12-21 12:00:00', true)
) AS v(masach, makh_bl, makh_tl, noidung, ngaytl, an)
JOIN binhluan bl ON bl.masach = v.masach AND bl.makh = v.makh_bl
WHERE NOT EXISTS (
    SELECT 1 FROM traloibl t WHERE t.mabl = bl.mabl AND t.noidung = v.noidung
);

-- Cấp 2: Trả lời lồng vào câu trả lời cấp 1
INSERT INTO traloibl (mabl, makh, matlcha, noidung, ngaytl, capdo, an)
SELECT cha.mabl, v.makh_tl, cha.matl, v.noidung, v.ngaytl, 2, false
FROM (VALUES
    (30, 4,  'Đồng ý luôn, phần phân quyền và chuẩn hóa truy vấn trong sách này giải thích cực kỳ dễ hiểu.', 4,
     'Chuẩn rồi bạn, mình kết hợp thêm phần chỉ mục ở chương 8 là truy vấn chạy mượt hẳn.', TIMESTAMP '2026-12-19 16:05:00'),
    (31, 4,  'Bạn cho mình hỏi sách này có kèm ví dụ dự án mẫu hoàn chỉnh không ạ?', 4,
     'Có bạn nhé, phần cuối sách đi từ đầu tới cuối một dự án quản lý cửa hàng nhỏ theo chuẩn MVC.', TIMESTAMP '2026-12-17 11:30:00'),
    (35, 5,  'Cho mình hỏi người mới ở mức 5.5 đọc cuốn này có bị quá sức không bạn?', 5,
     'Mức 5.5 đọc rất ổn nha bạn, sách có khung dàn ý mẫu cho từng dạng đề nên dễ theo dõi lắm.', TIMESTAMP '2026-12-03 20:00:00'),
    (52, 6,  'Bộ bài tập cuối chương đồ thị có sát đề thi đại học không bạn?', 6,
     'Khá sát đó bạn, đặc biệt là phần cây khung nhỏ nhất và đường đi ngắn nhất.', TIMESTAMP '2026-08-26 19:15:00'),
    (30, 12, 'Cảm ơn góp ý của bạn Phúc, shop sẽ ghi nhận và sớm giới thiệu thêm đầu sách chuyên về Docker.', 12,
     'Cảm ơn shop phản hồi nhanh quá, khi nào có sách Docker mình sẽ đặt mua ngay!', TIMESTAMP '2026-12-23 20:00:00')
) AS v(masach, makh_bl, noidung_cha, makh_tl, noidung, ngaytl)
JOIN binhluan bl ON bl.masach = v.masach AND bl.makh = v.makh_bl
JOIN traloibl cha ON cha.mabl = bl.mabl AND cha.noidung = v.noidung_cha AND cha.capdo = 1
WHERE NOT EXISTS (
    SELECT 1 FROM traloibl t WHERE t.mabl = cha.mabl AND t.noidung = v.noidung
);

-- Cấp 3: Trả lời lồng vào câu trả lời cấp 2 (tối đa 3 cấp)
INSERT INTO traloibl (mabl, makh, matlcha, noidung, ngaytl, capdo, an)
SELECT cha.mabl, v.makh_tl, cha.matl, v.noidung, v.ngaytl, 3, false
FROM (VALUES
    (31, 4, 'Có bạn nhé, phần cuối sách đi từ đầu tới cuối một dự án quản lý cửa hàng nhỏ theo chuẩn MVC.', 10,
     'Tuyệt vời, cảm ơn bạn Minh nhiều! Mình đặt mua ngay hôm nay luôn.', TIMESTAMP '2026-12-17 12:15:00'),
    (35, 5, 'Mức 5.5 đọc rất ổn nha bạn, sách có khung dàn ý mẫu cho từng dạng đề nên dễ theo dõi lắm.', 13,
     'Cảm ơn bạn Vy tư vấn nhiệt tình nha, mình vừa thêm vào giỏ hàng rồi!', TIMESTAMP '2026-12-03 20:45:00'),
    (30, 4, 'Chuẩn rồi bạn, mình kết hợp thêm phần chỉ mục ở chương 8 là truy vấn chạy mượt hẳn.', 6,
     'Để tối nay mình đọc tiếp chương 8 áp dụng vào đồ án luôn, cảm ơn bạn!', TIMESTAMP '2026-12-19 17:10:00')
) AS v(masach, makh_bl, noidung_cha, makh_tl, noidung, ngaytl)
JOIN binhluan bl ON bl.masach = v.masach AND bl.makh = v.makh_bl
JOIN traloibl cha ON cha.mabl = bl.mabl AND cha.noidung = v.noidung_cha AND cha.capdo = 2
WHERE NOT EXISTS (
    SELECT 1 FROM traloibl t WHERE t.mabl = cha.mabl AND t.noidung = v.noidung
);

-- 11. Trang tin bổ sung
INSERT INTO trangtin (matt, tentrang, noidung, ngaytao, metatitle) VALUES
    (3, 'CHÍNH SÁCH ĐỔI TRẢ', 'Hỗ trợ đổi trả sách trong vòng 7 ngày nếu sách bị lỗi in ấn hoặc hư hại trong quá trình vận chuyển.', '2026-01-10 08:00:00', 'chinh-sach-doi-tra'),
    (4, 'HƯỚNG DẪN MUA HÀNG', 'Chọn sách cần mua, thêm vào giỏ hàng, kiểm tra số lượng và chọn phương thức thanh toán COD, chuyển khoản VietQR, MoMo hoặc ZaloPay.', '2026-01-15 08:00:00', 'huong-dan-mua-hang'),
    (5, 'CHÍNH SÁCH BẢO MẬT', 'Thông tin khách hàng và đơn đặt hàng được bảo mật và chỉ sử dụng cho mục đích xác nhận, giao hàng và chăm sóc khách hàng.', '2026-01-20 08:00:00', 'chinh-sach-bao-mat')
ON CONFLICT (matt) DO NOTHING;

-- 12. Đồng bộ lại toàn bộ sequence để thêm bản ghi mới qua web/admin không trùng khóa chính
SELECT setval(pg_get_serial_sequence('chude', 'macd'), COALESCE((SELECT MAX(macd) FROM chude), 1), true);
SELECT setval(pg_get_serial_sequence('nhaxuatban', 'manxb'), COALESCE((SELECT MAX(manxb) FROM nhaxuatban), 1), true);
SELECT setval(pg_get_serial_sequence('sach', 'masach'), COALESCE((SELECT MAX(masach) FROM sach), 1), true);
SELECT setval(pg_get_serial_sequence('tacgia', 'matg'), COALESCE((SELECT MAX(matg) FROM tacgia), 1), true);
SELECT setval(pg_get_serial_sequence('khachhang', 'makh'), COALESCE((SELECT MAX(makh) FROM khachhang), 1), true);
SELECT setval(pg_get_serial_sequence('dondathang', 'madonhang'), COALESCE((SELECT MAX(madonhang) FROM dondathang), 1), true);
SELECT setval(pg_get_serial_sequence('binhluan', 'mabl'), COALESCE((SELECT MAX(mabl) FROM binhluan), 1), true);
SELECT setval(pg_get_serial_sequence('traloibl', 'matl'), COALESCE((SELECT MAX(matl) FROM traloibl), 1), true);
SELECT setval(pg_get_serial_sequence('trangtin', 'matt'), COALESCE((SELECT MAX(matt) FROM trangtin), 1), true);

COMMIT;
