/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `dotnhapdiem`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `dotnhapdiem` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tendot` varchar(255) DEFAULT NULL,
  `idlop` text DEFAULT NULL,
  `trongso` varchar(255) DEFAULT NULL,
  `ngaybatdau` date DEFAULT NULL,
  `ngayketthuc` date DEFAULT NULL,
  `namhoc` int(11) DEFAULT NULL,
  `hocky` int(11) DEFAULT NULL,
  `trangthai` tinyint(4) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `giaotrinh`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `giaotrinh` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tengiaotrinh` varchar(255) DEFAULT NULL,
  `id_gv` int(11) DEFAULT NULL,
  `hocphan` varchar(255) DEFAULT NULL,
  `mota` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `trangthai` tinyint(4) DEFAULT NULL,
  `remember_token` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `khaosat_cauhoi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `khaosat_cauhoi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cauhoi` text CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `mau_id` int(11) DEFAULT NULL,
  `loai` tinyint(4) DEFAULT NULL,
  `namhoc` int(11) DEFAULT NULL,
  `hocky` int(11) DEFAULT NULL,
  `trangthai` tinyint(4) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `khaosat_loai`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `khaosat_loai` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tenloai` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `khaosat_mau`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `khaosat_mau` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tenmau` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `namhoc` int(11) DEFAULT NULL,
  `hocky` int(11) DEFAULT NULL,
  `trangthai` tinyint(4) DEFAULT 0,
  `updated_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `mota` text DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `role` tinyint(4) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `khaosat_mautraloi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `khaosat_mautraloi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `mau_id` int(11) DEFAULT NULL,
  `dapan` varchar(600) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `khaosat_traloi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `khaosat_traloi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `masv` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `mau_id` int(11) DEFAULT 0,
  `traloi` text CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `tuluan` text CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `idlop` int(11) DEFAULT NULL,
  `id_gv` int(11) DEFAULT NULL,
  `namhoc` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `hocky` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `sinhvien_test`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sinhvien_test` (
  `masv` varchar(255) DEFAULT NULL,
  `diem` varchar(255) DEFAULT NULL,
  `loai` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_audit_trail`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_audit_trail` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_email` varchar(150) DEFAULT NULL COMMENT 'Email người thực hiện',
  `action` varchar(100) NOT NULL COMMENT 'Tên action/method',
  `module` varchar(150) NOT NULL COMMENT 'Handler hoặc Service thực hiện',
  `context` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Dữ liệu ngữ cảnh (id, masv, ...)' CHECK (json_valid(`context`)),
  `ip` varchar(45) DEFAULT NULL COMMENT 'IP address',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `table_audit_trail_user_email_index` (`user_email`),
  KEY `table_audit_trail_action_index` (`action`),
  KEY `table_audit_trail_created_at_index` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_baidanhgia`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_baidanhgia` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ten_baidanhgia` varchar(255) DEFAULT NULL,
  `id_thanhphandanhgia` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_baonghi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_baonghi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_lhp` int(11) DEFAULT NULL,
  `thoidiembaonghi` datetime DEFAULT NULL,
  `ngaybaonghi` datetime DEFAULT NULL,
  `sotietnghi` varchar(255) DEFAULT NULL,
  `lydo` tinytext CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `huy` bit(1) DEFAULT b'0',
  `thanhtra_id` int(11) DEFAULT NULL,
  `daotao_nhandon` int(11) DEFAULT 0,
  `daotao_nhandon_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=sjis COLLATE=sjis_japanese_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_chuandaura_chung`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_chuandaura_chung` (
  `id_cdr_chung` int(11) NOT NULL AUTO_INCREMENT,
  `ten_plo` int(11) DEFAULT NULL,
  `noidung_cdr_chung` varchar(255) DEFAULT NULL,
  `id_khungchuongtrinh` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_cdr_chung`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_chuandaura_chung_chitiet`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_chuandaura_chung_chitiet` (
  `id_cdr_chitiet` int(11) NOT NULL AUTO_INCREMENT,
  `noidung_cdr_chitiet` varchar(255) DEFAULT NULL,
  `id_cdr_chung` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_cdr_chitiet`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_chuandaura_monhoc`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_chuandaura_monhoc` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `stt` int(11) DEFAULT NULL,
  `noi_dung` text DEFAULT NULL,
  `id_hocphan` int(11) DEFAULT NULL,
  `khungchuongtrinh` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_chungchi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_chungchi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `masv` varchar(20) NOT NULL COMMENT 'M?? sinh vi??n',
  `loaichungchi` varchar(100) NOT NULL COMMENT 'Lo???i ch???ng ch??? (Ngo???i ng???, GDQP, GDTC, Tin h???c, ...)',
  `tenchungchi` varchar(255) NOT NULL COMMENT 'T??n ch???ng ch??? c??? th???',
  `noicap` varchar(255) DEFAULT NULL COMMENT 'N??i c???p',
  `ngaycap` date DEFAULT NULL COMMENT 'Ng??y c???p',
  `diem` varchar(50) DEFAULT NULL COMMENT '??i???m/K???t qu???',
  `ghichu` text DEFAULT NULL COMMENT 'Ghi ch??',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_masv` (`masv`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='B???ng l??u ch???ng ch??? c???a sinh vi??n';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_cms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_cms` (
  `CmsID` int(11) NOT NULL AUTO_INCREMENT,
  `UserID` int(11) DEFAULT NULL,
  `CategoryID` int(11) DEFAULT NULL,
  `Title_l0` varchar(254) DEFAULT NULL,
  `Slug_l0` varchar(254) DEFAULT NULL,
  `Content_l0` text DEFAULT NULL,
  `Attachment` mediumtext DEFAULT NULL,
  `Status` tinyint(1) DEFAULT 0,
  `Star` bit(1) DEFAULT NULL,
  `ViewedCount` int(11) DEFAULT 0,
  `DateCreated` datetime DEFAULT NULL,
  `DateUpdated` datetime DEFAULT NULL,
  PRIMARY KEY (`CmsID`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_cms_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_cms_categories` (
  `CategoryID` int(11) NOT NULL AUTO_INCREMENT,
  `CategoryName` varchar(254) DEFAULT NULL,
  `Name_l0` varchar(255) DEFAULT NULL,
  `slug` varchar(254) DEFAULT NULL,
  `Index` int(11) DEFAULT NULL,
  `allowed_roles` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`allowed_roles`)),
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`CategoryID`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_cms_page`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_cms_page` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` longtext DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `table_cms_page_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_congvan_congvanden`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_congvan_congvanden` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_loai_cong_van` int(10) unsigned NOT NULL,
  `abstract` text NOT NULL,
  `summary` text DEFAULT NULL,
  `release_date` date NOT NULL,
  `effective_date` date NOT NULL,
  `receive_date` date NOT NULL,
  `deadline` date DEFAULT NULL,
  `deadline2` date DEFAULT NULL,
  `signed_by` varchar(191) DEFAULT NULL,
  `index` varchar(191) NOT NULL,
  `local_index` int(11) DEFAULT NULL,
  `type` int(11) NOT NULL,
  `id_noi_ban_hanh` int(10) unsigned NOT NULL,
  `photo` bit(1) DEFAULT b'0',
  `nam` int(11) DEFAULT 2021,
  `trangthai` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `table_congvan_congvanden_id_loai_cong_van_foreign` (`id_loai_cong_van`) USING BTREE,
  KEY `table_congvan_congvanden_id_noi_ban_hanh_foreign` (`id_noi_ban_hanh`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_congvan_dbcl`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_congvan_dbcl` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_loai_cong_van` int(10) unsigned NOT NULL,
  `abstract` text NOT NULL,
  `summary` text DEFAULT NULL,
  `release_date` date NOT NULL,
  `effective_date` date NOT NULL,
  `receive_date` date NOT NULL,
  `deadline` date DEFAULT NULL,
  `signed_by` varchar(191) DEFAULT NULL,
  `index` varchar(191) NOT NULL,
  `local_index` int(11) DEFAULT NULL,
  `type` int(11) NOT NULL,
  `id_noi_ban_hanh` int(10) unsigned NOT NULL,
  `nhomchuyentrach` int(11) DEFAULT 0,
  `tieuchuan_id` int(11) DEFAULT NULL,
  `nam` int(11) DEFAULT NULL,
  `trangthai` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_congvan_docpermission`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_congvan_docpermission` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_cong_van_den` int(10) unsigned NOT NULL,
  `id_user` int(10) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `type` int(11) DEFAULT 0,
  `id_donvi` int(11) DEFAULT NULL,
  `ghichu` varchar(255) DEFAULT '',
  PRIMARY KEY (`id`) USING BTREE,
  KEY `table_congvan_docpermission_id_cong_van_den_foreign` (`id_cong_van_den`) USING BTREE,
  KEY `table_congvan_docpermission_id_user_foreign` (`id_user`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_congvan_files`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_congvan_files` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `id_cong_van` int(10) unsigned NOT NULL,
  `filename` varchar(191) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `table_congvan_files_id_cong_van_foreign` (`id_cong_van`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_congvan_loaicongvan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_congvan_loaicongvan` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `index` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_congvan_minhchung`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_congvan_minhchung` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_loai_cong_van` int(10) unsigned NOT NULL,
  `abstract` text NOT NULL,
  `summary` text DEFAULT NULL,
  `release_date` date NOT NULL,
  `effective_date` date NOT NULL,
  `receive_date` date NOT NULL,
  `deadline` date DEFAULT NULL,
  `signed_by` varchar(191) DEFAULT NULL,
  `index` varchar(191) NOT NULL,
  `local_index` int(11) DEFAULT NULL,
  `type` int(11) NOT NULL,
  `id_noi_ban_hanh` int(10) unsigned NOT NULL,
  `nhomchuyentrach` int(11) DEFAULT 0,
  `tieuchuan_id` int(11) DEFAULT NULL,
  `nam` int(11) DEFAULT NULL,
  `trangthai` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_congvan_noibanhanh`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_congvan_noibanhanh` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `parent` int(11) DEFAULT NULL,
  `index` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_congvan_permission`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_congvan_permission` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_congvan` int(11) DEFAULT NULL,
  `id_phong` int(11) DEFAULT NULL,
  `type` int(11) DEFAULT 0,
  `thoigian` datetime DEFAULT NULL,
  `thoigianhoanthanh` datetime DEFAULT NULL,
  `minhchung` varchar(255) DEFAULT NULL,
  `trangthai` bit(1) DEFAULT b'0',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_congvan_report`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_congvan_report` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_task` int(10) unsigned NOT NULL,
  `summary` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_congvan_reportfiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_congvan_reportfiles` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `filename` varchar(191) NOT NULL,
  `id_report` int(10) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_congvan_smalltasks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_congvan_smalltasks` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_department` int(10) unsigned NOT NULL,
  `id_user_to` int(10) unsigned NOT NULL,
  `id_cong_van_den` int(10) unsigned NOT NULL,
  `content` text DEFAULT NULL,
  `deadline` date NOT NULL,
  `status` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `table_congvan_smalltasks_id_department_foreign` (`id_department`) USING BTREE,
  KEY `table_congvan_smalltasks_id_user_to_foreign` (`id_user_to`) USING BTREE,
  KEY `table_congvan_smalltasks_id_cong_van_den_foreign` (`id_cong_van_den`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_dangkytinchi_dot`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_dangkytinchi_dot` (
  `id` int(11) NOT NULL,
  `tendotdangky` varchar(255) DEFAULT NULL,
  `loaidangky` varchar(255) DEFAULT NULL,
  `namhoc` int(11) DEFAULT NULL,
  `hocky` int(11) DEFAULT NULL,
  `ngaybatdau` date DEFAULT NULL,
  `ngayketthuc` date DEFAULT NULL,
  `ghichu` varchar(500) DEFAULT NULL,
  `status` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_dangkytinchi_dot_nganh`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_dangkytinchi_dot_nganh` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `dot_id` int(11) DEFAULT NULL,
  `khoahoc_id` int(11) DEFAULT NULL,
  `nganh_id` int(11) DEFAULT NULL,
  `thoigianbatdau` datetime DEFAULT NULL,
  `thoigianketthuc` datetime DEFAULT NULL,
  `thoigiantoantruongbatdau` datetime DEFAULT NULL,
  `thoigiantoantruongketthuc` datetime DEFAULT NULL,
  `thoigianhieuchinhbatdau` datetime DEFAULT NULL,
  `thoigianhieuchinhketthuc` datetime DEFAULT NULL,
  `batbuoc_combo` int(11) DEFAULT 0,
  `chohoc_caithien` int(11) DEFAULT 1,
  `dangkychung_combo` int(11) DEFAULT 0,
  `array_combo` varchar(255) DEFAULT NULL,
  `array_monchung` varchar(255) DEFAULT NULL,
  `array_tuchon` varchar(255) DEFAULT '',
  `array_toantruong` varchar(255) DEFAULT '',
  `server` varchar(255) DEFAULT NULL,
  `ghichu` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_danhgiahocphan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_danhgiahocphan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `phuongphapdanhgia` varchar(255) DEFAULT NULL,
  `trongsobaidanhgia` int(11) DEFAULT NULL,
  `cdr_hocphan` varchar(255) DEFAULT NULL,
  `id_baidanhgia` int(11) DEFAULT NULL,
  `id_baidanhgia_parent` int(11) DEFAULT NULL,
  `id_hocphan` int(11) DEFAULT NULL,
  `khungchuongtrinh` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_danhgiarenluyen`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_danhgiarenluyen` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `masv` varchar(255) DEFAULT NULL,
  `hocky` int(11) DEFAULT NULL,
  `namhoc` varchar(255) DEFAULT NULL,
  `diem` int(11) DEFAULT NULL,
  `xeploai` varchar(20) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_daybu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_daybu` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_lhp` int(11) DEFAULT NULL,
  `tiet` tinytext CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `phong` int(11) DEFAULT NULL,
  `thoidiembaobu` datetime DEFAULT NULL,
  `ngaybaobu` datetime DEFAULT NULL,
  `huy` int(11) DEFAULT 0,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=sjis COLLATE=sjis_japanese_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_decuongchitiet`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_decuongchitiet` (
  `id_decuong` int(11) NOT NULL AUTO_INCREMENT,
  `id_hocphan` int(11) DEFAULT NULL,
  `phanbo_lythuyet` int(11) DEFAULT NULL,
  `phanbo_baitap` int(11) DEFAULT NULL,
  `phanbo_thuchanh` int(11) DEFAULT NULL,
  `phanbo_tuhoc` int(11) DEFAULT NULL,
  `giangvienphutrach_id` int(11) DEFAULT NULL,
  `gv_daycung` varchar(50) DEFAULT NULL,
  `khoaphutrach` int(11) DEFAULT NULL,
  `loaihocphan` int(11) DEFAULT NULL,
  `khoikienthuc` int(11) DEFAULT NULL,
  `mota_tomtat` text DEFAULT NULL,
  `muctieu_kienthuc` text DEFAULT NULL,
  `muctieu_kynang` text DEFAULT NULL,
  `muctieu_thaido` text DEFAULT NULL,
  `nhiemvu` text DEFAULT NULL,
  `tailieuthamkhao_giaotrinh` text DEFAULT NULL,
  `tailieuthamkhao_sach` text DEFAULT NULL,
  `ngaypheduyet` int(11) DEFAULT NULL,
  `khungchuongtrinh` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_decuong`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_decuongchitiet_baidanhgia`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_decuongchitiet_baidanhgia` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ten_baidanhgia` varchar(255) DEFAULT NULL,
  `id_thanhphandanhgia` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_decuongchitiet_moilienhe_clo_pi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_decuongchitiet_moilienhe_clo_pi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_chuandaura_chung_chitiet` int(11) DEFAULT NULL,
  `id_chuandaura_monhoc` int(11) DEFAULT NULL,
  `mucdo` int(11) DEFAULT NULL,
  `id_hocphan` int(11) DEFAULT NULL,
  `khungchuongtrinh` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_decuongchitiet_moilienhe_clo_plo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_decuongchitiet_moilienhe_clo_plo` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_chuandaura_chung` int(11) DEFAULT NULL,
  `id_chuandaura_monhoc` int(11) DEFAULT NULL,
  `mucdo` int(11) DEFAULT NULL,
  `id_hocphan` int(11) DEFAULT NULL,
  `khungchuongtrinh` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_decuongchitiet_thanhphandanhgia`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_decuongchitiet_thanhphandanhgia` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ten_thanhphandanhgia` varchar(255) DEFAULT NULL,
  `id_baidanhgia` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_diemdanh`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_diemdanh` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `masv` varchar(255) NOT NULL,
  `idlop` int(11) NOT NULL,
  `ngaynghi` datetime NOT NULL,
  `ghichu` text NOT NULL,
  `trangthai` tinyint(1) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_doan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_doan` (
  `doan_chitiet_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `sv_lophocphan_id` int(11) NOT NULL,
  `nhom` varchar(255) DEFAULT NULL,
  `tendetai` varchar(255) NOT NULL,
  `ketquadukien` tinytext DEFAULT NULL,
  `dinhhuong` varchar(255) DEFAULT NULL,
  `filedecuong` varchar(255) NOT NULL,
  `xacnhandecuong` tinyint(1) NOT NULL,
  `filebaocao` varchar(255) NOT NULL,
  `ghichu` varchar(255) DEFAULT NULL,
  `urlmanguon` text DEFAULT NULL,
  `chophepbaove` tinyint(1) NOT NULL DEFAULT 1,
  `trangthai` tinyint(1) NOT NULL,
  `hoidong_id` int(11) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`doan_chitiet_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_doan_caidat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_doan_caidat` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `doan_id` int(10) unsigned DEFAULT NULL,
  `thoigianxacnhan` datetime NOT NULL,
  `thoigiannop` datetime NOT NULL,
  `yeucau` tinytext DEFAULT NULL,
  `dinhhuong` tinytext DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_doan_dot`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_doan_dot` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ten` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `id_hocphan` int(11) DEFAULT NULL,
  `ngaybatdau` date DEFAULT NULL,
  `ngayketthuc` date DEFAULT NULL,
  `namhoc` int(11) DEFAULT NULL,
  `hocky` int(11) DEFAULT NULL,
  `trangthai` tinyint(4) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_doan_hoidong`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_doan_hoidong` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `dot_id` int(11) DEFAULT NULL,
  `ten` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `phong_id` int(11) DEFAULT NULL,
  `online` varchar(255) DEFAULT NULL,
  `ngaybatdau` datetime DEFAULT NULL,
  `ngayketthuc` datetime DEFAULT NULL,
  `giovaosang` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `tiet` varchar(255) DEFAULT NULL,
  `thanhvien1` int(11) DEFAULT NULL,
  `thanhvien2` int(11) DEFAULT NULL,
  `thanhvien3` int(11) DEFAULT NULL,
  `thanhvien4` int(11) DEFAULT NULL,
  `thanhvien5` int(11) DEFAULT NULL,
  `trangthai` int(11) DEFAULT 0,
  `khaothi_sokhop` datetime DEFAULT NULL,
  `daotao_sokhop` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_don`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_don` (
  `don_id` int(11) NOT NULL AUTO_INCREMENT,
  `masv` varchar(7) NOT NULL,
  `maudon_id` int(11) NOT NULL,
  `thoigiantao` date DEFAULT NULL,
  `thoigiantiepnhan` date DEFAULT NULL,
  `thoigianduyet` date DEFAULT NULL,
  `thoigianhethan` date DEFAULT NULL,
  `thoigianhennhan` varchar(255) DEFAULT NULL,
  `thoigiannhan` varchar(255) DEFAULT NULL,
  `trangthai` int(11) DEFAULT 0,
  `ghichu` varchar(255) DEFAULT NULL,
  `chuyenvien_id` int(11) DEFAULT NULL,
  `danhan` int(10) unsigned zerofill DEFAULT NULL,
  `thoigianhoanthanh` date DEFAULT NULL,
  `lydo` varchar(255) DEFAULT NULL,
  `chuyentiep` int(11) DEFAULT 0,
  `phongban_xuly` int(11) DEFAULT NULL,
  `hoanthanh` int(11) DEFAULT 0,
  `hocky` tinyint(4) DEFAULT NULL,
  `namhoc` tinyint(4) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`don_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_don_chitiet`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_don_chitiet` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `don_id` int(11) NOT NULL,
  `truong_id` int(11) NOT NULL,
  `noidung` text NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_don_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_don_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `don_id` int(11) NOT NULL,
  `thoigian` datetime NOT NULL,
  `trangthai` int(11) NOT NULL,
  `noidung` text NOT NULL,
  `an` int(11) DEFAULT 0,
  `chuyenvien_id` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_don_trangthai`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_don_trangthai` (
  `id` int(11) NOT NULL,
  `tentrangthai` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_donvi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_donvi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tendonvi` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `sdt` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `trangthai` tinyint(4) DEFAULT 0,
  `is_tg` tinyint(4) DEFAULT 0,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_donvi_chucvuchinhquyen`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_donvi_chucvuchinhquyen` (
  `id` int(11) NOT NULL,
  `chucvuchinhquyen` varchar(255) DEFAULT NULL,
  `heso` float DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_donvi_chucvudoanthe`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_donvi_chucvudoanthe` (
  `id` int(11) NOT NULL,
  `chucvudoanthe` varchar(255) DEFAULT NULL,
  `heso` float DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_donvi_hesoluong`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_donvi_hesoluong` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_gv` varchar(255) DEFAULT NULL,
  `hesoluong` float DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_donvi_phongban`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_donvi_phongban` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tenphongkhoa` varchar(255) DEFAULT NULL,
  `duplicate` bit(1) DEFAULT NULL,
  `index` int(11) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `donvi` varchar(255) DEFAULT NULL,
  `phutrach_id` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_dotnhapdiem`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_dotnhapdiem` (
  `id` int(11) NOT NULL,
  `ten` varchar(255) DEFAULT NULL,
  `hocky` int(11) DEFAULT NULL,
  `namhoc` int(11) DEFAULT NULL,
  `ngaybatdau` date DEFAULT NULL,
  `ngayketthuc` date DEFAULT NULL,
  `cotnhapdiem` varchar(255) DEFAULT NULL,
  `ghichu` text DEFAULT NULL,
  `deactive` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_drl_danhgiachitiet`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_drl_danhgiachitiet` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `HocKy_Id` bigint(20) unsigned DEFAULT NULL,
  `MaSV` varchar(255) DEFAULT NULL,
  `SinhVienDanhGia` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `CanBoLopDanhGia` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `TongSoDiem` bigint(20) unsigned DEFAULT NULL,
  `TongSoDiemSinhVien` bigint(20) unsigned DEFAULT NULL,
  `SinhVienDuyet` tinyint(1) NOT NULL DEFAULT 0,
  `CanBoLopDuyet` tinyint(1) NOT NULL DEFAULT 0,
  `GiangVienDuyet` tinyint(1) NOT NULL DEFAULT 0,
  `KhoaDuyet` tinyint(1) NOT NULL DEFAULT 0,
  `GiangVienNhanXet` varchar(255) NOT NULL DEFAULT '',
  `CanBoLopNhanXet` varchar(255) NOT NULL DEFAULT '',
  `KhoaNhanXet` varchar(255) NOT NULL DEFAULT '',
  `YKienSinhVien` varchar(255) NOT NULL DEFAULT '',
  `GhiChu` varchar(255) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `n_deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `danhgiachitiet_hocky_id_masv_n_deleted_at_unique` (`HocKy_Id`,`MaSV`,`n_deleted_at`) USING BTREE,
  KEY `danhgiachitiet_id_index` (`id`) USING BTREE,
  KEY `danhgiachitiet_hocky_id_index` (`HocKy_Id`) USING BTREE,
  KEY `danhgiachitiet_masv_index` (`MaSV`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_drl_dm_dotdanhgia`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_drl_dm_dotdanhgia` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `HocKy_Id` bigint(20) unsigned NOT NULL,
  `MauTieuChi_Id` bigint(20) unsigned DEFAULT NULL,
  `HienHanh` tinyint(1) NOT NULL DEFAULT 0,
  `Khoa` tinyint(1) NOT NULL DEFAULT 0,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `n_deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `dm_dotdanhgia_hocky_id_n_deleted_at_unique` (`HocKy_Id`,`n_deleted_at`) USING BTREE,
  KEY `dm_dotdanhgia_mautieuchi_id_foreign` (`MauTieuChi_Id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_drl_dm_mautieuchi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_drl_dm_mautieuchi` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `TenMauTieuChi` varchar(255) NOT NULL,
  `TenKhongDau` varchar(255) NOT NULL DEFAULT '',
  `TongSoDiem` int(11) NOT NULL DEFAULT 100,
  `PhatHanh` tinyint(1) NOT NULL DEFAULT 0,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_drl_tieuchichitiet`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_drl_tieuchichitiet` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `MauTieuChi_Id` bigint(20) unsigned NOT NULL,
  `TenTieuChi` longtext NOT NULL,
  `TenKhongDau` longtext DEFAULT NULL,
  `SoDiem` int(11) NOT NULL DEFAULT 0,
  `isDiemHocTap` tinyint(1) NOT NULL DEFAULT 0,
  `Css` longtext DEFAULT NULL,
  `_lft` int(10) unsigned NOT NULL DEFAULT 0,
  `_rgt` int(10) unsigned NOT NULL DEFAULT 0,
  `parent_id` int(10) unsigned DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `tieuchichitiet__lft__rgt_parent_id_index` (`_lft`,`_rgt`,`parent_id`) USING BTREE,
  KEY `tieuchichitiet_mautieuchi_id_foreign` (`MauTieuChi_Id`) USING BTREE,
  KEY `tieuchichitiet_id_index` (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_giangvien`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_giangvien` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `ma_gv` varchar(255) NOT NULL,
  `hodem` varchar(255) NOT NULL,
  `ten` varchar(255) NOT NULL,
  `donvi_id` int(11) DEFAULT NULL,
  `is_gv` tinyint(4) DEFAULT NULL,
  `phongban_id` int(11) DEFAULT NULL,
  `doanthe_id` varchar(255) DEFAULT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `ngaysinh` datetime NOT NULL,
  `phone` varchar(255) NOT NULL,
  `phone_cq` varchar(255) DEFAULT NULL,
  `chucdanh` varchar(255) NOT NULL,
  `ngach` varchar(255) DEFAULT NULL,
  `chuc_doanthe` varchar(255) DEFAULT NULL,
  `chuc_chinhquyen` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `avatar_url` varchar(500) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `scv` varchar(255) DEFAULT NULL,
  `scholar` text DEFAULT NULL,
  `fields` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `email_2` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_giangvien_bonhiem`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_giangvien_bonhiem` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ma_gv` varchar(255) DEFAULT NULL,
  `chucvuhientai_id` int(11) DEFAULT NULL,
  `ngaybonhiem` date DEFAULT NULL,
  `ngaykt_bonhiem` date DEFAULT NULL,
  `cvkiemnhiem` varchar(255) DEFAULT NULL,
  `cvcaonhat` varchar(255) DEFAULT NULL,
  `hspc` float DEFAULT NULL,
  `soquyetdinh` varchar(255) DEFAULT NULL,
  `dinhkem_quyetdinh` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_giangvien_chitiet`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_giangvien_chitiet` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ma_gv` varchar(255) DEFAULT NULL,
  `cmnd` varchar(255) DEFAULT NULL,
  `ngaycap` date DEFAULT NULL,
  `noicap` varchar(255) DEFAULT NULL,
  `gioitinh` tinyint(4) DEFAULT NULL,
  `dantoc` int(11) DEFAULT NULL,
  `tongiao` int(11) DEFAULT NULL,
  `uutien_giadinh` int(11) DEFAULT NULL,
  `uutien_banthan` int(11) DEFAULT NULL,
  `honnhan` int(11) DEFAULT NULL,
  `xuatthan` int(11) DEFAULT NULL,
  `tranthailamviec` int(11) DEFAULT NULL,
  `ngaysinh` date DEFAULT NULL,
  `noisinh` varchar(255) DEFAULT NULL,
  `quequan_tinhthanh` int(11) DEFAULT NULL,
  `quequan_quanhuyen` int(11) DEFAULT NULL,
  `quequan_xaphuong` varchar(255) DEFAULT NULL,
  `thuongtru` varchar(255) DEFAULT NULL,
  `noiohiennay` varchar(255) DEFAULT NULL,
  `ngayvaodang` date DEFAULT NULL,
  `ngaychinhthuc` date DEFAULT NULL,
  `chucvudang_id` int(11) DEFAULT NULL,
  `chucvudoanthe_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_giangvien_chucdanh`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_giangvien_chucdanh` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ma_gv` varchar(255) DEFAULT NULL,
  `ngachcc` int(11) DEFAULT NULL,
  `mangach` int(11) DEFAULT NULL,
  `bacluong` int(11) DEFAULT NULL,
  `hesoluong` float DEFAULT NULL,
  `heso85` tinyint(4) DEFAULT NULL,
  `moctinhnangluong` date DEFAULT NULL,
  `huongtungay` date DEFAULT NULL,
  `thamnien_nhagiao` date DEFAULT NULL,
  `vuotkhung` float DEFAULT NULL,
  `loaicongchuc_id` int(11) DEFAULT NULL,
  `pc_thuhut` float DEFAULT NULL,
  `pc_dochai` float DEFAULT NULL,
  `pc_uudai` float DEFAULT NULL,
  `hspc_trachnhiem` float DEFAULT NULL,
  `pc_khac` float DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_giangvien_chucnang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_giangvien_chucnang` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_gv` int(10) unsigned NOT NULL,
  `chucnangquanly` text DEFAULT NULL,
  `chucnanggiangday` text DEFAULT NULL,
  `chucnangnghiencuukhoahoc` text DEFAULT NULL,
  `chucnangphucvucongdong` text DEFAULT NULL,
  `dateUpdated` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_giangvien_hopdong`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_giangvien_hopdong` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ma_gv` varchar(255) DEFAULT NULL,
  `ngaytuyendung` date DEFAULT NULL,
  `congviec` int(11) DEFAULT NULL,
  `ngaybonhiem` date DEFAULT NULL,
  `donvisinhhoat` int(11) DEFAULT NULL,
  `loaihopdong` int(11) DEFAULT NULL,
  `ngayki` date DEFAULT NULL,
  `ngaybatdau` date DEFAULT NULL,
  `ngayhethan` date DEFAULT NULL,
  `dinhkem_qdtd` varchar(255) DEFAULT NULL,
  `ma_bh` varchar(255) DEFAULT NULL,
  `nghi_bhxh` varchar(255) DEFAULT NULL,
  `lienket_scv` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_giangvien_trinhdo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_giangvien_trinhdo` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ma_gv` varchar(255) DEFAULT NULL,
  `trinhdodaotao` int(11) DEFAULT NULL,
  `khoinganh` int(11) DEFAULT NULL,
  `linhvuc` int(11) DEFAULT NULL,
  `chuyennganh` int(11) DEFAULT NULL,
  `hinhthucdaotao` int(11) DEFAULT NULL,
  `quocgia` int(11) DEFAULT NULL,
  `cosodaotao` varchar(255) DEFAULT NULL,
  `namtotnghiep` varchar(255) DEFAULT NULL,
  `chucdanh` int(11) DEFAULT NULL,
  `namcongnhan_chucdanh` varchar(255) DEFAULT NULL,
  `danhhieunhagiao` int(11) DEFAULT NULL,
  `namcongnhan_danhhieunhagiao` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_giangvien_trinhdolyluan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_giangvien_trinhdolyluan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ma_gv` varchar(255) DEFAULT NULL,
  `trinhdo_chinhtri` varchar(255) DEFAULT NULL,
  `ngoaingu_id` int(11) DEFAULT NULL,
  `ngoaingukhac_id` int(11) DEFAULT NULL,
  `trinhdongoaingu_id` int(11) DEFAULT NULL,
  `mota_trinhdongoaingu` text DEFAULT NULL,
  `trinhdotinhoc_id` int(11) DEFAULT NULL,
  `trinhdoqlnhanuoc_id` int(11) DEFAULT NULL,
  `trinhdoqlgiaoduc_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_gvcn_duyetdangky`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_gvcn_duyetdangky` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `namhoc` int(11) DEFAULT NULL,
  `hocky` int(11) DEFAULT NULL,
  `masv` varchar(255) DEFAULT NULL,
  `ngayxacnhan` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_gvcn_noidungdukien`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_gvcn_noidungdukien` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `namhoc` int(11) DEFAULT NULL,
  `hocky` int(11) DEFAULT NULL,
  `thang` int(11) DEFAULT NULL,
  `noidung` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_hoanthi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_hoanthi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `masv` varchar(190) DEFAULT NULL,
  `namhoc` int(11) DEFAULT NULL,
  `hocky` int(11) DEFAULT NULL,
  `idlop` int(11) DEFAULT NULL,
  `lydo` text DEFAULT NULL,
  `loai` tinyint(4) DEFAULT 0,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_hocphan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_hocphan` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `mahocphan` varchar(255) NOT NULL,
  `tenhocphan` varchar(255) NOT NULL,
  `soTC` int(11) NOT NULL,
  `trangthai` tinyint(1) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `khoa` varchar(255) DEFAULT NULL,
  `ghichu` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_hocphan_loai`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_hocphan_loai` (
  `id` int(11) NOT NULL,
  `type` int(11) DEFAULT NULL,
  `values` varchar(255) DEFAULT NULL,
  `description` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_hocphan_noidung`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_hocphan_noidung` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_hocphan` int(11) DEFAULT NULL,
  `id_lhp` varchar(11) DEFAULT NULL,
  `buoi` int(11) DEFAULT NULL,
  `noidung_chuong` text DEFAULT NULL,
  `trangthai` int(11) DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_hocphan_noidung_tailieu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_hocphan_noidung_tailieu` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_noidung` int(10) unsigned NOT NULL,
  `ten_file` varchar(255) NOT NULL,
  `duong_dan` varchar(255) NOT NULL,
  `kich_thuoc` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_hocphi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_hocphi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `masv` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `hocphan_id` int(11) DEFAULT NULL,
  `lanhoc` int(11) DEFAULT NULL,
  `hocky` int(11) DEFAULT NULL,
  `namhoc` int(11) DEFAULT NULL,
  `sobienlai` varchar(30) DEFAULT NULL,
  `hocky_thuhocphi` int(11) DEFAULT NULL,
  `namhoc_thuhocphi` int(11) DEFAULT NULL,
  `ngaythu` datetime DEFAULT NULL,
  `nguoithu` int(11) DEFAULT NULL,
  `dathu` tinyint(4) DEFAULT NULL,
  `trangthai` tinyint(4) DEFAULT 0,
  `lophocphan_id` int(11) DEFAULT NULL,
  `sotien` int(11) DEFAULT 0,
  `khoanthu_id` int(11) DEFAULT NULL,
  `ghichu` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_hocphi_bhyt`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_hocphi_bhyt` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `masv` varchar(255) DEFAULT NULL,
  `namhoc` int(11) DEFAULT NULL,
  `hocky` int(11) DEFAULT NULL,
  `diengiai` varchar(255) DEFAULT NULL,
  `sotien` int(11) DEFAULT 0,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_hocphi_dongia`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_hocphi_dongia` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `namhoc` int(11) DEFAULT NULL,
  `hocky` int(11) DEFAULT NULL,
  `nganh_id` int(11) DEFAULT NULL,
  `linhvuc` int(11) DEFAULT NULL,
  `id_khoahoc` int(11) DEFAULT NULL,
  `id_htdaotao` int(11) DEFAULT NULL,
  `dongia_hocmoi` int(11) DEFAULT NULL,
  `dongia_hoclai` int(11) DEFAULT NULL,
  `giam` int(11) DEFAULT NULL,
  `ghichu` text DEFAULT NULL,
  `DateUpdated` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_hocphi_dongia_linhvuc`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_hocphi_dongia_linhvuc` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `ten_linhvuc` varchar(255) NOT NULL,
  `mota` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_hocphi_dongia_pdf`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_hocphi_dongia_pdf` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `namhoc` int(11) DEFAULT NULL,
  `ghichu` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_hocphi_giahan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_hocphi_giahan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `masv` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `thoigian` datetime DEFAULT NULL,
  `namhoc` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `hocky` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_hocphi_giam`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_hocphi_giam` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `masv` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `hocky` int(11) DEFAULT NULL,
  `namhoc` int(11) DEFAULT NULL,
  `tiengiam` int(11) DEFAULT NULL,
  `ghichu` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=sjis COLLATE=sjis_japanese_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_hocphi_hoadon`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_hocphi_hoadon` (
  `mauso` varchar(255) DEFAULT NULL,
  `kihieu` varchar(255) DEFAULT NULL,
  `sohoadon` int(11) DEFAULT NULL,
  `dongia_hocmoi` double DEFAULT NULL,
  `dongia_hoclai` double DEFAULT NULL,
  `id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_hocphi_loaikhoanthu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_hocphi_loaikhoanthu` (
  `id` int(10) unsigned NOT NULL,
  `tenkhoanthu` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `makhoanthu` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `kihieu` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `masothue` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `mauso` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `noidung` text CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `sohoadon` varchar(255) DEFAULT NULL,
  `sotien` varchar(255) DEFAULT NULL,
  `namhoc` int(11) DEFAULT NULL,
  `hocky` int(11) DEFAULT NULL,
  `giam` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_hocphi_miengiam`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_hocphi_miengiam` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `masv` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `mien` int(11) DEFAULT 100,
  `description` varchar(255) DEFAULT NULL,
  `namhoc` int(11) DEFAULT NULL,
  `hocky` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_hocphi_nganh_2`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_hocphi_nganh_2` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_nganh` varchar(255) NOT NULL,
  `namhoc` int(11) DEFAULT NULL,
  `hocky` int(11) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `dongia_hocmoi` int(11) DEFAULT NULL,
  `dongia_hoclai` int(11) DEFAULT NULL,
  `giam` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_hocphi_thoigiankhoa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_hocphi_thoigiankhoa` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `namhoc` int(11) DEFAULT NULL,
  `hocky` int(11) DEFAULT NULL,
  `thoigiankhoa` date DEFAULT NULL,
  `except` varchar(255) DEFAULT NULL,
  `trangthai` bit(1) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_hocvu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_hocvu` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `masv` varchar(255) NOT NULL,
  `namhoc` int(11) NOT NULL,
  `hocky` int(11) NOT NULL,
  `soTCDK` int(11) NOT NULL,
  `soTCMoi` int(11) NOT NULL,
  `diemTB4` double(11,2) NOT NULL,
  `diemTB10` double(11,2) NOT NULL,
  `diemHB` double(11,2) NOT NULL,
  `soTCTLhocki` int(11) NOT NULL,
  `xeploai` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `diemTL4` double(11,2) NOT NULL,
  `diemTL10` double(11,2) NOT NULL,
  `soTCTL` int(11) NOT NULL,
  `xeploaiTL` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `trangthai` tinyint(1) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `canhbao` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_hocvu2`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_hocvu2` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `masv` varchar(255) NOT NULL,
  `namhoc` int(11) NOT NULL,
  `hocky` int(11) NOT NULL,
  `soTCDK` int(11) NOT NULL,
  `soTCMoi` int(11) NOT NULL,
  `diemTB4` double(11,2) NOT NULL,
  `diemTB10` double(11,2) NOT NULL,
  `diemHB` double(11,2) NOT NULL,
  `soTCTLhocki` int(11) NOT NULL,
  `xeploai` varchar(255) NOT NULL,
  `diemTL4` double(11,2) NOT NULL,
  `diemTL10` double(11,2) NOT NULL,
  `soTCTL` int(11) NOT NULL,
  `xeploaiTL` varchar(255) DEFAULT NULL,
  `trangthai` tinyint(1) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `canhbao` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_hocvu_ketqua`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_hocvu_ketqua` (
  `ketquaID` int(11) NOT NULL AUTO_INCREMENT,
  `masv` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '',
  `status` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `namhoc` int(11) DEFAULT NULL,
  `hocky` int(11) DEFAULT NULL,
  `checked` int(11) DEFAULT NULL,
  `type` tinyint(4) DEFAULT NULL,
  `id_quyetdinh_1` varchar(255) DEFAULT NULL,
  `id_quyetdinh_2` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `ghichu` text CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `tu` varchar(255) DEFAULT NULL,
  `den` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`ketquaID`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_hocvu_ketqua_copy`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_hocvu_ketqua_copy` (
  `ketquaID` int(11) NOT NULL AUTO_INCREMENT,
  `masv` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `namhoc` int(11) DEFAULT NULL,
  `hocky` int(11) DEFAULT NULL,
  `checked` int(11) DEFAULT NULL,
  `type` tinyint(4) DEFAULT NULL,
  `id_quyetdinh_1` varchar(255) DEFAULT NULL,
  `id_quyetdinh_2` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `ghichu` text CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `tu` varchar(255) DEFAULT NULL,
  `den` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`ketquaID`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_hocvu_tamdung`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_hocvu_tamdung` (
  `ketquaID` int(11) NOT NULL AUTO_INCREMENT,
  `masv` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `namhoc` int(11) DEFAULT NULL,
  `hocky` int(11) DEFAULT NULL,
  `checked` int(11) DEFAULT NULL,
  `type` tinyint(4) DEFAULT NULL,
  `id_quyetdinh_1` varchar(255) DEFAULT NULL,
  `id_quyetdinh_2` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`ketquaID`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_hocvu_thieu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_hocvu_thieu` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `masv` varchar(255) NOT NULL,
  `namhoc` int(11) NOT NULL,
  `hocky` int(11) NOT NULL,
  `soTCDK` int(11) NOT NULL,
  `soTCMoi` int(11) NOT NULL,
  `diemTB4` double(11,2) NOT NULL,
  `diemTB10` double(11,2) NOT NULL,
  `diemHB` double(11,2) NOT NULL,
  `soTCTLhocki` int(11) NOT NULL,
  `xeploai` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `diemTL4` double(11,2) NOT NULL,
  `diemTL10` double(11,2) NOT NULL,
  `soTCTL` int(11) NOT NULL,
  `xeploaiTL` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `trangthai` tinyint(1) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `canhbao` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_kehoachgiangday`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_kehoachgiangday` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `buoi` int(11) DEFAULT NULL,
  `noidung` text DEFAULT NULL,
  `hoatdongdayhoc` text DEFAULT NULL,
  `baidanhgia` varchar(255) DEFAULT NULL,
  `cdrhocphan` varchar(255) DEFAULT NULL,
  `id_hocphan` int(11) DEFAULT NULL,
  `thuochocphan` varchar(255) DEFAULT NULL,
  `khungchuongtrinh` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_khaosat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_khaosat` (
  `id` int(11) NOT NULL,
  `tenkhaosat` varchar(255) DEFAULT NULL,
  `loaikhaosat` varchar(255) DEFAULT NULL,
  `namhoc` int(11) DEFAULT NULL,
  `hocky` int(11) DEFAULT NULL,
  `ngaybatdau` date DEFAULT NULL,
  `ngayketthuc` date DEFAULT NULL,
  `ghichu` varchar(500) DEFAULT NULL,
  `status` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_khaosat_chitiet`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_khaosat_chitiet` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `hp_id` int(11) DEFAULT NULL,
  `dot_id` int(11) DEFAULT NULL,
  `masv` varchar(200) DEFAULT NULL,
  `lhp_id` int(11) DEFAULT NULL,
  `ngaydangky` datetime DEFAULT NULL,
  `nv` varchar(255) DEFAULT NULL,
  `trangthai` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_khaosat_chuyennganh`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_khaosat_chuyennganh` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_chuyennganh` int(11) DEFAULT NULL,
  `masv` varchar(255) DEFAULT NULL,
  `thoigiandangky` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_khaosat_hocphan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_khaosat_hocphan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `hocphan_id` int(11) DEFAULT NULL,
  `masv` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `level` int(11) DEFAULT 1,
  `ghichu` varchar(255) DEFAULT NULL,
  `thoigiankhaosat` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_khaosat_kekhaiyte`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_khaosat_kekhaiyte` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `dot` int(11) DEFAULT 2,
  `masv` varchar(255) DEFAULT NULL,
  `choohientai` varchar(255) DEFAULT NULL,
  `dinuocngoai` bit(1) DEFAULT NULL,
  `quocgia` varchar(255) DEFAULT NULL,
  `dauhieu` varchar(255) DEFAULT NULL,
  `didenvungdich` bit(1) DEFAULT NULL,
  `chamsoc` bit(1) DEFAULT NULL,
  `ngoigan` bit(1) DEFAULT NULL,
  `lamviec` bit(1) DEFAULT NULL,
  `tiepxuc` bit(1) DEFAULT NULL,
  `ghirodiachi` varchar(255) DEFAULT NULL,
  `DateUpdated` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_khaosat_laptop`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_khaosat_laptop` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `masv` varchar(255) DEFAULT NULL,
  `colaptop` bit(1) DEFAULT NULL,
  `namhoc` int(11) DEFAULT NULL,
  `hocky` int(11) DEFAULT NULL,
  `thoigiankhaosat` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_khaosat_lophocphan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_khaosat_lophocphan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `idlop` int(11) DEFAULT NULL,
  `soluong` varchar(255) DEFAULT NULL,
  `tile` varchar(255) DEFAULT NULL,
  `diemtrungbinh` float DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_khaosat_vieclam`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_khaosat_vieclam` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `masv` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `coviec` bit(1) DEFAULT b'0',
  `namhoc` int(11) DEFAULT NULL,
  `hocky` int(11) DEFAULT NULL,
  `cau1` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `cau2` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `cau3` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `cau4` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `cau5` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `cau6` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `cau7` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `cau8` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `cau9` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `thoigiankhaosat` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=sjis COLLATE=sjis_japanese_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_khaothi_khoadiem`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_khaothi_khoadiem` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `namhoc` int(11) DEFAULT NULL,
  `hocky` int(11) DEFAULT NULL,
  `khoabangdiem` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_khaothi_khoanhapdiem`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_khaothi_khoanhapdiem` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `idlop` int(11) DEFAULT NULL,
  `khoagiuaky` datetime DEFAULT NULL,
  `khoathanhphan` datetime DEFAULT NULL,
  `khoacuoiky` datetime DEFAULT NULL,
  `khoagiuaky_giahan` datetime DEFAULT NULL,
  `khoathanhphan_giahan` datetime DEFAULT NULL,
  `khoacuoiky_giahan` datetime DEFAULT NULL,
  `xacnhangiuaky` tinyint(1) DEFAULT NULL,
  `xacnhanthanhphan` tinyint(1) DEFAULT NULL,
  `xacnhancuoiky` tinyint(1) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idlop` (`idlop`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_khaothi_nhanbangdiem`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_khaothi_nhanbangdiem` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `lhp_id` int(11) DEFAULT NULL,
  `loaibangdiem` enum('CK','GK') DEFAULT NULL,
  `trangthai` varchar(255) DEFAULT NULL,
  `nguoinhan` int(11) DEFAULT NULL,
  `minhchung` text DEFAULT NULL,
  `ghichu` text CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `ngaynhan` datetime DEFAULT NULL,
  `ngaynhancuoi` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_khoa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_khoa` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tenKhoa` varchar(255) DEFAULT NULL,
  `id_truongkhoa` int(11) DEFAULT NULL,
  `id_phokhoa` varchar(255) DEFAULT NULL,
  `id_giaovu` varchar(255) DEFAULT NULL,
  `fanpage` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_khoa_bomon`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_khoa_bomon` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_khoa` int(11) DEFAULT NULL,
  `tenBoMon` varchar(255) DEFAULT NULL,
  `id_gv` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_khoahoc`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_khoahoc` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_htdaotao` int(11) DEFAULT NULL,
  `khoahoc` varchar(255) DEFAULT NULL,
  `trangthai` tinyint(1) DEFAULT NULL,
  `remember_token` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `id_khoa` int(11) DEFAULT NULL,
  `tenkhoa` varchar(11) DEFAULT NULL,
  `nambatdau` varchar(255) DEFAULT NULL,
  `namketthuc` varchar(255) DEFAULT NULL,
  `ghichu` varchar(255) DEFAULT '',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_khungchuongtrinh`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_khungchuongtrinh` (
  `id` int(11) NOT NULL,
  `tenkhungchuongtrinh` varchar(510) DEFAULT NULL,
  `id_khoa` int(11) DEFAULT NULL,
  `id_nganh` int(11) DEFAULT NULL,
  `id_trinhdo` int(11) DEFAULT NULL,
  `id_htdaotao` int(11) DEFAULT NULL,
  `id_khoahoc` int(11) DEFAULT NULL,
  `isKhungnangcao` int(11) DEFAULT NULL,
  `soTCTCbatbuoc` int(11) DEFAULT NULL,
  `sotctoithieu` int(11) DEFAULT NULL,
  `khungchung` int(11) DEFAULT NULL,
  `thoigian` float(11,0) DEFAULT NULL,
  `id_namapdung` int(11) DEFAULT NULL,
  `id_namketthuc_apdung` int(11) DEFAULT NULL,
  `apdung` int(11) DEFAULT NULL,
  `batbuoc` int(11) DEFAULT NULL,
  `tuchoncosonganh` int(11) DEFAULT NULL,
  `tuchonchuyennganh` int(11) DEFAULT NULL,
  `manganhts` varchar(255) DEFAULT NULL,
  `muctieu` text DEFAULT NULL,
  `datn` varchar(11) DEFAULT '',
  `pdf` varchar(255) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_khungchuongtrinh_hocphan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_khungchuongtrinh_hocphan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `stt` int(11) DEFAULT NULL,
  `hocky` int(11) DEFAULT NULL,
  `id_khung` int(11) DEFAULT NULL,
  `id_hocphan` int(11) DEFAULT NULL,
  `id_hocphan_thaythe` varchar(255) DEFAULT '',
  `tienquyet` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `hoctruoc` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `songhanh` varchar(255) DEFAULT NULL,
  `tuongduong` varchar(255) DEFAULT NULL,
  `hocghep` varchar(255) DEFAULT NULL,
  `tuchon` tinyint(1) DEFAULT 0,
  `tichluy` int(11) DEFAULT 1,
  `da_chuyennganh` int(11) DEFAULT NULL,
  `da_totnghiep` int(11) DEFAULT NULL,
  `khoikienthuc` int(11) DEFAULT NULL,
  `khoikienthuc_chuyennganh` varchar(255) DEFAULT '',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_khungchuongtrinh_hocphan_copy`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_khungchuongtrinh_hocphan_copy` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `stt` int(11) DEFAULT NULL,
  `hocky` int(11) DEFAULT NULL,
  `id_khung` int(11) DEFAULT NULL,
  `id_hocphan` int(11) DEFAULT NULL,
  `id_hocphan_thaythe` int(11) DEFAULT NULL,
  `tienquyet` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `hoctruoc` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `songhanh` varchar(255) DEFAULT NULL,
  `tuongduong` varchar(255) DEFAULT NULL,
  `hocghep` varchar(255) DEFAULT NULL,
  `tuchon` tinyint(1) DEFAULT 0,
  `da_chuyennganh` int(11) DEFAULT NULL,
  `da_totnghiep` int(11) DEFAULT NULL,
  `khoikienthuc` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_khungchuongtrinh_htdaotao`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_khungchuongtrinh_htdaotao` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tenHinhThuc` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_khungchuongtrinh_khoiluongkienthuc`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_khungchuongtrinh_khoiluongkienthuc` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `stt` int(11) DEFAULT NULL,
  `tenkhoiluongkienthuc` varchar(255) DEFAULT NULL,
  `isKhoiluongkienthuc` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_khungchuongtrinh_khoiluongkienthuc_chitiet`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_khungchuongtrinh_khoiluongkienthuc_chitiet` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_khoiluongkienthuc` int(11) DEFAULT NULL,
  `id_khung` int(11) DEFAULT NULL,
  `sotc_tuchon` int(11) DEFAULT NULL,
  `sotc_batbuoc` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_khungchuongtrinh_khoiluongkienthuc_chuyennganh`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_khungchuongtrinh_khoiluongkienthuc_chuyennganh` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tendinhhuongchuyennganh` varchar(255) DEFAULT NULL,
  `idkhung` int(11) DEFAULT 0,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_khungchuongtrinh_muctieu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_khungchuongtrinh_muctieu` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ten_po` varchar(255) DEFAULT NULL,
  `noidung_po` varchar(255) DEFAULT NULL,
  `id_khung` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_khungchuongtrinh_trinhdo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_khungchuongtrinh_trinhdo` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `trinhdo` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_kiemdinh_chuyentrach`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_kiemdinh_chuyentrach` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tennhomchuyentrach` varchar(255) DEFAULT NULL,
  `noidung` varchar(255) DEFAULT NULL,
  `ketqua` varchar(255) DEFAULT NULL,
  `tieuchuan_ids` varchar(255) DEFAULT NULL,
  `nganh_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_kiemdinh_chuyentrach_chitiet`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_kiemdinh_chuyentrach_chitiet` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) DEFAULT NULL,
  `group` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_kiemdinh_danhgia`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_kiemdinh_danhgia` (
  `DanhGiaID` int(11) NOT NULL AUTO_INCREMENT,
  `TenDanhGia` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `Namhoc` int(11) DEFAULT NULL,
  `Hocky` int(11) DEFAULT NULL,
  `Trangthai` int(11) DEFAULT NULL,
  PRIMARY KEY (`DanhGiaID`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=sjis COLLATE=sjis_japanese_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_kiemdinh_minhchung`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_kiemdinh_minhchung` (
  `MinhChungID` int(11) NOT NULL AUTO_INCREMENT,
  `TieuChiID` int(11) DEFAULT NULL,
  `NguonMinhChung` varchar(255) DEFAULT NULL,
  `NoiBanHanh` varchar(255) DEFAULT NULL,
  `GhiChu` text DEFAULT NULL,
  `Index` int(11) DEFAULT NULL,
  PRIMARY KEY (`MinhChungID`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_kiemdinh_minhchung_chitiet`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_kiemdinh_minhchung_chitiet` (
  `MinhChungChiTietID` int(11) NOT NULL AUTO_INCREMENT,
  `MinhChungID` int(11) DEFAULT NULL,
  `Ma` varchar(255) DEFAULT NULL,
  `Email` varchar(255) DEFAULT NULL,
  `MinhChungText` varchar(255) DEFAULT NULL,
  `MinhChungFileID` int(11) DEFAULT NULL,
  `MinhChungFileVKUID` int(11) DEFAULT NULL,
  `DateUpdated` datetime DEFAULT NULL,
  `khungchuongtrinh_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`MinhChungChiTietID`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_kiemdinh_tieuchi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_kiemdinh_tieuchi` (
  `TieuChiID` int(11) NOT NULL AUTO_INCREMENT,
  `TieuChuanID` int(11) DEFAULT NULL,
  `TenTieuChi` varchar(255) DEFAULT NULL,
  `YeuCau` text DEFAULT NULL,
  `MocChuan` text DEFAULT NULL,
  `Index` int(11) DEFAULT NULL,
  PRIMARY KEY (`TieuChiID`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_kiemdinh_tieuchuan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_kiemdinh_tieuchuan` (
  `TieuChuanID` int(11) NOT NULL AUTO_INCREMENT,
  `KhungChuongTrinhID` int(11) DEFAULT NULL,
  `DanhGiaID` int(11) DEFAULT NULL,
  `TenTieuChuan` varchar(255) DEFAULT NULL,
  `Index` int(11) DEFAULT NULL,
  PRIMARY KEY (`TieuChuanID`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_lichthi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_lichthi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_hocphan` varchar(255) DEFAULT NULL,
  `namhoc` varchar(255) DEFAULT NULL,
  `hocky` varchar(255) DEFAULT NULL,
  `ngaythi` datetime DEFAULT NULL,
  `tuanthi` varchar(255) DEFAULT NULL,
  `id_hinhthuc` varchar(255) DEFAULT NULL,
  `max_phong` int(11) DEFAULT NULL,
  `yeucau` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_lichthi_chitiet`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_lichthi_chitiet` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `suat` int(11) DEFAULT NULL,
  `lichthi_id` int(11) DEFAULT NULL,
  `phong_id` int(11) DEFAULT NULL,
  `xuat_thi` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL COMMENT '2C1: 7h00-9h00; 2C2: 9h00-11h00; 2C3: 13h00-15h00; 2C4: 15h00-16h30; 3C1: 7h00-8h15; 3C2: 8h15-9h30; 3C3: 9h30-11h00; 3C4: 13h00-14h15; 3C5: 14h15-15h30; 3C6: 15h30-16h30; 1C1: 7h00-17h30; 1C2: 17h30-20h30',
  `ngay_thi` datetime DEFAULT NULL,
  `ten_danh_sach` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `ghi_chu` text CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=sjis COLLATE=sjis_japanese_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_lichthi_hinhthuc`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_lichthi_hinhthuc` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tenhinhthuc` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_lichthi_sv_chitiet`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_lichthi_sv_chitiet` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `lichthi_chitiet_id` int(11) DEFAULT NULL,
  `masv` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_log_loai`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_log_loai` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `module` varchar(255) DEFAULT NULL,
  `action` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_log_sinhvien`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_log_sinhvien` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `masv` varchar(20) NOT NULL,
  `id_log_loai` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_lophocphan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_lophocphan` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `malop` varchar(255) DEFAULT NULL,
  `tenlop` varchar(255) NOT NULL,
  `id_hocphan` int(11) NOT NULL,
  `lhp_id` int(11) DEFAULT NULL,
  `chianhom` varchar(255) DEFAULT NULL,
  `soluong` varchar(255) NOT NULL,
  `id_gv` int(11) NOT NULL,
  `id_gv2` varchar(255) DEFAULT '',
  `tuan` varchar(255) NOT NULL,
  `thu` varchar(255) NOT NULL,
  `tiet` varchar(255) NOT NULL,
  `phong` varchar(255) NOT NULL,
  `namhoc` int(11) NOT NULL,
  `hocky` int(11) NOT NULL,
  `ghichu` text DEFAULT NULL,
  `id_elearning` int(11) DEFAULT NULL,
  `trangthai` tinyint(1) NOT NULL DEFAULT 0,
  `khaothi_sokhop` timestamp NULL DEFAULT NULL,
  `khaothi_ghichu` varchar(255) DEFAULT NULL,
  `daotao_sokhop` datetime DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `noidung_bangdiem` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `idx_lhp_hocky_namhoc` (`hocky`,`namhoc`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_lophocphan_noidung`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_lophocphan_noidung` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `lhp_id` int(11) DEFAULT NULL,
  `noidung` varchar(255) DEFAULT NULL,
  `ngaytao` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_lopsh`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_lopsh` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `tenlop` varchar(255) NOT NULL,
  `gv_id` varchar(255) NOT NULL,
  `khoa_id` int(11) DEFAULT NULL,
  `khoahoc_id` int(11) NOT NULL,
  `loptruong_id` varchar(255) DEFAULT '',
  `bithu_id` varchar(255) DEFAULT NULL,
  `khoaK` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `namhoc` int(11) DEFAULT NULL,
  `ghichu` text NOT NULL,
  `trangthai` tinyint(1) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `stt` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_lopsh_copy`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_lopsh_copy` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `tenlop` varchar(255) NOT NULL,
  `gv_id` varchar(255) NOT NULL,
  `khoahoc_id` int(11) NOT NULL,
  `khoaK` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `namhoc` int(11) DEFAULT NULL,
  `ghichu` text NOT NULL,
  `trangthai` tinyint(1) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `stt` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_lopsh_diemdanh`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_lopsh_diemdanh` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `masv` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `hoplop_id` int(11) NOT NULL,
  `ngaynghi` datetime NOT NULL,
  `ghichu` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `trangthai` tinyint(1) NOT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_lopsh_hoplop`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_lopsh_hoplop` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `lopsh` int(11) NOT NULL,
  `thang` int(11) DEFAULT NULL,
  `namhoc` varchar(20) DEFAULT NULL,
  `hocky` varchar(20) DEFAULT NULL,
  `thoigianhop` datetime DEFAULT current_timestamp(),
  `chuongtrinh` text DEFAULT NULL,
  `noidung` text DEFAULT NULL,
  `gopy` text DEFAULT NULL,
  `gvcn_nhanxet` text DEFAULT NULL,
  `xacnhan_loptruong` int(11) DEFAULT 0,
  `xacnhan_bithu` int(11) DEFAULT NULL,
  `xacnhan_gvcn` int(11) DEFAULT NULL,
  `xacnhan_khoa` tinyint(4) DEFAULT NULL,
  `xacnhan_ctsv` tinyint(4) DEFAULT NULL,
  `xacnhan_bgh` int(11) DEFAULT NULL,
  `phanhoi` text DEFAULT NULL,
  `phanhoi_khoa` text DEFAULT NULL,
  `phanhoi_truong` text DEFAULT NULL,
  `thoigianphanhoi` datetime DEFAULT NULL,
  `thoigianduyet` datetime DEFAULT NULL,
  `nguoilapbienban` varchar(255) DEFAULT '',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_lopsh_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_lopsh_roles` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `lopsh_id` int(11) NOT NULL,
  `sinhvien_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL COMMENT '1: Lớp trưởng, 2: Lớp phó, 3: Bí thư, 4: Phó bí thư, 5: Ủy viên BCH',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `table_lopsh_roles_lopsh_id_index` (`lopsh_id`),
  KEY `table_lopsh_roles_sinhvien_id_index` (`sinhvien_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_maudon`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_maudon` (
  `maudon_id` int(11) NOT NULL AUTO_INCREMENT,
  `tenmaudon` varchar(150) NOT NULL,
  `loai_id` tinyint(4) NOT NULL,
  `donvi_id` int(11) DEFAULT NULL,
  `truong` varchar(255) DEFAULT NULL,
  `thoigianxuly` tinyint(4) DEFAULT NULL,
  `mota` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`maudon_id`,`loai_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_maudon_chitiet`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_maudon_chitiet` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tentruong` varchar(255) DEFAULT NULL,
  `loai_id` tinyint(4) DEFAULT NULL,
  `lienket` varchar(255) DEFAULT NULL,
  `ghichutruong` text DEFAULT NULL,
  `thoigiantao` date DEFAULT NULL,
  `thoigiancapnhat` date DEFAULT NULL,
  `nullable` tinyint(4) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_maudon_loai`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_maudon_loai` (
  `loai_id` int(11) NOT NULL AUTO_INCREMENT,
  `loai` varchar(255) DEFAULT NULL,
  `input_type` varchar(30) NOT NULL,
  PRIMARY KEY (`loai_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_moilienhe_po_plo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_moilienhe_po_plo` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_po` int(11) DEFAULT NULL,
  `id_plo` int(11) DEFAULT NULL,
  `id_khung` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_namhoc_hocky`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_namhoc_hocky` (
  `id` int(11) NOT NULL,
  `nambatdau` varchar(255) NOT NULL,
  `namketthuc` varchar(255) NOT NULL,
  `namhoc_key` int(11) NOT NULL AUTO_INCREMENT,
  `hocky` varchar(255) NOT NULL,
  `hienhanh` tinyint(1) DEFAULT 0,
  `trangthai` tinyint(1) NOT NULL,
  `batdau` date DEFAULT NULL,
  `ketthuc` date DEFAULT NULL,
  `batdaunamhoc` date DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`namhoc_key`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_namhoc_hocky_hienhanh`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_namhoc_hocky_hienhanh` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `namhoc` int(11) DEFAULT NULL,
  `hocky` int(11) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_nganh`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_nganh` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `manganh` varchar(255) NOT NULL,
  `tennganh` varchar(255) NOT NULL,
  `tennganh_en` varchar(255) DEFAULT NULL,
  `linhvuc` int(11) DEFAULT NULL,
  `id_chuyennganh` int(11) DEFAULT NULL,
  `mota` text NOT NULL,
  `khoa_it` int(11) DEFAULT NULL,
  `trangthai` tinyint(1) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_nganh_chuyennganh`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_nganh_chuyennganh` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_nganh` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `tenChuyenNganh` varchar(255) DEFAULT NULL,
  `ma_nganh` varchar(255) DEFAULT NULL,
  `mota` text DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_nganh_chuyennganh_dangky`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_nganh_chuyennganh_dangky` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `dot` int(11) DEFAULT 1,
  `masv` varchar(255) DEFAULT NULL,
  `nv1` int(11) DEFAULT NULL,
  `nv2` int(11) DEFAULT NULL,
  `nv3` int(11) DEFAULT NULL,
  `nv4` int(11) DEFAULT NULL,
  `nv5` int(11) DEFAULT NULL,
  `nv6` int(11) DEFAULT NULL,
  `trangthai` bit(1) DEFAULT b'0',
  `thoigianxacnhan` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_nghiencuukhoahoc_duyet`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_nghiencuukhoahoc_duyet` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_tacgia` int(11) DEFAULT NULL,
  `id_nckh` int(11) DEFAULT NULL,
  `loai_hoatdong` varchar(255) DEFAULT NULL,
  `tinhtrangduyet` int(11) DEFAULT NULL,
  `ngayguiduyet` int(11) DEFAULT NULL,
  `ngayduyet` int(11) DEFAULT NULL,
  `namhoc` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_nghiencuukhoahoc_giochuan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_nghiencuukhoahoc_giochuan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tenChucDanh` varchar(255) DEFAULT NULL,
  `gioNghienCuuChuan` int(11) DEFAULT NULL,
  `id_namhoc` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_nghiencuukhoahoc_giochuyensangnamsau`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_nghiencuukhoahoc_giochuyensangnamsau` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_gv` int(11) DEFAULT NULL,
  `gioChuyenSangNamSau` int(11) DEFAULT NULL,
  `id_namhoc` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_nghiencuukhoahoc_gionghiencuu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_nghiencuukhoahoc_gionghiencuu` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_gv` int(11) DEFAULT NULL,
  `id_chucdanh` int(11) DEFAULT NULL,
  `id_dinhmuc` int(11) DEFAULT NULL,
  `id_namhoc` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_nghiencuukhoahoc_hoatdong`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_nghiencuukhoahoc_hoatdong` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tenhoatdongnghiencuu` text DEFAULT NULL,
  `loai_hoatdong` int(11) DEFAULT NULL,
  `namhoc` int(11) DEFAULT NULL,
  `diemcongtrinh` float DEFAULT NULL,
  `giokhoahoc` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_nghiencuukhoahoc_loai1`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_nghiencuukhoahoc_loai1` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tenbaibao` varchar(255) DEFAULT NULL,
  `id_tacgia` int(11) DEFAULT NULL,
  `id_cactacgia` varchar(255) DEFAULT NULL,
  `namxuatban` int(11) DEFAULT NULL,
  `tentapchi` varchar(255) DEFAULT NULL,
  `chiso_issn` varchar(255) DEFAULT NULL,
  `loai` varchar(255) DEFAULT NULL,
  `coquanxuatban` varchar(255) DEFAULT NULL,
  `thuoctrang` varchar(255) DEFAULT NULL,
  `hinhanhminhchung` text DEFAULT NULL,
  `trangthaiduyet` int(11) DEFAULT NULL,
  `namhoc` int(11) DEFAULT NULL,
  `id_hoatdong` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_nghiencuukhoahoc_loai2`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_nghiencuukhoahoc_loai2` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_tacgia` int(11) DEFAULT NULL,
  `tensach` varchar(255) DEFAULT NULL,
  `id_cactacgia` varchar(255) DEFAULT NULL,
  `lachubien` int(11) DEFAULT NULL,
  `sochubien` int(11) DEFAULT NULL,
  `namxuatban` int(11) DEFAULT NULL,
  `nhaxuatban` varchar(255) DEFAULT NULL,
  `hinhanhminhchung` varchar(255) DEFAULT NULL,
  `trangthaiduyet` int(11) DEFAULT NULL,
  `namhoc` int(11) DEFAULT NULL,
  `id_hoatdong` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_nghiencuukhoahoc_loai3`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_nghiencuukhoahoc_loai3` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_tacgia` int(11) DEFAULT NULL,
  `minhchung` text DEFAULT NULL,
  `hinhanhminhchung` varchar(255) DEFAULT NULL,
  `trangthaiduyet` int(11) DEFAULT NULL,
  `namhoc` int(11) DEFAULT NULL,
  `id_hoatdong` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_nghiencuukhoahoc_loai4`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_nghiencuukhoahoc_loai4` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `giatrihopdong` int(11) DEFAULT NULL,
  `minhchung` text DEFAULT NULL,
  `hinhanhminhchung` varchar(255) DEFAULT NULL,
  `trangthaiduyet` int(11) DEFAULT NULL,
  `namhoc` int(11) DEFAULT NULL,
  `id_hoatdong` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_nghiencuukhoahoc_sua`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_nghiencuukhoahoc_sua` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_tacgia` int(11) DEFAULT NULL,
  `id_nckh` int(11) DEFAULT NULL,
  `loai_hoatdong` varchar(11) DEFAULT NULL,
  `noidung_sua` text DEFAULT NULL,
  `namhoc` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_nghiencuukhoahoc_thongke`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_nghiencuukhoahoc_thongke` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_tacgia` int(11) DEFAULT NULL,
  `id_namhoc` int(11) DEFAULT NULL,
  `chucdanh` int(11) DEFAULT NULL,
  `chucvu` int(11) DEFAULT NULL,
  `sogio_nghiencuu` int(11) DEFAULT NULL,
  `sogio_chuyensangnamsau` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_nghiencuukhoahoc_tyledinhmuc`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_nghiencuukhoahoc_tyledinhmuc` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tenChucVu` varchar(255) DEFAULT NULL,
  `tyle` int(11) DEFAULT NULL,
  `id_namhoc` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_options`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_options` (
  `id` int(11) NOT NULL,
  `function` varchar(255) DEFAULT NULL,
  `mota` varchar(255) DEFAULT NULL,
  `value1` varchar(255) DEFAULT '',
  `value2` varchar(255) DEFAULT NULL,
  `value3` text DEFAULT NULL,
  `value4` text DEFAULT NULL,
  `value5` text DEFAULT NULL,
  `trangthai` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_phong`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_phong` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `tenphong` varchar(255) NOT NULL,
  `tenkhu` varchar(255) DEFAULT NULL,
  `loai` int(11) DEFAULT NULL,
  `loaiphong` varchar(255) DEFAULT NULL,
  `socho` varchar(255) DEFAULT NULL,
  `maychieu` bit(1) DEFAULT NULL,
  `dieuhoa` bit(1) DEFAULT NULL,
  `loa` bit(1) DEFAULT NULL,
  `ghichu` text DEFAULT NULL,
  `phongonline` varchar(255) DEFAULT NULL,
  `trangthai` tinyint(1) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_phong_mota`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_phong_mota` (
  `id` int(11) NOT NULL,
  `loaiphong` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `mota` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `label` varchar(255) DEFAULT NULL,
  `group` varchar(255) NOT NULL DEFAULT 'general',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `table_settings_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_sinhvien`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_sinhvien` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `masv` varchar(255) NOT NULL,
  `hodem` varchar(255) NOT NULL,
  `ten` varchar(255) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `ngaysinh` date NOT NULL,
  `gioitinh` tinyint(1) DEFAULT NULL,
  `dienthoai` varchar(255) DEFAULT NULL,
  `dienthoaigiadinh` varchar(255) DEFAULT NULL,
  `khoahoc_id` int(11) NOT NULL,
  `lopsh_id` int(11) NOT NULL,
  `nganh_id` int(11) NOT NULL,
  `ctdt_id` int(11) NOT NULL,
  `trangthai` tinyint(1) NOT NULL,
  `email` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_tn` tinyint(4) DEFAULT 0,
  `diem_dauvao` varchar(255) DEFAULT NULL,
  `pt_ts` varchar(255) DEFAULT NULL,
  `type` tinyint(4) DEFAULT 0,
  `ghichu` varchar(255) DEFAULT NULL,
  `thechat` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `quocphong` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `ngoaingu` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `tinhoc` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `anhthe` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `email_2` (`email`),
  UNIQUE KEY `username` (`username`),
  KEY `idx_sv_masv` (`masv`),
  KEY `idx_sv_nganh_id` (`nganh_id`),
  KEY `idx_sv_lopsh_id` (`lopsh_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_sinhvien_baoluu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_sinhvien_baoluu` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `masv` varchar(255) NOT NULL,
  `hodem` varchar(255) NOT NULL,
  `ten` varchar(255) NOT NULL,
  `ngaysinh` date NOT NULL,
  `gioitinh` int(11) NOT NULL,
  `sodt` varchar(20) NOT NULL,
  `khoahoc_id` int(11) NOT NULL,
  `lopsh_id` int(11) NOT NULL,
  `nganh_id` int(11) NOT NULL,
  `ctdt_id` int(11) NOT NULL,
  `tongiao_id` int(11) NOT NULL,
  `dantoc_id` int(11) NOT NULL,
  `cmnd` int(11) NOT NULL,
  `ngaycap` date NOT NULL,
  `noicap` text NOT NULL,
  `truongTHPT` text NOT NULL,
  `hotenbo` varchar(255) NOT NULL,
  `hotenme` varchar(255) NOT NULL,
  `sodt_lh` text NOT NULL,
  `diachi_lh` text NOT NULL,
  `trangthai` tinyint(1) NOT NULL,
  `email` varchar(255) NOT NULL,
  `batdau` text NOT NULL,
  `ketthuc` text NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_sinhvien_chitiet`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_sinhvien_chitiet` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `mahoso` varchar(255) DEFAULT NULL,
  `masv` varchar(255) DEFAULT NULL,
  `dantoc` varchar(255) DEFAULT NULL,
  `noisinh` varchar(255) DEFAULT NULL,
  `tongiao` varchar(255) DEFAULT NULL,
  `tinh_thanh` varchar(255) DEFAULT NULL,
  `quan_huyen` varchar(255) DEFAULT NULL,
  `xa_phuong` varchar(255) DEFAULT NULL,
  `thon_to` varchar(255) DEFAULT NULL,
  `dia_chi_lien_lac` varchar(255) DEFAULT NULL,
  `dienthoai` varchar(255) DEFAULT NULL,
  `dienthoaigiadinh` varchar(255) DEFAULT NULL,
  `email_khac` varchar(255) DEFAULT NULL,
  `cmnd` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `ngaycap` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `noicap` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT '',
  `cccd` varchar(255) DEFAULT NULL,
  `cccd_ngaycap` varchar(255) DEFAULT NULL,
  `cccd_noicap` varchar(255) DEFAULT NULL,
  `hotencha` varchar(255) DEFAULT NULL,
  `namsinhcha` int(11) DEFAULT NULL,
  `hotenme` varchar(255) DEFAULT NULL,
  `namsinhme` int(11) DEFAULT NULL,
  `dantoc_cha` varchar(255) DEFAULT NULL,
  `cmnd_cha` varchar(255) DEFAULT NULL,
  `diachi_cha` varchar(255) DEFAULT NULL,
  `nghenghiep_cha` varchar(255) DEFAULT NULL,
  `email_cha` varchar(255) DEFAULT NULL,
  `sdt_cha` varchar(255) DEFAULT NULL,
  `cmnd_me` varchar(255) DEFAULT NULL,
  `dantoc_me` varchar(255) DEFAULT NULL,
  `diachi_me` varchar(255) DEFAULT NULL,
  `nghenghiep_me` varchar(255) DEFAULT NULL,
  `email_me` varchar(255) DEFAULT NULL,
  `sdt_me` varchar(255) DEFAULT NULL,
  `thanhphangiadinh` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `zalo` varchar(255) DEFAULT NULL,
  `ma_bhyt` int(11) DEFAULT NULL,
  `tamtru_id` int(11) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `avatar_temp` varchar(255) DEFAULT NULL,
  `doanthe` varchar(255) DEFAULT NULL,
  `ngayketnap` varchar(255) DEFAULT NULL,
  `sotaikhoan` varchar(255) DEFAULT NULL,
  `nganhang` varchar(255) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_sinhvien_copy`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_sinhvien_copy` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `masv` varchar(255) NOT NULL,
  `hodem` varchar(255) NOT NULL,
  `ten` varchar(255) NOT NULL,
  `ngaysinh` date NOT NULL,
  `gioitinh` tinyint(1) DEFAULT NULL,
  `dienthoai` varchar(255) DEFAULT NULL,
  `dienthoaigiadinh` varchar(255) DEFAULT NULL,
  `khoahoc_id` int(11) NOT NULL,
  `lopsh_id` int(11) NOT NULL,
  `nganh_id` int(11) NOT NULL,
  `ctdt_id` int(11) NOT NULL,
  `trangthai` tinyint(1) NOT NULL,
  `email` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_tn` tinyint(4) DEFAULT 0,
  `diem_dauvao` varchar(255) DEFAULT NULL,
  `pt_ts` varchar(255) DEFAULT NULL,
  `type` tinyint(4) DEFAULT 0,
  `ghichu` varchar(255) DEFAULT NULL,
  `thechat` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `quocphong` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `ngoaingu` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `tinhoc` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_sinhvien_goc`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_sinhvien_goc` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `masv` varchar(255) NOT NULL,
  `hodem` varchar(255) NOT NULL,
  `ten` varchar(255) NOT NULL,
  `ngaysinh` date NOT NULL,
  `gioitinh` tinyint(1) DEFAULT NULL,
  `dienthoai` varchar(255) DEFAULT NULL,
  `dienthoaigiadinh` varchar(255) DEFAULT NULL,
  `khoahoc_id` int(11) NOT NULL,
  `lopsh_id` int(11) NOT NULL,
  `nganh_id` int(11) NOT NULL,
  `ctdt_id` int(11) NOT NULL,
  `trangthai` tinyint(1) NOT NULL,
  `email` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_tn` tinyint(4) DEFAULT 0,
  `diem_dauvao` varchar(255) DEFAULT NULL,
  `pt_ts` varchar(255) DEFAULT NULL,
  `type` tinyint(4) DEFAULT 0,
  `ghichu` varchar(255) DEFAULT NULL,
  `thechat` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `quocphong` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `ngoaingu` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `tinhoc` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_sinhvien_khenthuong`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_sinhvien_khenthuong` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `masv` varchar(255) NOT NULL,
  `noidung` text NOT NULL,
  `capkhenthuong` varchar(255) DEFAULT NULL,
  `soquyetdinh` varchar(255) DEFAULT NULL,
  `thoigian` date DEFAULT NULL,
  `created_at` date DEFAULT NULL,
  `updated_at` date DEFAULT NULL,
  `namhoc` int(11) DEFAULT NULL,
  `hocky` int(11) DEFAULT NULL,
  `trangthai` int(11) DEFAULT 1,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_sinhvien_kyluat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_sinhvien_kyluat` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `masv` varchar(255) NOT NULL,
  `noidung` text NOT NULL,
  `hinhthuckyluat` varchar(255) DEFAULT NULL,
  `capquyetdinh` varchar(255) DEFAULT NULL,
  `soquyetdinh` varchar(255) DEFAULT NULL,
  `thoigian` date DEFAULT NULL,
  `created_at` date DEFAULT NULL,
  `updated_at` date DEFAULT NULL,
  `namhoc` tinyint(4) DEFAULT NULL,
  `hocky` tinyint(4) DEFAULT NULL,
  `trangthai` int(11) DEFAULT 1,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_sinhvien_tamtru`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_sinhvien_tamtru` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `masv` varchar(255) DEFAULT NULL,
  `hienhanh` int(11) DEFAULT NULL,
  `namhoc` varchar(11) DEFAULT NULL,
  `hocky` int(11) DEFAULT NULL,
  `sonha` varchar(255) DEFAULT NULL,
  `thonto` varchar(255) DEFAULT NULL,
  `xaphuong_id` varchar(255) DEFAULT NULL,
  `quanhuyen_id` varchar(255) DEFAULT NULL,
  `tinhthanh_id` varchar(255) DEFAULT NULL,
  `thoigianbatdau` date DEFAULT NULL,
  `thoigianketthuc` date DEFAULT NULL,
  `tenchuho` varchar(40) DEFAULT NULL,
  `sdtchuho` varchar(11) DEFAULT NULL,
  `trangthai` tinyint(4) DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_sinhvien_tuyensinhrieng`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_sinhvien_tuyensinhrieng` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `masv` varchar(255) DEFAULT NULL,
  `namhoc` int(11) DEFAULT NULL,
  `hocky` int(11) DEFAULT NULL,
  `ghichu` varchar(255) DEFAULT NULL,
  `muchotro` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_static_districts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_static_districts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `gso_id` varchar(255) NOT NULL,
  `province_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_static_provinces`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_static_provinces` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `gso_id` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_static_wards`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_static_wards` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `gso_id` varchar(255) NOT NULL,
  `district_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `wards_district_id_foreign` (`district_id`) USING BTREE,
  CONSTRAINT `wards_district_id_foreign` FOREIGN KEY (`district_id`) REFERENCES `table_static_districts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_sukien`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_sukien` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tensukien` varchar(255) DEFAULT NULL,
  `hocky` varchar(255) DEFAULT NULL,
  `namhoc` varchar(255) DEFAULT NULL,
  `thoigian` date DEFAULT NULL,
  `lopthamdu` varchar(255) DEFAULT NULL,
  `thanhphanthamdu` int(11) DEFAULT NULL,
  `trangthai` tinyint(4) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_sukien_diemdanh`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_sukien_diemdanh` (
  `id` int(11) NOT NULL,
  `sukien_id` int(11) NOT NULL,
  `lopsh_id` int(11) NOT NULL,
  `nguoithamdu` varchar(800) NOT NULL,
  `diemdanh` varchar(200) NOT NULL,
  `ghichu` varchar(255) DEFAULT NULL,
  `trangthai` int(11) NOT NULL DEFAULT 0,
  `nguoithuchien` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_svlophocphan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_svlophocphan` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `idlop` int(11) NOT NULL,
  `hocphan_id` int(11) DEFAULT NULL,
  `masv` varchar(255) NOT NULL,
  `diem` varchar(255) NOT NULL,
  `diem_phu` varchar(255) DEFAULT NULL,
  `diemt4` double(11,2) DEFAULT NULL,
  `diemt10` double(11,2) DEFAULT NULL,
  `diemchu` varchar(255) DEFAULT NULL,
  `namhoc` varchar(255) NOT NULL,
  `hocky` varchar(255) NOT NULL,
  `lanhoc` varchar(255) NOT NULL,
  `thoigiandk` datetime NOT NULL,
  `trangthai` tinyint(1) NOT NULL,
  `ghichu` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `ishocvu` tinyint(1) DEFAULT 0,
  `isdanhgia` tinyint(4) DEFAULT 0,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `idx_svlhp_idlop` (`idlop`),
  KEY `idx_svlhp_masv` (`masv`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_tailieuthamkhao`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_tailieuthamkhao` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tentacgia` varchar(255) DEFAULT NULL,
  `namxuatban` int(11) DEFAULT NULL,
  `tensach` varchar(255) DEFAULT NULL,
  `noixuatban` varchar(255) DEFAULT NULL,
  `nhaxuatban` varchar(255) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `loaitailieu` int(11) DEFAULT NULL,
  `id_hocphan` int(11) DEFAULT NULL,
  `khungchuongtrinh` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_thanhphandanhgia`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_thanhphandanhgia` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ten_thanhphandanhgia` varchar(255) DEFAULT NULL,
  `id_baidanhgia` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_thanhtra`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_thanhtra` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `idlop` int(11) DEFAULT NULL,
  `loai` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `mota` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `minhchung` text DEFAULT NULL,
  `thoigian` datetime DEFAULT NULL,
  `ngayvipham` varchar(255) DEFAULT NULL,
  `tietvipham` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_thanhtra_giogiang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_thanhtra_giogiang` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_lhp` int(11) DEFAULT NULL,
  `type` int(11) DEFAULT NULL,
  `ghinhan` varchar(255) DEFAULT NULL,
  `minhchung` varchar(255) DEFAULT NULL,
  `thoigian` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_totnghiep`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_totnghiep` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `masv` varchar(255) DEFAULT NULL,
  `lopsh_id` int(11) DEFAULT NULL,
  `sl` int(11) DEFAULT NULL,
  `batbuoc` int(11) DEFAULT NULL,
  `bbcs` int(11) DEFAULT NULL,
  `tccs` int(11) DEFAULT NULL,
  `bbcn` int(11) DEFAULT NULL,
  `tccn` int(11) DEFAULT NULL,
  `datn` int(11) DEFAULT NULL,
  `diem4` double(11,2) DEFAULT NULL,
  `diem10` double(11,2) DEFAULT NULL,
  `sotctl` int(11) DEFAULT NULL,
  `khung_id` int(11) DEFAULT NULL,
  `tchoclai` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_trongso`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_trongso` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `tentrongso` varchar(255) NOT NULL,
  `matrongso` varchar(255) DEFAULT NULL,
  `trongso` double NOT NULL,
  `trangthai` tinyint(1) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_trongso_hp`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_trongso_hp` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_hp` int(11) NOT NULL,
  `id_trongso` int(11) NOT NULL,
  `trongso` double(11,2) DEFAULT NULL,
  `trangthai` tinyint(1) NOT NULL,
  `khungchuongtrinh` int(11) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_trongso_lhp`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_trongso_lhp` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_lhp` int(11) NOT NULL,
  `id_trongso` int(11) NOT NULL,
  `trongso` double(11,2) DEFAULT NULL,
  `trangthai` tinyint(1) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_user_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_user_permissions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_gv` int(10) unsigned DEFAULT NULL COMMENT 'FK tới table_giangvien.id (nullable cho tài khoản chức năng)',
  `email` varchar(255) NOT NULL COMMENT 'Email đăng nhập Google (khoá tra cứu chính)',
  `login_role` varchar(255) NOT NULL COMMENT 'Vai trò: khaothi|thanhtra|csvc|ctsv|taichinhketoan|pdt_chuyenvien|hanhchinh|pdt_caocap',
  `redirect_route` varchar(255) NOT NULL COMMENT 'Tên route Laravel redirect sau login',
  `session_flags` text DEFAULT NULL COMMENT 'JSON: các session key cần set. Giá trị: "email"|"admin"|null',
  `is_active` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1=active, 0=disabled',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `table_user_permissions_email_unique` (`email`),
  KEY `table_user_permissions_id_gv_foreign` (`id_gv`),
  KEY `table_user_permissions_email_index` (`email`),
  KEY `table_user_permissions_is_active_index` (`is_active`),
  CONSTRAINT `table_user_permissions_id_gv_foreign` FOREIGN KEY (`id_gv`) REFERENCES `table_giangvien` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `table_zalo_connect`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `table_zalo_connect` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `masv` varchar(255) DEFAULT NULL,
  `zalo_id_sinhvien` varchar(255) DEFAULT NULL,
  `zalo_id_phuhuynh` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `trangthai` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `tam`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tam` (
  `masv` varchar(255) DEFAULT NULL,
  `diem` varchar(255) DEFAULT NULL,
  `diem4` varchar(255) DEFAULT NULL,
  `diem10` varchar(255) DEFAULT NULL,
  `diemchu` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `tinchi`;
/*!50001 DROP VIEW IF EXISTS `tinchi`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `tinchi` AS SELECT
 1 AS `id`,
  1 AS `idlop`,
  1 AS `hocphan_id`,
  1 AS `masv`,
  1 AS `diem`,
  1 AS `diem_phu`,
  1 AS `diemt4`,
  1 AS `diemt10`,
  1 AS `diemchu`,
  1 AS `namhoc`,
  1 AS `hocky`,
  1 AS `lanhoc`,
  1 AS `thoigiandk`,
  1 AS `trangthai`,
  1 AS `ghichu`,
  1 AS `remember_token`,
  1 AS `created_at`,
  1 AS `updated_at`,
  1 AS `ishocvu`,
  1 AS `isdanhgia` */;
SET character_set_client = @saved_cs_client;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `level` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `xacnhanhoctap`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `xacnhanhoctap` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `masv` varchar(255) DEFAULT NULL,
  `thoigian` varchar(255) DEFAULT NULL,
  `namhoc` int(11) DEFAULT NULL,
  `hocky` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!50001 DROP VIEW IF EXISTS `tinchi`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `tinchi` AS select `table_svlophocphan`.`id` AS `id`,`table_svlophocphan`.`idlop` AS `idlop`,`table_svlophocphan`.`hocphan_id` AS `hocphan_id`,`table_svlophocphan`.`masv` AS `masv`,`table_svlophocphan`.`diem` AS `diem`,`table_svlophocphan`.`diem_phu` AS `diem_phu`,`table_svlophocphan`.`diemt4` AS `diemt4`,`table_svlophocphan`.`diemt10` AS `diemt10`,`table_svlophocphan`.`diemchu` AS `diemchu`,`table_svlophocphan`.`namhoc` AS `namhoc`,`table_svlophocphan`.`hocky` AS `hocky`,`table_svlophocphan`.`lanhoc` AS `lanhoc`,`table_svlophocphan`.`thoigiandk` AS `thoigiandk`,`table_svlophocphan`.`trangthai` AS `trangthai`,`table_svlophocphan`.`ghichu` AS `ghichu`,`table_svlophocphan`.`remember_token` AS `remember_token`,`table_svlophocphan`.`created_at` AS `created_at`,`table_svlophocphan`.`updated_at` AS `updated_at`,`table_svlophocphan`.`ishocvu` AS `ishocvu`,`table_svlophocphan`.`isdanhgia` AS `isdanhgia` from `table_svlophocphan` where `table_svlophocphan`.`id` > 285189 order by `table_svlophocphan`.`id` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (1,'2014_10_12_000000_create_users_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (2,'2014_10_12_100000_create_password_resets_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (3,'2017_10_10_021556_table_giangvien',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (4,'2017_10_10_071635_table_lophocphan',2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (5,'2017_10_10_092323_table_namhoc_hocky',3);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (6,'2017_10_11_013258_table_SVlophocphan',4);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (7,'2017_10_11_021936_table_sinhvien',5);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (8,'2017_10_11_023757_table_lopsh',6);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (9,'2017_10_11_062834_table_diemdanh',7);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (10,'2017_12_01_022102_table_trongso',8);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (11,'2017_12_01_032354_table_trongso_lhp',9);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (12,'2026_02_12_031013_create_table_khaothi_khoanhapdiem_table',10);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (13,'2026_02_12_231000_create_table_giangvien_chucnang_table',10);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (14,'2026_02_12_235440_add_anhthe_to_table_sinhvien',11);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (15,'2026_02_13_005720_create_table_hocphi_dongia_linhvuc_and_add_columns',12);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (16,'2026_02_13_010127_add_id_khoahoc_to_table_hocphi_dongia',13);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (17,'2026_02_13_010937_create_table_hocphi_dongia_pdf_and_add_id_htdaotao',14);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (18,'2026_02_13_012428_add_id_htdaotao_to_table_khoahoc',15);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (19,'2026_02_15_100255_add_performance_indexes_to_tables',16);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (20,'2026_02_25_222829_create_table_tailieu_noidung',17);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (21,'2026_02_25_223107_modify_table_tailieu_noidung_if_exists',17);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (22,'2026_02_25_224231_rename_table_tailieu_noidung_to_hocphan_noidung_tailieu',18);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (23,'2026_02_26_013740_add_deleted_at_to_table_khungchuongtrinh_table',19);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (24,'2026_03_05_000000_create_table_settings',20);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (25,'2026_03_05_100000_create_table_user_permissions',21);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (26,'2026_03_07_000000_create_table_audit_trail',22);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (27,'2026_03_15_184118_create_table_lopsh_roles',23);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (28,'2026_03_16_012644_create_table_cms_page_table',24);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (29,'2026_03_16_012652_add_roles_to_table_cms_categories_table',25);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (30,'2026_03_17_220959_add_soft_deletes_to_cms_categories',26);
