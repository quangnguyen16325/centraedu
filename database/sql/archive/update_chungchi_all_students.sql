-- Update script: Add certificates for all K17, K18, K19, K20, K21 students
-- K17, K18: 3 certificates (Ngoại ngữ, GDQP, GDTC)
-- K19, K20, K21: 2 certificates (GDQP, GDTC)

-- First, clear existing data to avoid duplicates
DELETE FROM `table_chungchi`;

-- K17 Students - 3 certificates (Ngoại ngữ, GDQP, GDTC)
INSERT INTO `table_chungchi` (`masv`, `loaichungchi`, `tenchungchi`, `noicap`, `ngaycap`, `diem`, `ghichu`)
SELECT 
    masv,
    'Ngoại ngữ' as loaichungchi,
    CASE 
        WHEN MOD(id, 3) = 0 THEN 'TOEIC'
        WHEN MOD(id, 3) = 1 THEN 'IELTS'
        ELSE 'TOEFL iBT'
    END as tenchungchi,
    CASE 
        WHEN MOD(id, 3) = 0 THEN 'IIG Vietnam'
        WHEN MOD(id, 3) = 1 THEN 'British Council'
        ELSE 'ETS'
    END as noicap,
    DATE_ADD('2021-05-01', INTERVAL FLOOR(RAND() * 365) DAY) as ngaycap,
    CASE 
        WHEN MOD(id, 3) = 0 THEN CONCAT(500 + FLOOR(RAND() * 400), '')
        WHEN MOD(id, 3) = 1 THEN CONCAT(5.0 + RAND() * 2.5, '')
        ELSE CONCAT(70 + FLOOR(RAND() * 30), '')
    END as diem,
    'Đạt chuẩn đầu ra' as ghichu
FROM table_sinhvien
WHERE masv LIKE '17%';

INSERT INTO `table_chungchi` (`masv`, `loaichungchi`, `tenchungchi`, `noicap`, `ngaycap`, `diem`, `ghichu`)
SELECT 
    masv,
    'Giáo dục quốc phòng' as loaichungchi,
    'Chứng chỉ GDQP-AN' as tenchungchi,
    'Trường Quân sự Đà Nẵng' as noicap,
    DATE_ADD('2018-11-01', INTERVAL FLOOR(RAND() * 60) DAY) as ngaycap,
    'Đạt' as diem,
    'Hoàn thành khóa học' as ghichu
FROM table_sinhvien
WHERE masv LIKE '17%';

INSERT INTO `table_chungchi` (`masv`, `loaichungchi`, `tenchungchi`, `noicap`, `ngaycap`, `diem`, `ghichu`)
SELECT 
    masv,
    'Giáo dục thể chất' as loaichungchi,
    'Chứng chỉ GDTC' as tenchungchi,
    'Trường ĐH Công nghệ Thông tin' as noicap,
    DATE_ADD('2019-06-01', INTERVAL FLOOR(RAND() * 60) DAY) as ngaycap,
    'Đạt' as diem,
    'Hoàn thành 3 học kỳ' as ghichu
FROM table_sinhvien
WHERE masv LIKE '17%';

-- K18 Students - 3 certificates (Ngoại ngữ, GDQP, GDTC)
INSERT INTO `table_chungchi` (`masv`, `loaichungchi`, `tenchungchi`, `noicap`, `ngaycap`, `diem`, `ghichu`)
SELECT 
    masv,
    'Ngoại ngữ' as loaichungchi,
    CASE 
        WHEN MOD(id, 3) = 0 THEN 'TOEIC'
        WHEN MOD(id, 3) = 1 THEN 'IELTS'
        ELSE 'TOEFL iBT'
    END as tenchungchi,
    CASE 
        WHEN MOD(id, 3) = 0 THEN 'IIG Vietnam'
        WHEN MOD(id, 3) = 1 THEN 'British Council'
        ELSE 'ETS'
    END as noicap,
    DATE_ADD('2022-05-01', INTERVAL FLOOR(RAND() * 365) DAY) as ngaycap,
    CASE 
        WHEN MOD(id, 3) = 0 THEN CONCAT(500 + FLOOR(RAND() * 400), '')
        WHEN MOD(id, 3) = 1 THEN CONCAT(5.0 + RAND() * 2.5, '')
        ELSE CONCAT(70 + FLOOR(RAND() * 30), '')
    END as diem,
    'Đạt chuẩn đầu ra' as ghichu
FROM table_sinhvien
WHERE masv LIKE '18%';

INSERT INTO `table_chungchi` (`masv`, `loaichungchi`, `tenchungchi`, `noicap`, `ngaycap`, `diem`, `ghichu`)
SELECT 
    masv,
    'Giáo dục quốc phòng' as loaichungchi,
    'Chứng chỉ GDQP-AN' as tenchungchi,
    'Trường Quân sự Đà Nẵng' as noicap,
    DATE_ADD('2019-11-01', INTERVAL FLOOR(RAND() * 60) DAY) as ngaycap,
    'Đạt' as diem,
    'Hoàn thành khóa học' as ghichu
FROM table_sinhvien
WHERE masv LIKE '18%';

INSERT INTO `table_chungchi` (`masv`, `loaichungchi`, `tenchungchi`, `noicap`, `ngaycap`, `diem`, `ghichu`)
SELECT 
    masv,
    'Giáo dục thể chất' as loaichungchi,
    'Chứng chỉ GDTC' as tenchungchi,
    'Trường ĐH Công nghệ Thông tin' as noicap,
    DATE_ADD('2020-06-01', INTERVAL FLOOR(RAND() * 60) DAY) as ngaycap,
    'Đạt' as diem,
    'Hoàn thành 3 học kỳ' as ghichu
FROM table_sinhvien
WHERE masv LIKE '18%';

-- K19 Students - 2 certificates (GDQP, GDTC only)
INSERT INTO `table_chungchi` (`masv`, `loaichungchi`, `tenchungchi`, `noicap`, `ngaycap`, `diem`, `ghichu`)
SELECT 
    masv,
    'Giáo dục quốc phòng' as loaichungchi,
    'Chứng chỉ GDQP-AN' as tenchungchi,
    'Trường Quân sự Đà Nẵng' as noicap,
    DATE_ADD('2020-11-01', INTERVAL FLOOR(RAND() * 60) DAY) as ngaycap,
    'Đạt' as diem,
    NULL as ghichu
FROM table_sinhvien
WHERE masv LIKE '19%';

INSERT INTO `table_chungchi` (`masv`, `loaichungchi`, `tenchungchi`, `noicap`, `ngaycap`, `diem`, `ghichu`)
SELECT 
    masv,
    'Giáo dục thể chất' as loaichungchi,
    'Chứng chỉ GDTC' as tenchungchi,
    'Trường ĐH Công nghệ Thông tin' as noicap,
    DATE_ADD('2021-06-01', INTERVAL FLOOR(RAND() * 60) DAY) as ngaycap,
    'Đạt' as diem,
    NULL as ghichu
FROM table_sinhvien
WHERE masv LIKE '19%';

-- K20 Students - 2 certificates (GDQP, GDTC only)
INSERT INTO `table_chungchi` (`masv`, `loaichungchi`, `tenchungchi`, `noicap`, `ngaycap`, `diem`, `ghichu`)
SELECT 
    masv,
    'Giáo dục quốc phòng' as loaichungchi,
    'Chứng chỉ GDQP-AN' as tenchungchi,
    'Trường Quân sự Đà Nẵng' as noicap,
    DATE_ADD('2021-11-01', INTERVAL FLOOR(RAND() * 60) DAY) as ngaycap,
    'Đạt' as diem,
    NULL as ghichu
FROM table_sinhvien
WHERE masv LIKE '20%';

INSERT INTO `table_chungchi` (`masv`, `loaichungchi`, `tenchungchi`, `noicap`, `ngaycap`, `diem`, `ghichu`)
SELECT 
    masv,
    'Giáo dục thể chất' as loaichungchi,
    'Chứng chỉ GDTC' as tenchungchi,
    'Trường ĐH Công nghệ Thông tin' as noicap,
    DATE_ADD('2022-06-01', INTERVAL FLOOR(RAND() * 60) DAY) as ngaycap,
    'Đạt' as diem,
    NULL as ghichu
FROM table_sinhvien
WHERE masv LIKE '20%';

-- K21 Students - 2 certificates (GDQP, GDTC only)
INSERT INTO `table_chungchi` (`masv`, `loaichungchi`, `tenchungchi`, `noicap`, `ngaycap`, `diem`, `ghichu`)
SELECT 
    masv,
    'Giáo dục quốc phòng' as loaichungchi,
    'Chứng chỉ GDQP-AN' as tenchungchi,
    'Trường Quân sự Đà Nẵng' as noicap,
    DATE_ADD('2022-11-01', INTERVAL FLOOR(RAND() * 60) DAY) as ngaycap,
    'Đạt' as diem,
    NULL as ghichu
FROM table_sinhvien
WHERE masv LIKE '21%';

INSERT INTO `table_chungchi` (`masv`, `loaichungchi`, `tenchungchi`, `noicap`, `ngaycap`, `diem`, `ghichu`)
SELECT 
    masv,
    'Giáo dục thể chất' as loaichungchi,
    'Chứng chỉ GDTC' as tenchungchi,
    'Trường ĐH Công nghệ Thông tin' as noicap,
    DATE_ADD('2023-06-01', INTERVAL FLOOR(RAND() * 60) DAY) as ngaycap,
    'Đạt' as diem,
    NULL as ghichu
FROM table_sinhvien
WHERE masv LIKE '21%';

-- Verify the results
SELECT 
    LEFT(masv, 2) as khoa,
    loaichungchi,
    COUNT(*) as total
FROM table_chungchi
GROUP BY LEFT(masv, 2), loaichungchi
ORDER BY khoa, loaichungchi;
