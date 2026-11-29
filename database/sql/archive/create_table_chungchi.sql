-- Create table for student certificates
CREATE TABLE IF NOT EXISTS `table_chungchi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `masv` varchar(20) NOT NULL COMMENT 'Mã sinh viên',
  `loaichungchi` varchar(100) NOT NULL COMMENT 'Loại chứng chỉ (Ngoại ngữ, GDQP, GDTC, Tin học, ...)',
  `tenchungchi` varchar(255) NOT NULL COMMENT 'Tên chứng chỉ cụ thể',
  `noicap` varchar(255) DEFAULT NULL COMMENT 'Nơi cấp',
  `ngaycap` date DEFAULT NULL COMMENT 'Ngày cấp',
  `diem` varchar(50) DEFAULT NULL COMMENT 'Điểm/Kết quả',
  `ghichu` text DEFAULT NULL COMMENT 'Ghi chú',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_masv` (`masv`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng lưu chứng chỉ của sinh viên';

-- Insert sample data for students near graduation
-- Assuming students with masv starting with 19IT are graduating soon

-- Student 19IT148 - Full certificates
INSERT INTO `table_chungchi` (`masv`, `loaichungchi`, `tenchungchi`, `noicap`, `ngaycap`, `diem`, `ghichu`) VALUES
('19IT148', 'Ngoại ngữ', 'TOEIC', 'IIG Vietnam', '2023-05-15', '750', 'Đạt chuẩn đầu ra'),
('19IT148', 'Giáo dục quốc phòng', 'Chứng chỉ GDQP-AN', 'Trường Quân sự Đà Nẵng', '2020-12-20', 'Đạt', 'Hoàn thành khóa học'),
('19IT148', 'Giáo dục thể chất', 'Chứng chỉ GDTC', 'Trường ĐH Công nghệ Thông tin', '2021-06-30', 'Đạt', 'Hoàn thành 3 học kỳ'),
('19IT148', 'Tin học', 'MOS Excel Expert', 'Microsoft', '2022-08-10', 'Pass', 'Chứng chỉ quốc tế');

-- Student 19IT001 - Partial certificates
INSERT INTO `table_chungchi` (`masv`, `loaichungchi`, `tenchungchi`, `noicap`, `ngaycap`, `diem`, `ghichu`) VALUES
('19IT001', 'Ngoại ngữ', 'IELTS', 'British Council', '2023-03-20', '6.5', 'Đạt chuẩn đầu ra'),
('19IT001', 'Giáo dục quốc phòng', 'Chứng chỉ GDQP-AN', 'Trường Quân sự Đà Nẵng', '2020-11-15', 'Đạt', NULL),
('19IT001', 'Giáo dục thể chất', 'Chứng chỉ GDTC', 'Trường ĐH Công nghệ Thông tin', '2021-05-25', 'Đạt', NULL);

-- Student 19IT050
INSERT INTO `table_chungchi` (`masv`, `loaichungchi`, `tenchungchi`, `noicap`, `ngaycap`, `diem`, `ghichu`) VALUES
('19IT050', 'Ngoại ngữ', 'TOEIC', 'IIG Vietnam', '2023-04-10', '650', 'Đạt chuẩn đầu ra'),
('19IT050', 'Giáo dục quốc phòng', 'Chứng chỉ GDQP-AN', 'Trường Quân sự Đà Nẵng', '2020-12-18', 'Đạt', NULL),
('19IT050', 'Giáo dục thể chất', 'Chứng chỉ GDTC', 'Trường ĐH Công nghệ Thông tin', '2021-06-28', 'Đạt', NULL),
('19IT050', 'Tin học', 'IC3 Digital Literacy', 'Certiport', '2022-09-15', 'Pass', NULL);

-- Student 19IT100
INSERT INTO `table_chungchi` (`masv`, `loaichungchi`, `tenchungchi`, `noicap`, `ngaycap`, `diem`, `ghichu`) VALUES
('19IT100', 'Ngoại ngữ', 'TOEFL iBT', 'ETS', '2023-06-05', '85', 'Đạt chuẩn đầu ra'),
('19IT100', 'Giáo dục quốc phòng', 'Chứng chỉ GDQP-AN', 'Trường Quân sự Đà Nẵng', '2020-12-22', 'Đạt', NULL),
('19IT100', 'Giáo dục thể chất', 'Chứng chỉ GDTC', 'Trường ĐH Công nghệ Thông tin', '2021-07-01', 'Đạt', NULL);

-- Student 21IT001 - Newer student, fewer certificates
INSERT INTO `table_chungchi` (`masv`, `loaichungchi`, `tenchungchi`, `noicap`, `ngaycap`, `diem`, `ghichu`) VALUES
('21IT001', 'Giáo dục quốc phòng', 'Chứng chỉ GDQP-AN', 'Trường Quân sự Đà Nẵng', '2022-12-15', 'Đạt', NULL),
('21IT001', 'Giáo dục thể chất', 'Chứng chỉ GDTC', 'Trường ĐH Công nghệ Thông tin', '2023-06-20', 'Đạt', 'Đang học');
