-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: derma_ia
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `derma_ia`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `derma_ia` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `derma_ia`;

--
-- Table structure for table `activity_log`
--

DROP TABLE IF EXISTS `activity_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `activity_log` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `event_type` varchar(40) NOT NULL,
  `username_typed` varchar(255) DEFAULT NULL,
  `user_id` char(9) DEFAULT NULL,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` varchar(255) NOT NULL,
  `details` varchar(255) NOT NULL DEFAULT '',
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `created_at` (`created_at`),
  KEY `event_type` (`event_type`),
  KEY `ip_address` (`ip_address`)
) ENGINE=InnoDB AUTO_INCREMENT=92 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_log`
--

LOCK TABLES `activity_log` WRITE;
/*!40000 ALTER TABLE `activity_log` DISABLE KEYS */;
INSERT INTO `activity_log` VALUES (1,'REGISTERED','Bajed2000','2023-0601','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Account saved, not yet verified','2026-11-27 00:55:09'),(2,'OTP_SENT','Bajed2000','2023-0601','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','purpose=register (e-mail failed)','2026-11-27 00:55:12'),(3,'OTP_SENT','Bajed2000','2023-0601','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','purpose=register (e-mail failed)','2026-11-27 00:57:23'),(4,'REGISTERED','Bajedy2005','2023-0602','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Account saved, not yet verified','2026-11-27 01:04:23'),(5,'OTP_SENT','Bajedy2005','2023-0602','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','purpose=register (e-mail failed)','2026-11-27 01:04:26'),(6,'OTP_SENT','Bajedy2005','2023-0602','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','purpose=register (e-mail failed)','2026-11-27 01:05:52'),(7,'LOGIN_FAILED','mendozajedy9@gmail.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Wrong username or password','2026-11-27 01:31:12'),(8,'LOGIN_FAILED','mendozajedy9@gmail.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Wrong username or password','2026-11-27 01:31:30'),(9,'CAPTCHA_FAILED','mendozajedy9@gmail.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','login','2026-11-27 01:37:37'),(10,'LOGIN_FAILED','mendozajedy9@gmail.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Wrong username or password','2026-11-27 01:37:47'),(11,'LOCKOUT_TIER_1','mendozajedy9@gmail.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','failures=3 locked=16s','2026-11-27 01:37:47'),(12,'REGISTERED','Dods2005','2020-6666','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Account saved, not yet verified','2026-11-27 01:42:19'),(13,'OTP_SENT','Dods2005','2020-6666','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','purpose=register','2026-11-27 01:42:24'),(14,'ACCOUNT_VERIFIED','Dods2005','2020-6666','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Registration OTP accepted','2026-11-27 01:42:57'),(15,'OTP_SENT','Dods2005','2020-6666','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','purpose=login','2026-11-27 01:43:29'),(16,'LOGIN_SUCCESS','Dods2005','2020-6666','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Password and OTP correct','2026-11-27 01:44:04'),(17,'REGISTERED','jedy2005','2022-0001','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Account saved, not yet verified','2026-12-01 09:34:56'),(18,'OTP_SENT','jedy2005','2022-0001','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','purpose=register','2026-12-01 09:35:02'),(19,'ACCOUNT_VERIFIED','jedy2005','2022-0001','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Registration OTP accepted','2026-12-01 09:36:06'),(20,'OTP_SENT','jedy2005','2022-0001','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','purpose=login','2026-12-01 09:36:27'),(21,'LOGIN_SUCCESS','jedy2005','2022-0001','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Password and OTP correct','2026-12-01 09:36:54'),(22,'LOGOUT','jedy2005','2022-0001','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Auto-logged out (session time expired)','2026-12-01 09:37:54'),(23,'OTP_SENT','jedy2005','2022-0001','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','purpose=login','2026-12-01 12:08:06'),(24,'LOGIN_SUCCESS','jedy2005','2022-0001','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Password and OTP correct','2026-12-01 12:08:36'),(25,'LOGOUT','jedy2005','2022-0001','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Auto-logged out (session time expired)','2026-12-01 12:09:37'),(26,'OTP_SENT','jedy2005','2022-0001','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','purpose=login','2026-12-01 12:12:01'),(27,'LOGIN_SUCCESS','jedy2005','2022-0001','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Password and OTP correct','2026-12-01 12:12:32'),(28,'LOGOUT','jedy2005','2022-0001','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Auto-logged out (session time expired)','2026-12-01 12:13:33'),(29,'CAPTCHA_FAILED','sadsa',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','login','2026-12-01 16:30:19'),(30,'CAPTCHA_FAILED','sadsa',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','login','2026-12-01 16:30:27'),(31,'CAPTCHA_FAILED','sadsa',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','login','2026-12-01 16:30:29'),(32,'LOGIN_FAILED','sadsa',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Wrong username or password','2026-12-01 16:30:37'),(33,'LOGIN_FAILED','mendozajedy9@gmail.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Wrong username or password','2026-12-01 16:31:00'),(34,'CAPTCHA_FAILED','mendozajedy9@gmail.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','login','2026-12-01 22:05:03'),(35,'REGISTERED','Jedy2000','2020-6660','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Account saved, not yet verified','2026-12-01 22:25:37'),(36,'OTP_SENT','Jedy2000','2020-6660','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','purpose=register','2026-12-01 22:25:42'),(37,'ACCOUNT_VERIFIED','Jedy2000','2020-6660','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Registration OTP accepted','2026-12-01 22:26:37'),(38,'LOGIN_FAILED','Jedy2000',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Wrong username or password','2026-12-01 22:27:02'),(39,'LOGIN_FAILED','Jedy2000',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Wrong username or password','2026-12-01 22:27:13'),(40,'LOGIN_FAILED','Jedy2000',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Wrong username or password','2026-12-01 22:27:22'),(41,'LOCKOUT_TIER_1','Jedy2000','2020-6660','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','failures=3 locked=61s','2026-12-01 22:27:22'),(42,'ALERT_EMAIL_SENT','Jedy2000','2020-6660','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','failures=3','2026-12-01 22:27:27'),(43,'CAPTCHA_FAILED','mendozajedy9@gmail.com',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','forgot','2026-12-01 22:28:00'),(44,'RESET_REQUESTED','mendozajedy9@gmail.com','2020-6660','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Forgot Password via email','2026-12-01 22:28:08'),(45,'OTP_SENT','Jedy2000','2020-6660','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','purpose=reset','2026-12-01 22:28:13'),(46,'RESET_REQUESTED','mendozajedy9@gmail.com','2020-6660','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Forgot Password via email','2026-12-01 22:43:05'),(47,'OTP_SENT','Jedy2000','2020-6660','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','purpose=reset','2026-12-01 22:43:10'),(48,'PASSWORD_CHANGED','Jedy2000','2020-6660','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Password changed after reset','2026-12-01 22:43:56'),(49,'ALERT_EMAIL_SENT','Jedy2000','2020-6660','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','password changed','2026-12-01 22:44:01'),(50,'OTP_SENT','Jedy2000','2020-6660','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','purpose=login','2026-12-01 22:44:26'),(51,'LOGIN_SUCCESS','Jedy2000','2020-6660','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Password and OTP correct','2026-12-01 22:44:46'),(52,'LOGOUT','Jedy2000','2020-6660','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Auto-logged out (session time expired)','2026-12-01 22:45:46'),(53,'LOGIN_FAILED','jedy2005',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Wrong username or password','2026-12-09 17:24:25'),(54,'OTP_SENT','Bajed2000','2023-0601','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','purpose=register (e-mail failed)','2026-12-09 17:24:44'),(55,'LOGIN_FAILED','Bajed2000',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Wrong username or password','2026-12-09 17:25:05'),(56,'CAPTCHA_FAILED','Bajedy200',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','login','2026-12-09 17:25:19'),(57,'LOGIN_FAILED','Bajedy200',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Wrong username or password','2026-12-09 17:25:31'),(58,'OTP_SENT','Bajed2000','2023-0601','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','purpose=register','2026-12-09 17:57:21'),(59,'REGISTERED','Dodz2005','2003-0606','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Account saved, not yet verified','2026-12-09 18:12:30'),(60,'OTP_SENT','Dodz2005','2003-0606','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','purpose=register','2026-12-09 18:12:34'),(61,'ACCOUNT_VERIFIED','Dodz2005','2003-0606','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Registration OTP accepted','2026-12-09 18:13:01'),(62,'LOGIN_FAILED','Dodz2005',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Wrong username or password','2026-12-09 18:13:16'),(63,'LOGIN_FAILED','Dodz2005',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Wrong username or password','2026-12-09 18:13:26'),(64,'LOGIN_FAILED','Dodz2005',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Wrong username or password','2026-12-09 18:13:36'),(65,'LOCKOUT_TIER_1','Dodz2005','2003-0606','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','failures=3 locked=61s','2026-12-09 18:13:36'),(66,'ALERT_EMAIL_SENT','Dodz2005','2003-0606','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','failures=3','2026-12-09 18:13:42'),(67,'RESET_REQUESTED','braybern7@gmail.com','2003-0606','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Forgot Password via email','2026-12-09 18:15:16'),(68,'OTP_SENT','Dodz2005','2003-0606','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','purpose=reset','2026-12-09 18:15:20'),(69,'PASSWORD_CHANGED','Dodz2005','2003-0606','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Password changed after reset','2026-12-09 18:16:03'),(70,'ALERT_EMAIL_SENT','Dodz2005','2003-0606','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','password changed','2026-12-09 18:16:09'),(71,'OTP_SENT','Dodz2005','2003-0606','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','purpose=login','2026-12-09 18:16:29'),(72,'REGISTERED','TestUser01','2024-0001','::1','CLI Test Seed','Test account seeded','2026-12-10 20:40:40'),(73,'ACCOUNT_VERIFIED','TestUser01','2024-0001','::1','CLI Test Seed','Test account verified','2026-12-10 20:40:40'),(74,'REGISTERED','TestUser02','2024-0002','::1','CLI Test Seed','Test account seeded','2026-12-10 20:40:44'),(75,'ACCOUNT_VERIFIED','TestUser02','2024-0002','::1','CLI Test Seed','Test account verified','2026-12-10 20:40:44'),(76,'LOGIN_FAILED','TestUser01',NULL,'198.51.100.25','Mozilla/5.0 (TestRunner)','Wrong username or password','2026-12-10 20:20:44'),(77,'LOGIN_FAILED','unknownUser1',NULL,'198.51.100.25','Mozilla/5.0 (TestRunner)','Wrong username or password','2026-12-10 20:21:16'),(78,'LOGIN_FAILED','TestUser01',NULL,'198.51.100.25','Mozilla/5.0 (TestRunner)','Wrong username or password','2026-12-10 20:21:49'),(79,'LOGIN_FAILED','unknownUser3',NULL,'198.51.100.25','Mozilla/5.0 (TestRunner)','Wrong username or password','2026-12-10 20:22:19'),(80,'LOGIN_FAILED','TestUser01',NULL,'198.51.100.25','Mozilla/5.0 (TestRunner)','Wrong username or password','2026-12-10 20:22:50'),(81,'LOGIN_FAILED','unknownUser5',NULL,'198.51.100.25','Mozilla/5.0 (TestRunner)','Wrong username or password','2026-12-10 20:23:20'),(82,'LOGIN_FAILED','TestUser01',NULL,'198.51.100.25','Mozilla/5.0 (TestRunner)','Wrong username or password','2026-12-10 20:23:50'),(83,'LOGIN_FAILED','unknownUser7',NULL,'198.51.100.25','Mozilla/5.0 (TestRunner)','Wrong username or password','2026-12-10 20:24:20'),(84,'LOGIN_FAILED','TestUser01',NULL,'198.51.100.25','Mozilla/5.0 (TestRunner)','Wrong username or password','2026-12-10 20:24:50'),(85,'LOGIN_FAILED','unknownUser9',NULL,'198.51.100.25','Mozilla/5.0 (TestRunner)','Wrong username or password','2026-12-10 20:25:20'),(86,'IP_BLOCKED',NULL,NULL,'198.51.100.25','Mozilla/5.0 (TestRunner)','failures=10 in 10 min','2026-12-10 20:25:50'),(87,'OTP_FAILED','TestUser01','2024-0001','198.51.100.25','Mozilla/5.0 (TestRunner)','purpose=login wrong code (1)','2026-12-10 20:30:50'),(88,'OTP_FAILED','TestUser01','2024-0001','198.51.100.25','Mozilla/5.0 (TestRunner)','purpose=login wrong code (2)','2026-12-10 20:31:10'),(89,'OTP_FAILED','TestUser01','2024-0001','198.51.100.25','Mozilla/5.0 (TestRunner)','purpose=login wrong code (3)','2026-12-10 20:31:30'),(90,'OTP_FAILED','TestUser01','2024-0001','198.51.100.25','Mozilla/5.0 (TestRunner)','purpose=login wrong code (1)','2026-12-10 20:31:50'),(91,'OTP_FAILED','TestUser01','2024-0001','198.51.100.25','Mozilla/5.0 (TestRunner)','purpose=login wrong code (2)','2026-12-10 20:32:10');
/*!40000 ALTER TABLE `activity_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ip_blocks`
--

DROP TABLE IF EXISTS `ip_blocks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ip_blocks` (
  `ip` varchar(45) NOT NULL,
  `blocked_until` int(11) NOT NULL,
  PRIMARY KEY (`ip`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ip_blocks`
--

LOCK TABLES `ip_blocks` WRITE;
/*!40000 ALTER TABLE `ip_blocks` DISABLE KEYS */;
INSERT INTO `ip_blocks` VALUES ('198.51.100.25',1796906144);
/*!40000 ALTER TABLE `ip_blocks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ip_failures`
--

DROP TABLE IF EXISTS `ip_failures`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ip_failures` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `ip` varchar(45) NOT NULL,
  `created_at` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `ip` (`ip`,`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ip_failures`
--

LOCK TABLES `ip_failures` WRITE;
/*!40000 ALTER TABLE `ip_failures` DISABLE KEYS */;
INSERT INTO `ip_failures` VALUES (1,'::1',1795714272),(2,'::1',1795714290),(3,'::1',1795714667),(4,'::1',1796113837),(5,'::1',1796113860),(7,'::1',1796135233),(8,'::1',1796135247),(9,'::1',1796808265),(10,'::1',1796808305),(11,'::1',1796808331),(12,'::1',1796811196),(13,'::1',1796811206),(14,'::1',1796811222),(6,'127.0.0.1',1796135222),(15,'198.51.100.25',1796905246),(16,'198.51.100.25',1796905277),(17,'198.51.100.25',1796905309),(18,'198.51.100.25',1796905340),(19,'198.51.100.25',1796905370),(20,'198.51.100.25',1796905400),(21,'198.51.100.25',1796905430),(22,'198.51.100.25',1796905460),(23,'198.51.100.25',1796905490),(24,'198.51.100.25',1796905520);
/*!40000 ALTER TABLE `ip_failures` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `login_state`
--

DROP TABLE IF EXISTS `login_state`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `login_state` (
  `login_key` varchar(60) NOT NULL,
  `failures` int(11) NOT NULL DEFAULT 0,
  `locked_until` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`login_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `login_state`
--

LOCK TABLES `login_state` WRITE;
/*!40000 ALTER TABLE `login_state` DISABLE KEYS */;
INSERT INTO `login_state` VALUES ('bajed2000',1,0),('bajedy200',1,0),('jedy2005',1,0),('sadsa',1,0);
/*!40000 ALTER TABLE `login_state` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `otps`
--

DROP TABLE IF EXISTS `otps`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `otps` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `id_number` char(9) NOT NULL,
  `purpose` enum('register','login','reset') NOT NULL,
  `code_hash` varchar(255) NOT NULL,
  `expires_at` int(11) NOT NULL,
  `attempts` tinyint(4) NOT NULL DEFAULT 0,
  `status` enum('active','used','cancelled','expired') NOT NULL DEFAULT 'active',
  `created_at` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_number` (`id_number`,`purpose`,`status`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `otps`
--

LOCK TABLES `otps` WRITE;
/*!40000 ALTER TABLE `otps` DISABLE KEYS */;
INSERT INTO `otps` VALUES (1,'2023-0601','register','$2y$10$2KE0UGCC8BxIIYIteyM9IeVhaTmGLRx08q9UjjiRZP.ocWZxuo9Ey',1795712409,0,'cancelled',1795712109),(2,'2023-0601','register','$2y$10$8pZg4RwGtj08RLnixESlKOikqFOY3pCN0BgYRQ7JtUDuoErWAQ5Di',1795712540,0,'cancelled',1795712240),(3,'2023-0602','register','$2y$10$LzYhUrDJ3/1Zs8UqCiwpQ.K7SdRazAwkm3GLfv77L3CYY9GvnobkC',1795712963,0,'cancelled',1795712663),(4,'2023-0602','register','$2y$10$eo5BNzl3dS3vsXr7LIiBWuZmZ8/wkRMH/dGFwLWRm/2trKJuiBj8y',1795713048,0,'active',1795712749),(5,'2020-6666','register','$2y$10$.QsvUop0Ok9DcledtiluxurVMyp6qn4aLoL17yeHmji063wMwqyLa',1795715239,0,'used',1795714939),(6,'2020-6666','login','$2y$10$Qi6NdFWHcMSjRR0ufB/L.eIvl/IpRaT2qEBgWxLLg6YGA5.CgfOVO',1795715304,0,'used',1795715005),(7,'2022-0001','register','$2y$10$LZtbwOvjFDWPKDyaoXuDJOdkdY4w9nsbNRAo3RCYHxQDhF2P3qbM6',1796089196,0,'used',1796088896),(8,'2022-0001','login','$2y$10$xm0.2GH6X24yTu951jv5SOkru/m3sn7lte.UsaK.FTRc4ACiAHrX.',1796089282,0,'used',1796088983),(9,'2022-0001','login','$2y$10$h7NWDLn48GtliaJGWEoGp.2JIDROJPvDypFFHBxgDhAQ2sk6QLG46',1796098381,0,'used',1796098081),(10,'2022-0001','login','$2y$10$TmFX0Q.8dn6ln.itAKvb1e4G229zAE5cprMXDIvVdJyaP9C9p.pfG',1796098616,0,'used',1796098316),(11,'2020-6660','register','$2y$10$5MMmbioNFPEinH0nIrXyyu1mBbAw/CJcEqVBnC3Jpn6TUtsQ54ZD.',1796135437,0,'used',1796135137),(12,'2020-6660','reset','$2y$10$.Am/kt9/dRHygKHN94aPj./8R5QjleuYdLnkP720hSnIEZAcx6WO6',1796135588,0,'used',1796135288),(13,'2020-6660','reset','$2y$10$19zpYG41DlzaOiZu2bvb5O0ZTQgxEnpqR1suoqXgqiDOU9..Adm1.',1796136485,0,'used',1796136185),(14,'2020-6660','login','$2y$10$BtvmIJ4lwuK1aWAO6LHitO58a4JbUzCmzFulXsRdW6J1lG9UCh7Wa',1796136560,0,'used',1796136260),(15,'2023-0601','register','$2y$10$lR9TnmH6od6EL0Jx829Z8OF5jOsXuL4OtfeBsCVfyDuxy098jlkDO',1796808583,0,'cancelled',1796808284),(16,'2023-0601','register','$2y$10$29aBnDKU2PenKHa40lY.ouPU.Si3jgfIhntngVSzxw5T2ixBPExJS',1796810535,0,'active',1796810236),(17,'2003-0606','register','$2y$10$Hg/YP8ioNYdA9PnUEpMwjulpihf2J9Zoj765PCSHXoVy3ZfjvoPjC',1796811450,0,'used',1796811150),(18,'2003-0606','reset','$2y$10$cB4TekLYKy9r.fTh1xw9fuFUdg2VjOnA5HB6Vc529XgjET7ohcvL2',1796811616,0,'used',1796811316),(19,'2003-0606','login','$2y$10$L6FNYq3dgSbE3YdMccp9DuXFLII/PP6tH10D5IwlAl.HzmMhVE43a',1796811682,0,'active',1796811382);
/*!40000 ALTER TABLE `otps` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_history`
--

DROP TABLE IF EXISTS `password_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_history` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_number` char(9) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_number` (`id_number`),
  CONSTRAINT `password_history_ibfk_1` FOREIGN KEY (`id_number`) REFERENCES `users` (`id_number`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_history`
--

LOCK TABLES `password_history` WRITE;
/*!40000 ALTER TABLE `password_history` DISABLE KEYS */;
INSERT INTO `password_history` VALUES (1,'2023-0612','$2y$12$BTrpqdvenbl/e/oQupA.XunxkqltGiuxWJfCQbJGu160y95RF49.S','2026-11-27 00:43:43'),(2,'2023-0001','$2y$12$8moz9nkZVTuo37.DFN8/YOFj0uT/isMdC6IRBQdBxyf7zoOJ.nZle','2026-11-27 00:43:44'),(3,'2023-0601','$2y$12$0XMpDwTpUhZSDPFdoquE.uED2lIf6vVEJu94N3xTxsBwZxjT1Yy5.','2026-11-27 00:55:09'),(4,'2023-0602','$2y$12$RhTK0HJiTxyRGCHC/uAePO/R1wpLez7oaNGXYaOUoRR371R7iQTRW','2026-11-27 01:04:23'),(5,'2020-6666','$2y$12$xC.ZpBIBs1/n0GRwPwn0tO7q.AWfgz/RUvgsY6UECEHg6fVHobwwy','2026-11-27 01:42:19'),(6,'2022-0001','$2y$12$kQgBXX8ZT/wWEsQVpkbM3.2LWwEUzPQkNGVnoHpMlrpAOk.IEp7kW','2026-12-01 09:34:56'),(7,'2020-6660','$2y$12$M84XeCX.7j/BAI4aL.rn1.qJqu4GVMUPd9EOyjR5hIId4NjUu3g66','2026-12-01 22:25:37'),(8,'2020-6660','$2y$12$4bkcSYR456.QBgr3p4rOI.80ITnf9YECje.8XchnW28Zrrv/0JJua','2026-12-01 22:43:56'),(9,'2003-0606','$2y$12$kWwa8ZKNv3g.TYXUy3h8/Ofs8LKN4jyBPhDeQ7YXKI5G5n/OFTx7G','2026-12-09 18:12:30'),(10,'2003-0606','$2y$12$6DIs2BKmqSoW0jr/rbFOPeiqQ7G.0Hio0WV2TFSKlWvQ5qJJ8IuuO','2026-12-09 18:16:03'),(11,'2023-0001','$2y$12$0ePlmD.nhmUNpBdm59fgMui5CgJpfSVjve2TFhx3Rk/qY5F6jcH8C','2026-12-10 20:40:39'),(12,'2024-0001','$2y$12$nZWfcUGSx7fP1TRJSw2rle6WTMAYNDh4UuX2zqBn5fY4m.qP/BRtm','2026-12-10 20:40:39'),(13,'2024-0002','$2y$12$yzOljHyGYHE7Vp.cL27VBepnEUJWDCmaCmgICLnbvqyHdNAPe5Rzi','2026-12-10 20:40:41');
/*!40000 ALTER TABLE `password_history` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `screenings`
--

DROP TABLE IF EXISTS `screenings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `screenings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_number` char(9) NOT NULL,
  `duration` varchar(30) NOT NULL,
  `itch_level` tinyint(4) NOT NULL,
  `description` text NOT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_number` (`id_number`),
  CONSTRAINT `screenings_ibfk_1` FOREIGN KEY (`id_number`) REFERENCES `users` (`id_number`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `screenings`
--

LOCK TABLES `screenings` WRITE;
/*!40000 ALTER TABLE `screenings` DISABLE KEYS */;
INSERT INTO `screenings` VALUES (1,'2024-0001','1-4 weeks',7,'Dry, itchy red patches inside both elbows that flare up at night after sweating.','2026-12-10 20:40:44'),(2,'2024-0001','Less than a week',5,'Small raised hives on forearms after exposure to dust while cleaning.','2026-12-10 20:40:44'),(3,'2024-0002','1-3 months',4,'Persistent oily T-zone breakouts with small whiteheads along the jawline.','2026-12-10 20:40:44'),(4,'2020-6660','More than 3 months',6,'Scaly circular patch on upper back with mild itching after outdoor work.','2026-12-10 20:40:44'),(5,'2023-0612','1-4 weeks',3,'Faint light-colored spots on shoulders after sun exposure, slight flaking.','2026-12-10 20:40:44');
/*!40000 ALTER TABLE `screenings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `security_answers`
--

DROP TABLE IF EXISTS `security_answers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `security_answers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_number` char(9) NOT NULL,
  `q_no` tinyint(4) NOT NULL,
  `answer_hash` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_number` (`id_number`),
  CONSTRAINT `security_answers_ibfk_1` FOREIGN KEY (`id_number`) REFERENCES `users` (`id_number`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `security_answers`
--

LOCK TABLES `security_answers` WRITE;
/*!40000 ALTER TABLE `security_answers` DISABLE KEYS */;
INSERT INTO `security_answers` VALUES (1,'2023-0612',3,'$2y$12$ofjZYBHI8V9jjJLS2Kvq7uPdeR0ab6rV3f/15ZEIOhYAVAKIUEWOq'),(2,'2023-0612',6,'$2y$12$RjUl65U1dt2w9jc6QBhw9OUdu341GV8.aQ2.E6XiXYrftSgm04VB2'),(3,'2023-0612',8,'$2y$12$PAbNj.ofciXJBICqGq82puuWYb6mRnIHwqIzyjSHoJX9ASuwByU9q'),(4,'2023-0001',3,'$2y$12$1tDyEJxGdUwd2WpKhFrOIOb9zonbrzI5A7GmrVD7oR8FN7Rmco41C'),(5,'2023-0001',6,'$2y$12$UuegyRMD1KnMCMqN6vKvMeds9gZ2HlrBS9T6FtIunDcjv0U0urT1K'),(6,'2023-0001',8,'$2y$12$ehlZKNSelIqIXZEUGCxmEuzg9c7S2AEmdO3lp7PEjUpi5iNSkzFee'),(7,'2023-0601',3,'$2y$12$xR3LVD56LcNYp.5kaJXneeyY97yI0.Mjje2Ithjx25T7H/gbzWYai'),(8,'2023-0601',6,'$2y$12$NToaWFCsygbJDLCytLJP8uaY9s5NbMkXB01GWsHVHq5rLRxTaFklG'),(9,'2023-0601',8,'$2y$12$wkMFjQGwqOkhJagOYSAIle3oR1Gxx2tBltAFjpleAw0RsVdaVrVc.'),(10,'2023-0602',3,'$2y$12$Fpltr1zU.nvefuxE7aaMS.4miA.C2rQfaP08V9EuN/Mx.Awp4WtVW'),(11,'2023-0602',6,'$2y$12$jJSkMwsRP2DVTFbvXNv9SuMr5NyjEYs9dfETNlfij6p9drttjqnk2'),(12,'2023-0602',8,'$2y$12$9X/5GE9j950dr1e1ePf3nei1bT4CsoBFsO68GYJv5r/gUc1NgdWrK'),(13,'2020-6666',3,'$2y$12$LFITt/i1qObUwhBbze46/OKFl9xJrp0X5DkmzWkqGY7bVomVdRQc2'),(14,'2020-6666',6,'$2y$12$d/eEPzVe26TORjCqZDqM3OCIHq3EPL05eUIQbMOrevPKSpMvI/mOe'),(15,'2020-6666',8,'$2y$12$ckLV7DcHLKjden4t3x4Hu.pgnUD/TohCgAWgt.ugTV81U.ssGYBS2'),(16,'2022-0001',3,'$2y$12$dplSYsXUPsHgqJ/kVtL9tO1313p.tfayZK0UfU.2CKNp5QvGhHKKG'),(17,'2022-0001',6,'$2y$12$RZkSCxWpd6EkHOmSGJPAGOR3pdHOGmR77olM9SdJvQw2kyPbfX1jK'),(18,'2022-0001',8,'$2y$12$ukMiQAwnXq5yjokZ6F1./.Ljf3PxuXTbO.wDY..unPAbXvXp8irX.'),(19,'2020-6660',3,'$2y$12$d1i8lQUSXDvNxENpRlAeFO6GCdefkomJFjwnWsJhK2Whp5LKCjQoa'),(20,'2020-6660',6,'$2y$12$YAQuLDea/2TM514wmNZldO/5xzlI6spnhqXW/smyCh29Q8Ao3pJN2'),(21,'2020-6660',8,'$2y$12$1oGj34zYrVfN1fNiB0IWtu6KZ5npjr140PCT0mwd8FKX6Qwuu.FOK'),(22,'2003-0606',3,'$2y$12$gVKcbUzaimW1GVIQK7DXGO8jngPPJxf.uAyXbQAWXvKPaVP3iqtkG'),(23,'2003-0606',6,'$2y$12$oAmvSqYSo.OQMJvh7l05Y.CBPZHJbgJLRCM8FDqUhsjmrUkew5MS6'),(24,'2003-0606',8,'$2y$12$6WwmwtgTMuCYcG.uhAG8UuR0foqa/wjYcZPkGjN2woZzKjAjufmX6'),(25,'2024-0001',3,'$2y$12$B2COW/eK84yqh/y36sAaf.QiWBHb5Jb1rz7y4IaXEbU0KV/DA2MBe'),(26,'2024-0001',6,'$2y$12$CevYDCBrKFbFCyR/m9uoI.0LxyhPS.96F.2l5pQ3FijNAu7MHjv4.'),(27,'2024-0001',8,'$2y$12$2Cax9o20u0xoen.eb9XLle4KaqiaP.CgwPpBUNIVcuxaouM7tAF1q'),(28,'2024-0002',3,'$2y$12$nvA/Pn2dgVbrUGunyxmeweof/YV42cI85FutYYiJmPh9jpclQhw8a'),(29,'2024-0002',6,'$2y$12$l.P7fEeOXU4ZwDKtThpKD.dBDFi4JOpBu6fj0gD3gyJGNKRP/tdV6'),(30,'2024-0002',8,'$2y$12$iFbygdVPF9i1vs.MVc6p9eEjO.JDvdwoWXO5RpDmrj6djmd0R0wF2');
/*!40000 ALTER TABLE `security_answers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `security_flags`
--

DROP TABLE IF EXISTS `security_flags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `security_flags` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pattern_name` varchar(40) NOT NULL,
  `target` varchar(100) NOT NULL,
  `severity` enum('HIGH','MED') NOT NULL,
  `details` varchar(255) NOT NULL,
  `flag_date` date NOT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `one_per_day` (`pattern_name`,`target`,`flag_date`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `security_flags`
--

LOCK TABLES `security_flags` WRITE;
/*!40000 ALTER TABLE `security_flags` DISABLE KEYS */;
INSERT INTO `security_flags` VALUES (1,'IP over threshold','198.51.100.25','HIGH','10 failures, 6 usernames','2026-12-10','2026-12-10 20:40:51'),(2,'OTP guessing','TestUser01','MED','5 wrong OTPs in 10 min','2026-12-10','2026-12-10 20:40:51');
/*!40000 ALTER TABLE `security_flags` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id_number` char(9) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `middle_name` varchar(50) DEFAULT NULL,
  `family_name` varchar(50) NOT NULL,
  `name_ext` varchar(10) DEFAULT NULL,
  `birthdate` date NOT NULL,
  `age` tinyint(3) unsigned NOT NULL,
  `street` varchar(50) NOT NULL,
  `barangay` varchar(50) NOT NULL,
  `municipality` varchar(50) NOT NULL,
  `province` varchar(50) NOT NULL,
  `country` varchar(50) NOT NULL,
  `zip` char(4) NOT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(20) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `contact_enc` text NOT NULL,
  `skin_type` varchar(20) NOT NULL,
  `allergies` varchar(100) DEFAULT NULL,
  `last_checkup` date DEFAULT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `status` enum('pending','active') NOT NULL DEFAULT 'pending',
  `consent_at` datetime NOT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id_number`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES ('2003-0606','Jed',NULL,'Mendoza',NULL,'2005-06-07',21,'Purok 7','Marcos','Magallanes','Magallanes','Philippines','8604','braybern7@gmail.com','Dodz2005','$2y$12$6DIs2BKmqSoW0jr/rbFOPeiqQ7G.0Hio0WV2TFSKlWvQ5qJJ8IuuO','KE6WMY8OLQ9aq/GyGtslJUmb63V6+IuVisjnWwMcJDWwZrZ0IEVW','Normal',NULL,NULL,'user','active','2026-12-09 18:12:29','2026-12-09 18:12:29'),('2020-6660','Jed',NULL,'Mendoza',NULL,'2005-06-07',21,'Purok','Marcos','Magallanes','Magallanes','Philippines','8604','mendozajedy9@gmail.com','Jedy2000','$2y$12$4bkcSYR456.QBgr3p4rOI.80ITnf9YECje.8XchnW28Zrrv/0JJua','EAegVGbUsyLII+iFq8p8BBgD2qLFVG3S+7dDBRzhwrhQXwjVFyJt','Normal',NULL,NULL,'user','active','2026-12-01 22:25:36','2026-12-01 22:25:36'),('2020-6666','Dod','Bquirquir','Mad','Jr.','1999-02-14',27,'Purok','Marcos','Magallanes','Magallanes','Philippines','2026','mendozabajed2005@gmail.com','Dods2005','$2y$12$xC.ZpBIBs1/n0GRwPwn0tO7q.AWfgz/RUvgsY6UECEHg6fVHobwwy','a+T/ka4jQtAcJO3ZzzQ004tUxmSgbMHWIP58ARQNtLwBMB0vzZok','Dry',NULL,'2025-08-08','user','active','2026-11-27 01:42:17','2026-11-27 01:42:17'),('2022-0001','Jed',NULL,'Mendoza',NULL,'2005-06-07',21,'Purok 7','Marcos','Magallanes','Magallanes','Philippines','8604','mendozajed64@gmail.com','jedy2005','$2y$12$kQgBXX8ZT/wWEsQVpkbM3.2LWwEUzPQkNGVnoHpMlrpAOk.IEp7kW','ISc6pWImiamoxPuUkUKu0N2LzybYBDKIl5SRBdabFe9HbSD7k8kC','Normal',NULL,NULL,'user','active','2026-12-01 09:34:55','2026-12-01 09:34:55'),('2023-0001','Jed',NULL,'Mendoza',NULL,'2005-01-01',21,'Purok 1','Poblacion','Cabadbaran City','Agusan Del Norte','Philippines','8605','thenotyou+admin@gmail.com','ADMIN','$2y$12$0ePlmD.nhmUNpBdm59fgMui5CgJpfSVjve2TFhx3Rk/qY5F6jcH8C','Sh4VbzETqnJAa5xPsmk6N7LOZ0o0LHihBpsPRYdJ9oGAUPjeDr2T','Normal',NULL,NULL,'admin','active','2026-11-27 00:43:43','2026-11-27 00:43:43'),('2023-0601','Jed',NULL,'Mendoza',NULL,'2005-06-07',21,'Purok 7','Marcos','Magallanes','Magallanes','Philippines','8604','thenotyou17@gmail.com','Bajed2000','$2y$12$0XMpDwTpUhZSDPFdoquE.uED2lIf6vVEJu94N3xTxsBwZxjT1Yy5.','+zCVTtMqy/ytnvuhwzFVQmzbrHXYHEmy5124EHMPS1AtkBhjNbuk','Sensitive',NULL,'2025-02-14','user','pending','2026-11-27 00:55:08','2026-11-27 00:55:08'),('2023-0602','Jed',NULL,'Mendoza',NULL,'2005-06-07',21,'Purok 7','Marcos','Magallanes','Magallanes','Philippines','8604','mendzajedy8@gmail.com','Bajedy2005','$2y$12$RhTK0HJiTxyRGCHC/uAePO/R1wpLez7oaNGXYaOUoRR371R7iQTRW','KiRSP/GtolWS0r0kT3OazMELac6YYW3MkPqWso5vj60lV0opNaun','Normal',NULL,'2024-02-14','user','pending','2026-11-27 01:04:22','2026-11-27 01:04:22'),('2023-0612','Jed',NULL,'Mendoza',NULL,'2005-01-01',21,'Purok 1','Poblacion','Cabadbaran City','Agusan Del Norte','Philippines','8605','thenotyou@gmail.com','Bajed2005','$2y$12$BTrpqdvenbl/e/oQupA.XunxkqltGiuxWJfCQbJGu160y95RF49.S','K5bRhUBfn6FXe+Ht3Oml2Q4BnHx9DvfsNrxkuo633VvfKdzb4Jzw','Normal',NULL,NULL,'user','active','2026-11-27 00:43:41','2026-11-27 00:43:41'),('2024-0001','Maria','Clara','Santos',NULL,'2001-05-14',25,'Purok 2 Rizal St','Poblacion','Cabadbaran City','Agusan Del Norte','Philippines','8605','mendozajedy9+user1@gmail.com','TestUser01','$2y$12$nZWfcUGSx7fP1TRJSw2rle6WTMAYNDh4UuX2zqBn5fY4m.qP/BRtm','WOq+/lAMHrtFuo/ULwmjtdmtKUZ3ReCiQiyiIEAJhLlaZnsZLOWB','Sensitive','Dust, Pollen','2026-08-15','user','active','2026-12-10 20:40:39','2026-12-10 20:40:39'),('2024-0002','Carlo','Reyes','Navarro','Jr.','1999-11-03',27,'Purok 4 Mabini St','Tolosa','Cabadbaran City','Agusan Del Norte','Philippines','8605','mendozajedy9+user2@gmail.com','TestUser02','$2y$12$yzOljHyGYHE7Vp.cL27VBepnEUJWDCmaCmgICLnbvqyHdNAPe5Rzi','Tb02GQh8Kx4Khb+pxbcrvZGza17KCYx1hGDrHnT1WCea4/8ms85A','Combination','Seafood','2026-09-20','user','active','2026-12-10 20:40:41','2026-12-10 20:40:41');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-10 20:41:15
