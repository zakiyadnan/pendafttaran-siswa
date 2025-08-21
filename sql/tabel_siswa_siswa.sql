CREATE DATABASE  IF NOT EXISTS `tabel_siswa` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `tabel_siswa`;
-- MySQL dump 10.13  Distrib 8.0.42, for Win64 (x86_64)
--
-- Host: localhost    Database: tabel_siswa
-- ------------------------------------------------------
-- Server version	8.0.42

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `siswa`
--

DROP TABLE IF EXISTS `siswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `siswa` (
  `NoReg` varchar(20) NOT NULL,
  `Nama` varchar(100) NOT NULL,
  `JK` varchar(15) DEFAULT NULL,
  `Alamat` text NOT NULL,
  `Agama` varchar(20) NOT NULL,
  `AsalSekolah` varchar(100) NOT NULL,
  `Jurusan` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `siswa`
--

LOCK TABLES `siswa` WRITE;
/*!40000 ALTER TABLE `siswa` DISABLE KEYS */;
INSERT INTO `siswa` VALUES ('3465546547657','kentung','Laki-Laki','tambun','islam','smkn 1 cikarang','mesin'),('3465546547657','johan','Laki-Laki','tambun','islam','smkn 1 bekasi','mesin'),('3465546547657','johan','Laki-Laki','bekasi','islam','smkn 1 bekasi','mesin'),('3465546547657','johan','Laki-Laki','bekasi','islam','smkn 1 bekasi','mesin'),('3465546547657','hisam','Laki-Laki','jakarta','islam','smkn 1 bogor','mesin'),('3465546547657','enang','Laki-Laki','jakarta','islam','smkn 1 bogor','mesin'),('9879796976','wulan','Perempuan','puri','islam','smkn 1 cikarang','tkj'),('REG20250717042647','mawar','Perempuan','depok','islam','smk depok','tkj'),('REG20250717043509','sidik','Laki-Laki','bekasi','islam','smk depok','tkr'),('REG20250717043807','lola','Perempuan','bekasi','islam','smkn 1 cikarang','tkj'),('REG20250717050707','haji bob','Laki-Laki','jakarta','islam','smk depok','tkr'),('REG20250717050935','gilang','Laki-Laki','puri','islam','smk cikarang','rpl'),('REG20250717051112','yono','Laki-Laki','depok','islam','smk depok','tkj'),('REG20250717063619','wahyu','L','cikarang','islam','smk cikarang','tsm'),('REG20250724034437','gilang','Laki-Laki','puri','islam','smk cikarang','tkr'),('REG20250724063441','mia','P','taman graha','islam','smpn ulul albab 1','jahit'),('REG20250815091333','adi','L','bekasi','islam','smpn ulul albab','mesin'),('REG20250815094154','silvi','P','bekasi','islam','smk cikarang','jahit'),('REG20250818112918','naura','Perempuan','jakarta','islam','smk 1 cikarang','tkj'),('REG20250818113025','sabrina','Perempuan','bekasi','islam','smk 1 cikarang','rpl'),('REG20250818113455','azam','Laki-Laki','bekasi','islam','smk 1 cikarang','tkr'),('REG20250818115037','vika','Perempuan','jakarta','islam','smk 1 cikarang','jahit'),('REG20250818115447','rio','Laki-Laki','jakarta','islam','smk 1 cikarang','tkr'),('REG20250818120255','galih','Laki-Laki','bekasi','islam','smk 1 cikarang','tkr'),('REG20250818120429','faiz','Laki-Laki','bekasi','islam','smk 1 cikarang','tkr'),('REG20250818121011','daffi','L','bekasi','islam','smk 1 cikarang','tkr');
/*!40000 ALTER TABLE `siswa` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-08-21 13:53:15
