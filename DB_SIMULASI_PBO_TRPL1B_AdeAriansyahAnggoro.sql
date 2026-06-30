/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-12.3.2-MariaDB, for Linux (x86_64)
--
-- Host: localhost    Database: DB_SIMULASI_PBO_TRPL1B_AdeAriansyahAnggoro
-- ------------------------------------------------------
-- Server version	12.3.2-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `tabel_pendaftaran`
--

CREATE DATABASE IF NOT EXISTS DB_SIMULASI_PBO_TRPL1B_AdeAriansyahAnggoro;
USE DB_SIMULASI_PBO_TRPL1B_AdeAriansyahAnggoro;

DROP TABLE IF EXISTS `tabel_pendaftaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `tabel_pendaftaran` (
  `id_pendaftaran` int(11) NOT NULL AUTO_INCREMENT,
  `nama_calon` varchar(100) NOT NULL,
  `asal_sekolah` varchar(100) NOT NULL,
  `nilai_ujian` decimal(5,2) NOT NULL,
  `biaya_pendaftaran_dasar` decimal(10,2) NOT NULL,
  `jalur_pendaftaran` enum('reguler','prestasi','kedinasan') NOT NULL,
  `pilihan_prodi` varchar(100) DEFAULT NULL,
  `lokasi_kampus` varchar(50) DEFAULT NULL,
  `jenis_prestasi` varchar(100) DEFAULT NULL,
  `tingkat_prestasi` varchar(50) DEFAULT NULL,
  `sk_ikatan_dinas` varchar(50) DEFAULT NULL,
  `instansi_sponsor` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_pendaftaran`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tabel_pendaftaran`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `tabel_pendaftaran` WRITE;
/*!40000 ALTER TABLE `tabel_pendaftaran` DISABLE KEYS */;
INSERT INTO `tabel_pendaftaran` VALUES
(1,'Andi Wijaya','SMAN 1 Purwokerto',85.50,150000.00,'reguler','Teknologi Rekayasa Perangkat Lunak','Kampus Utama',NULL,NULL,NULL,NULL),
(2,'Budi Santoso','SMA 2 Bandung',78.20,150000.00,'reguler','Teknik Informatika','Kampus Utama',NULL,NULL,NULL,NULL),
(3,'Citra Lestari','SMK 1 Surabaya',92.10,150000.00,'reguler','Sistem Informasi','Kampus Cabang',NULL,NULL,NULL,NULL),
(4,'Dewi Rahmawati','SMAN 3 Yogyakarta',88.45,150000.00,'reguler','Teknologi Rekayasa Perangkat Lunak','Kampus Utama',NULL,NULL,NULL,NULL),
(5,'Eko Prasetyo','SMA 5 Semarang',81.30,150000.00,'reguler','Sistem Informasi','Kampus Cabang',NULL,NULL,NULL,NULL),
(6,'Farhan Saputra','SMAN 1 Medan',84.00,150000.00,'reguler','Teknik Informatika','Kampus Utama',NULL,NULL,NULL,NULL),
(7,'Gita Permata','SMA 8 Makassar',89.70,150000.00,'reguler','Teknologi Rekayasa Perangkat Lunak','Kampus Cabang',NULL,NULL,NULL,NULL),
(8,'Haris Nugraha','SMAN 1 Surakarta',95.00,100000.00,'prestasi',NULL,NULL,'Juara 1 LKS Web Technologies','Nasional',NULL,NULL),
(9,'Indah Cahyani','SMAN 2 Malang',93.25,100000.00,'prestasi',NULL,NULL,'Juara 2 Olimpiade Matematika','Provinsi',NULL,NULL),
(10,'Joko Tingkir','SMK 2 Pengasih',91.80,100000.00,'prestasi',NULL,NULL,'Juara 1 Hackathon Pemuda','Nasional',NULL,NULL),
(11,'Kevin Sanjaya','SMA Taruna Nusantara',96.10,100000.00,'prestasi',NULL,NULL,'Medali Emas OSN Informatika','Nasional',NULL,NULL),
(12,'Larasati Putri','SMAN 1 Bogor',94.40,100000.00,'prestasi',NULL,NULL,'Juara 1 Karya Ilmiah Remaja','Internasional',NULL,NULL),
(13,'Monita Tahalea','SMA 3 Denpasar',92.70,100000.00,'prestasi',NULL,NULL,'Juara 3 FLS2N Desain Grafis','Provinsi',NULL,NULL),
(14,'Nico Fernandes','SMAN 1 Palembang',90.50,100000.00,'prestasi',NULL,NULL,'Juara 1 Basket 3x3','Kabupaten/Kota',NULL,NULL),
(15,'Olivia Chelsea','SMAN 1 Cilacap',88.00,250000.00,'kedinasan',NULL,NULL,NULL,NULL,'SK-MENCARI/TRPL/2026-01','Kementerian Komunikasi dan Digital'),
(16,'Putra Pratama','SMK 1 Banyumas',86.50,250000.00,'kedinasan',NULL,NULL,NULL,NULL,'SK-IKAT/DINAS/2026-09','Badan Siber dan Sandi Negara'),
(17,'Qori Sandria','SMAN 4 Bandung',91.15,250000.00,'kedinasan',NULL,NULL,NULL,NULL,'SK-PEMDA/JABAR/2026-14','Dinas Kominfo Jawa Barat'),
(18,'Rian Hidayat','SMA 1 Yogyakarta',89.90,250000.00,'kedinasan',NULL,NULL,NULL,NULL,'SK-BUMN/TELKOM/2026-03','PT Telkom Indonesia'),
(19,'Sinta Bella','SMAN 2 Surabaya',94.00,250000.00,'kedinasan',NULL,NULL,NULL,NULL,'SK-MENCARI/TRPL/2026-02','Kementerian Komunikasi dan Digital'),
(20,'Tio Nugroho','SMA 3 Semarang',87.35,250000.00,'kedinasan',NULL,NULL,NULL,NULL,'SK-IKAT/DINAS/2026-11','Badan Siber dan Sandi Negara'),
(21,'Ulfa Wijayanti','SMAN 1 Gumelar',92.60,250000.00,'kedinasan',NULL,NULL,NULL,NULL,'SK-PEMDA/JATENG/2026-07','Dinas Kominfo Jawa Tengah');
/*!40000 ALTER TABLE `tabel_pendaftaran` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-06-30 10:53:48
