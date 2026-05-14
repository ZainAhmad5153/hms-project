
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

/*!40000 DROP DATABASE IF EXISTS `hms`*/;

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `hms` /*!40100 DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci */;

USE `hms`;
DROP TABLE IF EXISTS `attendence`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `attendence` (
  `serial` int(11) NOT NULL AUTO_INCREMENT,
  `userId` varchar(10) NOT NULL,
  `date` date NOT NULL,
  `isAbsence` varchar(3) NOT NULL DEFAULT 'No',
  `isLeave` varchar(3) NOT NULL DEFAULT 'No',
  `remark` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`serial`),
  UNIQUE KEY `userId_date` (`userId`,`date`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Student attendance records';
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `attendence` WRITE;
/*!40000 ALTER TABLE `attendence` DISABLE KEYS */;
INSERT INTO `attendence` VALUES (2,'U0003','2026-04-24','No','No','Present','2026-04-25 12:38:04');
INSERT INTO `attendence` VALUES (3,'U0003','2026-04-23','No','No','Present','2026-04-25 12:38:04');
INSERT INTO `attendence` VALUES (4,'U0003','2026-04-22','Yes','No','Sick leave (informed)','2026-04-25 12:38:04');
INSERT INTO `attendence` VALUES (5,'U0004','2026-04-24','No','No','Present','2026-04-25 12:38:04');
INSERT INTO `attendence` VALUES (6,'U0004','2026-04-23','No','No','Present','2026-04-25 12:38:04');
INSERT INTO `attendence` VALUES (7,'U0005','2026-04-24','No','No','Present','2026-04-25 12:38:04');
INSERT INTO `attendence` VALUES (8,'U0006','2026-04-24','No','Yes','On approved leave','2026-04-25 12:38:04');
INSERT INTO `attendence` VALUES (9,'U0007','2026-04-24','No','No','Present','2026-04-25 12:38:04');
INSERT INTO `attendence` VALUES (10,'U0008','2026-04-24','No','No','Present','2026-04-25 12:38:04');
INSERT INTO `attendence` VALUES (11,'U0009','2026-04-24','No','No','Present','2026-04-25 12:38:04');
INSERT INTO `attendence` VALUES (12,'S001','0000-00-00','','','','2026-04-25 12:46:04');
INSERT INTO `attendence` VALUES (14,'S001','2026-04-25','No','No','E2E attendance','2026-04-25 12:48:29');
INSERT INTO `attendence` VALUES (15,'U0003','2026-04-25','No','No','E2E attendance','2026-04-25 12:50:01');
INSERT INTO `attendence` VALUES (16,'U0004','2026-04-25','No','No','E2E attendance','2026-04-25 13:05:40');
/*!40000 ALTER TABLE `attendence` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `auto_id`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `auto_id` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `prefix` varchar(10) NOT NULL,
  `number` int(11) NOT NULL DEFAULT 0,
  `description` varchar(20) NOT NULL DEFAULT '',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `prefix` (`prefix`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Auto ID generation';
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `auto_id` WRITE;
/*!40000 ALTER TABLE `auto_id` DISABLE KEYS */;
INSERT INTO `auto_id` VALUES (1,'UG',4,'User Group Id','2026-04-25 11:22:00');
INSERT INTO `auto_id` VALUES (2,'U',9,'User Id','2026-04-25 11:22:00');
INSERT INTO `auto_id` VALUES (3,'EMP',5,'Employee Id','2026-04-25 11:22:00');
INSERT INTO `auto_id` VALUES (4,'BL',9,'Block Id','2026-04-25 11:22:00');
INSERT INTO `auto_id` VALUES (5,'RM',12,'Room Number','2026-04-25 11:22:00');
INSERT INTO `auto_id` VALUES (6,'BIL',3,'Billing Id','2026-04-25 11:22:00');
/*!40000 ALTER TABLE `auto_id` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `billing`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `billing` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `billId` varchar(10) NOT NULL,
  `type` varchar(50) NOT NULL,
  `amount` decimal(18,2) NOT NULL,
  `billTo` varchar(80) NOT NULL,
  `billingDate` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Billing records';
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `billing` WRITE;
/*!40000 ALTER TABLE `billing` DISABLE KEYS */;
INSERT INTO `billing` VALUES (2,'BIL0001','Mess Bill',3500.00,'U0003','2026-04-20','2026-04-25 12:38:04');
INSERT INTO `billing` VALUES (3,'BIL0001','Room Rent',9000.00,'U0003','2026-04-20','2026-04-25 12:38:04');
INSERT INTO `billing` VALUES (4,'BIL0002','Mess Bill',3500.00,'U0004','2026-04-20','2026-04-25 12:38:04');
INSERT INTO `billing` VALUES (5,'BIL0002','Room Rent',9000.00,'U0004','2026-04-20','2026-04-25 12:38:04');
INSERT INTO `billing` VALUES (6,'BIL0003','Mess Bill',3500.00,'U0005','2026-04-21','2026-04-25 12:38:04');
INSERT INTO `billing` VALUES (7,'BIL0003','Room Rent',9000.00,'U0005','2026-04-21','2026-04-25 12:38:04');
/*!40000 ALTER TABLE `billing` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `blocks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `blocks` (
  `blockId` varchar(10) NOT NULL,
  `blockNo` varchar(10) NOT NULL,
  `blockName` varchar(30) NOT NULL,
  `description` varchar(80) NOT NULL,
  `isActive` varchar(1) NOT NULL DEFAULT 'Y',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`blockId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Building blocks information';
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `blocks` WRITE;
/*!40000 ALTER TABLE `blocks` DISABLE KEYS */;
INSERT INTO `blocks` VALUES ('BL0001','1','Cottage','Cottage Block 1','Y','2026-04-25 12:25:04');
INSERT INTO `blocks` VALUES ('BL0002','2','Iqbal Block','Allama Iqbal block for senior boys','Y','2026-04-25 12:38:04');
INSERT INTO `blocks` VALUES ('BL0003','3','Quaid Block','Quaid-e-Azam block for junior boys','Y','2026-04-25 12:38:04');
INSERT INTO `blocks` VALUES ('BL0004','4','Fatima Jinnah Block','Madar-e-Millat block for girls','Y','2026-04-25 12:38:04');
/*!40000 ALTER TABLE `blocks` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cost`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cost` (
  `serial` int(11) NOT NULL AUTO_INCREMENT,
  `type` varchar(50) NOT NULL,
  `amount` decimal(18,2) NOT NULL,
  `date` date NOT NULL,
  `description` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`serial`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Operational costs';
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cost` WRITE;
/*!40000 ALTER TABLE `cost` DISABLE KEYS */;
INSERT INTO `cost` VALUES (1,'AutoCost-20260425042826',250.00,'2026-04-25','auto cost','2026-04-25 11:28:27');
INSERT INTO `cost` VALUES (2,'Maintenance',18000.00,'2026-04-13','AC servicing for Iqbal Block','2026-04-25 12:38:04');
INSERT INTO `cost` VALUES (3,'Maintenance',6500.00,'2026-04-15','Plumbing repair, Quaid Block','2026-04-25 12:38:04');
INSERT INTO `cost` VALUES (4,'Cleaning',9000.00,'2026-04-17','Pest control + deep clean','2026-04-25 12:38:04');
INSERT INTO `cost` VALUES (5,'Furniture',24000.00,'2026-04-19','4 study chairs for Fatima Jinnah Block','2026-04-25 12:38:04');
INSERT INTO `cost` VALUES (6,'Stationery',2500.00,'2026-04-21','Notice board markers & paper','2026-04-25 12:38:04');
INSERT INTO `cost` VALUES (7,'Repair',7500.00,'2026-04-23','Generator battery replacement','2026-04-25 12:38:04');
/*!40000 ALTER TABLE `cost` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `deposit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `deposit` (
  `serial` int(11) NOT NULL AUTO_INCREMENT,
  `userId` varchar(10) NOT NULL,
  `amount` decimal(18,2) NOT NULL,
  `depositDate` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`serial`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Student deposits';
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `deposit` WRITE;
/*!40000 ALTER TABLE `deposit` DISABLE KEYS */;
INSERT INTO `deposit` VALUES (1,'U0003',25000.00,'2026-03-26','2026-04-25 12:38:04');
INSERT INTO `deposit` VALUES (2,'U0004',25000.00,'2026-03-28','2026-04-25 12:38:04');
INSERT INTO `deposit` VALUES (3,'U0005',25000.00,'2026-03-29','2026-04-25 12:38:04');
INSERT INTO `deposit` VALUES (4,'U0006',20000.00,'2026-03-30','2026-04-25 12:38:04');
INSERT INTO `deposit` VALUES (5,'U0007',30000.00,'2026-03-31','2026-04-25 12:38:04');
INSERT INTO `deposit` VALUES (6,'U0008',30000.00,'2026-04-03','2026-04-25 12:38:04');
INSERT INTO `deposit` VALUES (7,'U0009',20000.00,'2026-04-05','2026-04-25 12:38:04');
INSERT INTO `deposit` VALUES (8,'S001',0.00,'2026-04-25','2026-04-25 12:46:05');
INSERT INTO `deposit` VALUES (9,'U0003',20000.00,'2026-04-25','2026-04-25 12:48:08');
INSERT INTO `deposit` VALUES (10,'U0004',20000.00,'2026-04-25','2026-04-25 12:48:30');
INSERT INTO `deposit` VALUES (11,'U0005',20000.00,'2026-04-25','2026-04-25 12:50:02');
INSERT INTO `deposit` VALUES (12,'U0006',20000.00,'2026-04-25','2026-04-25 13:05:40');
/*!40000 ALTER TABLE `deposit` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `employee`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `employee` (
  `serial` int(11) NOT NULL AUTO_INCREMENT,
  `empId` varchar(10) NOT NULL,
  `userGroupId` varchar(10) NOT NULL,
  `name` varchar(50) NOT NULL,
  `empType` varchar(50) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `dob` date NOT NULL,
  `cellNo` varchar(15) NOT NULL,
  `address` varchar(150) NOT NULL,
  `doj` date NOT NULL,
  `designation` varchar(50) NOT NULL,
  `salary` decimal(18,2) NOT NULL,
  `blockNo` varchar(10) NOT NULL,
  `isActive` varchar(1) NOT NULL DEFAULT 'Y',
  `perPhoto` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`empId`),
  UNIQUE KEY `serial` (`serial`),
  UNIQUE KEY `cellNo` (`cellNo`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Employee/Staff information';
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `employee` WRITE;
/*!40000 ALTER TABLE `employee` DISABLE KEYS */;
INSERT INTO `employee` VALUES (2,'EMP0001','UG003','Muhammad Asif Raza','Permanent','Male','1985-03-12','03001112201','Mughalpura, Lahore','2024-01-15','Hostel Warden',65000.00,'2','Y','','2026-04-25 12:38:04');
INSERT INTO `employee` VALUES (3,'EMP0002','UG003','Imran Ahmed','Permanent','Male','1990-08-07','03001112202','Walton, Lahore Cantt','2024-02-01','Head Cook',45000.00,'2','Y','','2026-04-25 12:38:04');
INSERT INTO `employee` VALUES (4,'EMP0003','UG003','Nadia Khan','Permanent','Female','1992-11-22','03001112203','Faisal Town, Lahore','2024-03-10','Housekeeping Sup.',38000.00,'4','Y','','2026-04-25 12:38:04');
INSERT INTO `employee` VALUES (5,'EMP0004','UG003','Tariq Mahmood','Contract','Male','1988-06-18','03001112204','Township, Lahore','2024-04-05','Security Guard',32000.00,'3','Y','','2026-04-25 12:38:04');
INSERT INTO `employee` VALUES (6,'EMP0005','UG003','Saima Yousuf','Permanent','Female','1987-09-30','03001112205','Iqbal Town, Lahore','2024-05-20','Accountant',55000.00,'2','Y','','2026-04-25 12:38:04');
INSERT INTO `employee` VALUES (1,'EMP001','UG003','Sample Employee','Warden','Male','1990-01-01','03000000111','Hostel Address','2026-04-25','Warden',35000.00,'B-1','Y','','2026-04-25 11:22:24');
/*!40000 ALTER TABLE `employee` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `feesinfo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `feesinfo` (
  `serial` int(11) NOT NULL AUTO_INCREMENT,
  `type` varchar(80) NOT NULL,
  `description` varchar(100) DEFAULT NULL,
  `amount` decimal(18,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`serial`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Fee structure information';
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `feesinfo` WRITE;
/*!40000 ALTER TABLE `feesinfo` DISABLE KEYS */;
INSERT INTO `feesinfo` VALUES (1,'Mess Bill','Monthly Mess Bill',3500.00,'2026-04-25 11:22:00');
INSERT INTO `feesinfo` VALUES (2,'Room Rent','Monthly Room Rent',3000.00,'2026-04-25 11:22:00');
INSERT INTO `feesinfo` VALUES (3,'Electricity','Monthly Electricity Bill',500.00,'2026-04-25 11:22:00');
INSERT INTO `feesinfo` VALUES (4,'Student','Tuition Fees',180000.00,'2026-04-25 12:22:06');
INSERT INTO `feesinfo` VALUES (5,'Hostel Security Deposit','Refundable on graduation',25000.00,'2026-04-25 12:38:04');
INSERT INTO `feesinfo` VALUES (6,'Internet Charges','Monthly hostel WiFi',500.00,'2026-04-25 12:38:04');
INSERT INTO `feesinfo` VALUES (7,'Maintenance Fee','Quarterly building upkeep',1500.00,'2026-04-25 12:38:04');
/*!40000 ALTER TABLE `feesinfo` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `meal`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `meal` (
  `serial` int(11) NOT NULL AUTO_INCREMENT,
  `userId` varchar(10) NOT NULL,
  `noOfMeal` int(11) NOT NULL,
  `date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`serial`),
  UNIQUE KEY `userId_date` (`userId`,`date`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Student meal records';
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `meal` WRITE;
/*!40000 ALTER TABLE `meal` DISABLE KEYS */;
INSERT INTO `meal` VALUES (1,'S001',2,'2026-04-25','2026-04-25 11:28:27');
INSERT INTO `meal` VALUES (2,'U0003',2,'2026-04-24','2026-04-25 12:38:04');
INSERT INTO `meal` VALUES (3,'U0003',3,'2026-04-23','2026-04-25 12:38:04');
INSERT INTO `meal` VALUES (4,'U0003',2,'2026-04-22','2026-04-25 12:38:04');
INSERT INTO `meal` VALUES (5,'U0004',3,'2026-04-24','2026-04-25 12:38:04');
INSERT INTO `meal` VALUES (6,'U0004',2,'2026-04-23','2026-04-25 12:38:04');
INSERT INTO `meal` VALUES (7,'U0005',3,'2026-04-24','2026-04-25 12:38:04');
INSERT INTO `meal` VALUES (8,'U0006',2,'2026-04-24','2026-04-25 12:38:04');
INSERT INTO `meal` VALUES (9,'U0007',3,'2026-04-24','2026-04-25 12:38:04');
INSERT INTO `meal` VALUES (10,'U0008',2,'2026-04-24','2026-04-25 12:38:04');
INSERT INTO `meal` VALUES (11,'U0009',3,'2026-04-24','2026-04-25 12:38:04');
INSERT INTO `meal` VALUES (12,'U0003',3,'2026-04-25','2026-04-25 12:48:07');
INSERT INTO `meal` VALUES (13,'U0004',3,'2026-04-25','2026-04-25 12:48:29');
INSERT INTO `meal` VALUES (14,'U0005',3,'2026-04-25','2026-04-25 12:50:01');
INSERT INTO `meal` VALUES (15,'U0006',3,'2026-04-25','2026-04-25 13:05:39');
/*!40000 ALTER TABLE `meal` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `mealrate`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mealrate` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `rate` decimal(18,2) NOT NULL DEFAULT 0.00,
  `note` varchar(100) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Meal rate configuration';
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `mealrate` WRITE;
/*!40000 ALTER TABLE `mealrate` DISABLE KEYS */;
INSERT INTO `mealrate` VALUES (1,180.00,'Pakistani-style meal (April 2026 rate)','2026-04-25 12:38:04');
/*!40000 ALTER TABLE `mealrate` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `notice`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notice` (
  `serial` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL,
  `description` varchar(500) NOT NULL,
  `createdDate` datetime NOT NULL,
  PRIMARY KEY (`serial`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Notice board';
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `notice` WRITE;
/*!40000 ALTER TABLE `notice` DISABLE KEYS */;
INSERT INTO `notice` VALUES (2,'Eid-ul-Fitr Holidays','Hostel will remain closed from 1st-7th of Eid-ul-Fitr. Students are requested to vacate rooms or notify the warden if staying back.','2026-04-19 05:38:04');
INSERT INTO `notice` VALUES (3,'Mess Menu Update','Starting next week the mess will introduce a Friday biryani special and weekly haleem night. Suggestions can be dropped at the warden office.','2026-04-21 05:38:04');
INSERT INTO `notice` VALUES (4,'Pakistan Day Function','A Pakistan Day flag-hoisting and Naat competition will be held on 23rd March in the common hall. All hostelites are encouraged to attend.','2026-04-22 05:38:04');
INSERT INTO `notice` VALUES (5,'Fee Payment Reminder','April month hostel fees must be cleared before 10th. Late payments will incur a Rs. 500 surcharge.','2026-04-23 05:38:04');
INSERT INTO `notice` VALUES (6,'Generator Maintenance','Backup generator maintenance scheduled this Sunday 9 AM - 12 PM. WiFi may be intermittent during this window.','2026-04-24 05:38:04');
/*!40000 ALTER TABLE `notice` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `payment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payment` (
  `serial` int(11) NOT NULL AUTO_INCREMENT,
  `paymentTo` varchar(100) NOT NULL,
  `amount` decimal(18,2) NOT NULL,
  `paymentDate` date NOT NULL,
  `paymentBy` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`serial`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Vendor and operational payments';
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `payment` WRITE;
/*!40000 ALTER TABLE `payment` DISABLE KEYS */;
INSERT INTO `payment` VALUES (1,'AutoVendor',300.00,'2026-04-25','Cash','auto vendor payment','2026-04-25 11:28:27');
INSERT INTO `payment` VALUES (2,'Karachi Electric (KE)',45000.00,'2026-04-15','Bank Transfer','Monthly electricity bill','2026-04-25 12:38:04');
INSERT INTO `payment` VALUES (3,'SNGPL Sui Gas',12000.00,'2026-04-16','Bank Transfer','Monthly gas connection','2026-04-25 12:38:04');
INSERT INTO `payment` VALUES (4,'WASA Lahore',8000.00,'2026-04-17','Bank Transfer','Monthly water bill','2026-04-25 12:38:04');
INSERT INTO `payment` VALUES (5,'Al-Madina Grocery Store',85000.00,'2026-04-18','Cheque','Mess groceries (1st half)','2026-04-25 12:38:04');
INSERT INTO `payment` VALUES (6,'Khan Butcher House',35000.00,'2026-04-19','Cash','Mutton & chicken supplies','2026-04-25 12:38:04');
INSERT INTO `payment` VALUES (7,'PTCL',3500.00,'2026-04-20','JazzCash','Internet & telephone','2026-04-25 12:38:04');
INSERT INTO `payment` VALUES (8,'NayaTel Fiber',9000.00,'2026-04-21','Bank Transfer','Hostel WiFi','2026-04-25 12:38:04');
INSERT INTO `payment` VALUES (9,'Bismillah Stationery',4500.00,'2026-04-22','Cash','Office stationery & registers','2026-04-25 12:38:04');
/*!40000 ALTER TABLE `payment` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `rooms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rooms` (
  `roomId` varchar(10) NOT NULL,
  `roomNo` varchar(20) NOT NULL,
  `blockId` varchar(10) NOT NULL,
  `noOfSeat` int(11) NOT NULL,
  `description` varchar(50) DEFAULT NULL,
  `isActive` varchar(1) NOT NULL DEFAULT 'Y',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`roomId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Room information';
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `rooms` WRITE;
/*!40000 ALTER TABLE `rooms` DISABLE KEYS */;
INSERT INTO `rooms` VALUES ('RM0001','1','1',3,'','Y','2026-04-25 12:25:29');
INSERT INTO `rooms` VALUES ('RM0002','101','2',4,'Iqbal Block Room 101','Y','2026-04-25 12:38:04');
INSERT INTO `rooms` VALUES ('RM0003','102','2',4,'Iqbal Block Room 102','Y','2026-04-25 12:38:04');
INSERT INTO `rooms` VALUES ('RM0004','201','3',3,'Quaid Block Room 201','Y','2026-04-25 12:38:04');
INSERT INTO `rooms` VALUES ('RM0005','202','3',3,'Quaid Block Room 202','Y','2026-04-25 12:38:04');
INSERT INTO `rooms` VALUES ('RM0006','301','4',4,'Fatima Jinnah Block Room 301','Y','2026-04-25 12:38:04');
INSERT INTO `rooms` VALUES ('RM0007','302','4',4,'Fatima Jinnah Block Room 302','Y','2026-04-25 12:38:04');
/*!40000 ALTER TABLE `rooms` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `salary`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `salary` (
  `serial` int(11) NOT NULL AUTO_INCREMENT,
  `empId` varchar(10) NOT NULL,
  `monthyear` varchar(20) NOT NULL,
  `amount` decimal(18,2) NOT NULL,
  `addedDate` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`serial`),
  UNIQUE KEY `empId_monthyear` (`empId`,`monthyear`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `salary` WRITE;
/*!40000 ALTER TABLE `salary` DISABLE KEYS */;
INSERT INTO `salary` VALUES (1,'EMP0001','March-2026',65000.00,'2026-03-26 05:38:04','2026-04-25 12:38:04');
INSERT INTO `salary` VALUES (2,'EMP0002','March-2026',45000.00,'2026-03-26 05:38:04','2026-04-25 12:38:04');
INSERT INTO `salary` VALUES (3,'EMP0003','March-2026',38000.00,'2026-03-26 05:38:04','2026-04-25 12:38:04');
INSERT INTO `salary` VALUES (4,'EMP0004','March-2026',32000.00,'2026-03-26 05:38:04','2026-04-25 12:38:04');
INSERT INTO `salary` VALUES (5,'EMP0005','March-2026',55000.00,'2026-03-26 05:38:04','2026-04-25 12:38:04');
INSERT INTO `salary` VALUES (6,'EMP0001','February-2026',65000.00,'2026-02-24 05:38:04','2026-04-25 12:38:04');
INSERT INTO `salary` VALUES (7,'EMP0002','February-2026',45000.00,'2026-02-24 05:38:04','2026-04-25 12:38:04');
INSERT INTO `salary` VALUES (8,'','Oct-2025',35000.00,'2026-04-25 14:46:04','2026-04-25 12:46:04');
INSERT INTO `salary` VALUES (9,'EMP0001','Apr-2025',35000.00,'2026-04-25 14:48:07','2026-04-25 12:48:07');
INSERT INTO `salary` VALUES (10,'EMP0002','Apr-2025',35000.00,'2026-04-25 14:48:28','2026-04-25 12:48:28');
INSERT INTO `salary` VALUES (11,'EMP0003','Apr-2025',35000.00,'2026-04-25 14:50:01','2026-04-25 12:50:01');
INSERT INTO `salary` VALUES (12,'EMP0004','Apr-2025',35000.00,'2026-04-25 15:05:39','2026-04-25 13:05:39');
/*!40000 ALTER TABLE `salary` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `seataloc`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `seataloc` (
  `serial` int(11) NOT NULL AUTO_INCREMENT,
  `userId` varchar(10) NOT NULL,
  `blockNo` varchar(10) NOT NULL,
  `roomNo` varchar(20) NOT NULL,
  `monthlyRent` decimal(18,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`serial`),
  UNIQUE KEY `userId` (`userId`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `seataloc` WRITE;
/*!40000 ALTER TABLE `seataloc` DISABLE KEYS */;
INSERT INTO `seataloc` VALUES (1,'U0003','2','101',12000.00,'2026-04-25 12:38:04');
INSERT INTO `seataloc` VALUES (2,'U0004','2','101',12000.00,'2026-04-25 12:38:04');
INSERT INTO `seataloc` VALUES (3,'U0005','2','102',12000.00,'2026-04-25 12:38:04');
INSERT INTO `seataloc` VALUES (4,'U0006','3','201',10000.00,'2026-04-25 12:38:04');
INSERT INTO `seataloc` VALUES (5,'U0007','4','301',13000.00,'2026-04-25 12:38:04');
INSERT INTO `seataloc` VALUES (6,'U0008','4','301',13000.00,'2026-04-25 12:38:04');
INSERT INTO `seataloc` VALUES (7,'U0009','3','202',10000.00,'2026-04-25 12:38:04');
INSERT INTO `seataloc` VALUES (8,'S001','1','1',6500.00,'2026-04-25 12:46:03');
INSERT INTO `seataloc` VALUES (9,'U0010','1','1',6500.00,'2026-04-25 12:50:00');
INSERT INTO `seataloc` VALUES (10,'U0011','1','1',6500.00,'2026-04-25 13:05:38');
/*!40000 ALTER TABLE `seataloc` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `stdpayment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `stdpayment` (
  `serial` int(11) NOT NULL AUTO_INCREMENT,
  `userId` varchar(10) NOT NULL,
  `paymentBy` varchar(50) NOT NULL,
  `transNo` varchar(50) NOT NULL,
  `amount` decimal(18,2) NOT NULL,
  `transDate` date NOT NULL,
  `remark` varchar(50) NOT NULL,
  `isApprove` varchar(3) NOT NULL DEFAULT 'No',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`serial`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Student payments';
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `stdpayment` WRITE;
/*!40000 ALTER TABLE `stdpayment` DISABLE KEYS */;
INSERT INTO `stdpayment` VALUES (1,'S001','Cash','TX-20260425042826',500.00,'2026-04-25','auto payment','Yes','2026-04-25 11:28:27');
INSERT INTO `stdpayment` VALUES (2,'U0003','Bank Transfer','TXN-PK-001',12000.00,'2026-04-18','Mess + Room rent (April)','Yes','2026-04-25 12:38:04');
INSERT INTO `stdpayment` VALUES (3,'U0004','JazzCash','TXN-PK-002',12000.00,'2026-04-19','Mess + Room rent (April)','Yes','2026-04-25 12:38:04');
INSERT INTO `stdpayment` VALUES (4,'U0005','EasyPaisa','TXN-PK-003',12000.00,'2026-04-20','Mess + Room rent (April)','No','2026-04-25 12:38:04');
INSERT INTO `stdpayment` VALUES (5,'U0006','Bank Transfer','TXN-PK-004',10000.00,'2026-04-21','Room rent only (April)','Yes','2026-04-25 12:38:04');
INSERT INTO `stdpayment` VALUES (6,'U0007','Cash','TXN-PK-005',13000.00,'2026-04-22','Mess + Room rent (April)','No','2026-04-25 12:38:04');
INSERT INTO `stdpayment` VALUES (7,'U0008','JazzCash','TXN-PK-006',13000.00,'2026-04-23','Full month payment','No','2026-04-25 12:38:04');
INSERT INTO `stdpayment` VALUES (8,'U0009','Bank Transfer','TXN-PK-007',10000.00,'2026-04-24','Room rent (April)','No','2026-04-25 12:38:04');
/*!40000 ALTER TABLE `stdpayment` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `studentinfo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `studentinfo` (
  `serial` int(11) NOT NULL AUTO_INCREMENT,
  `userId` varchar(10) NOT NULL,
  `userGroupId` varchar(10) NOT NULL,
  `name` varchar(50) NOT NULL,
  `studentId` varchar(15) NOT NULL,
  `cellNo` varchar(15) NOT NULL,
  `email` varchar(80) NOT NULL,
  `nameOfInst` varchar(100) NOT NULL,
  `program` varchar(80) NOT NULL,
  `batchNo` varchar(10) NOT NULL,
  `gender` varchar(8) NOT NULL,
  `dob` date NOT NULL,
  `bloodGroup` varchar(5) NOT NULL,
  `nationality` varchar(30) NOT NULL,
  `nationalId` varchar(20) DEFAULT NULL,
  `passportNo` varchar(20) DEFAULT NULL,
  `fatherName` varchar(50) NOT NULL,
  `motherName` varchar(50) NOT NULL,
  `fatherCellNo` varchar(15) NOT NULL,
  `motherCellNo` varchar(15) NOT NULL,
  `localGuardian` varchar(50) NOT NULL,
  `localGuardianCell` varchar(15) NOT NULL,
  `presentAddress` varchar(150) NOT NULL,
  `parmanentAddress` varchar(150) NOT NULL,
  `perPhoto` varchar(20) NOT NULL,
  `admitDate` date NOT NULL,
  `isActive` varchar(1) NOT NULL DEFAULT 'Y',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`serial`),
  UNIQUE KEY `userId` (`userId`),
  UNIQUE KEY `studentId` (`studentId`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `cellNo` (`cellNo`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Student personal information';
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `studentinfo` WRITE;
/*!40000 ALTER TABLE `studentinfo` DISABLE KEYS */;
INSERT INTO `studentinfo` VALUES (1,'S001','UG004','Sample Student','STD-S001','03000000001','student@example.com','Demo University','BSCS','2022','Male','2002-01-01','O(+)','Pakistani','11111-1111111-1','','Father Name','Mother Name','03000000002','03000000003','Guardian Name','03000000004','Present Address','Permanent Address','','2026-04-25','Y','2026-04-25 11:22:24');
INSERT INTO `studentinfo` VALUES (2,'U0003','UG004','Sandeep Kumar','20K-1811','03342935700','sandeep@gmail.com','Fast Nuces Karachi','Computer Science','20K','Male','2002-03-09','A(+)','Pakistan','1234','','Wasdev','Meena','03332988748','03342935700','Ismail','03342935700','123','123','U0003.png','2026-04-25','Y','2026-04-25 12:17:28');
INSERT INTO `studentinfo` VALUES (3,'U0004','UG004','Ahmed Hassan Khan','BSCS-2026-001','03001234501','ahmed.hassan@uet.edu.pk','UET Lahore','BS Computer Science','2026','Male','2003-04-12','B(+)','Pakistani','35202-1234567-1','','Muhammad Hassan Khan','Saima Hassan','03001000001','03331000002','Tariq Mahmood Khan','03211000003','House 12, Gulberg III, Lahore','Mohalla Khan, Sialkot','','2026-04-25','Y','2026-04-25 12:38:04');
INSERT INTO `studentinfo` VALUES (4,'U0005','UG004','Bilal Raza Sheikh','BSCS-2026-002','03012345602','bilal.raza@nust.edu.pk','NUST Islamabad','BS Software Engineering','2026','Male','2002-09-21','O(+)','Pakistani','61101-9876543-2','','Raza Ahmad Sheikh','Nasreen Bano','03001000010','03331000011','Asif Sheikh','03211000012','F-7/3, Islamabad','Sheikhupura','','2026-04-25','Y','2026-04-25 12:38:04');
INSERT INTO `studentinfo` VALUES (5,'U0006','UG004','Hassan Ali Malik','BSEE-2026-003','03023456703','hassan.malik@giki.edu.pk','GIKI Topi','BS Electrical Engg.','2026','Male','2003-01-15','A(+)','Pakistani','37405-1112233-3','','Ali Malik','Rubina Malik','03001000020','03331000021','Zahid Malik','03211000022','Hostel-5, GIKI Campus, Topi','Abbottabad','','2026-04-25','Y','2026-04-25 12:38:04');
INSERT INTO `studentinfo` VALUES (6,'U0007','UG004','Ayesha Tariq Butt','BSSE-2026-004','03034567804','ayesha.tariq@fast.edu.pk','FAST-NUCES Lahore','BS Software Engg.','2026','Female','2003-07-08','AB(+)','Pakistani','35201-2223344-4','','Tariq Butt','Shaista Butt','03001000030','03331000031','Salman Butt','03211000032','DHA Phase 5, Lahore','Faisalabad','','2026-04-25','Y','2026-04-25 12:38:04');
INSERT INTO `studentinfo` VALUES (7,'U0008','UG004','Fatima Iqbal Shahzad','BBA-2026-005','03045678905','fatima.iqbal@lums.edu.pk','LUMS Lahore','BBA','2026','Female','2003-11-30','O(-)','Pakistani','35202-3334455-5','AB1234567','Iqbal Shahzad','Saba Iqbal','03001000040','03331000041','Nadeem Shahzad','03211000042','Model Town, Lahore','Multan','','2026-04-25','Y','2026-04-25 12:38:04');
INSERT INTO `studentinfo` VALUES (8,'U0009','UG004','Usman Javed Ch.','BSAI-2026-006','03056789006','usman.javed@itu.edu.pk','ITU Lahore','BS Artificial Intel.','2026','Male','2003-05-19','B(-)','Pakistani','36302-4445566-6','','Javed Iqbal Ch.','Tahira Bibi','03001000050','03331000051','Imran Ch.','03211000052','Walton Road, Lahore Cantt','Bahawalpur','','2026-04-25','Y','2026-04-25 12:38:04');
/*!40000 ALTER TABLE `studentinfo` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `timeset`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `timeset` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `inTime` varchar(15) NOT NULL,
  `outTime` varchar(15) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Time settings';
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `timeset` WRITE;
/*!40000 ALTER TABLE `timeset` DISABLE KEYS */;
INSERT INTO `timeset` VALUES (1,'09:00 AM','06:00 PM','2026-04-25 11:22:00');
/*!40000 ALTER TABLE `timeset` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `usergroup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `usergroup` (
  `serial` int(11) NOT NULL AUTO_INCREMENT,
  `id` varchar(10) NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` varchar(100) NOT NULL,
  PRIMARY KEY (`serial`),
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='User role categories';
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `usergroup` WRITE;
/*!40000 ALTER TABLE `usergroup` DISABLE KEYS */;
INSERT INTO `usergroup` VALUES (1,'UG001','Admin','System Administrator');
INSERT INTO `usergroup` VALUES (2,'UG002','Supervisor','Hostel Supervisor');
INSERT INTO `usergroup` VALUES (3,'UG003','Employee','Staff Employee');
INSERT INTO `usergroup` VALUES (4,'UG004','Student','Student');
/*!40000 ALTER TABLE `usergroup` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `serial` int(11) NOT NULL AUTO_INCREMENT,
  `userId` varchar(10) NOT NULL,
  `userGroupId` varchar(10) NOT NULL,
  `name` varchar(100) NOT NULL,
  `loginId` varchar(150) NOT NULL,
  `password` varchar(50) NOT NULL,
  `verifyCode` varchar(10) NOT NULL,
  `expireDate` date NOT NULL,
  `isVerifed` varchar(1) NOT NULL DEFAULT 'Y',
  PRIMARY KEY (`serial`),
  UNIQUE KEY `userId` (`userId`),
  UNIQUE KEY `loginId` (`loginId`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='System users authentication';
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'U001','UG001','System Administrator','admin','06ee6f3c8a20c8f9713e879d35549760','av799','2030-12-31','Y');
INSERT INTO `users` VALUES (2,'S001','UG004','Sample Student','student','ad6a280417a0f533d8b670c61667e1a0','vhms2115','2030-12-31','Y');
INSERT INTO `users` VALUES (3,'EMP001','UG003','Sample Employee','employee','d15d7f2ea9714830336b59ab4b676f88','vhms2115','2030-12-31','Y');
INSERT INTO `users` VALUES (4,'U0003','UG004','Sandeep Kumar','20K-1811','29fe3e566942ad53736dbd00ceea7f8e','vhms2115','2115-01-04','Y');
INSERT INTO `users` VALUES (5,'U0004','UG004','Ahmed Hassan Khan','BSCS-2026-001','4714c1cb7629a49d94da6c3db6cfd760','vhms2115','2030-12-31','Y');
INSERT INTO `users` VALUES (6,'U0005','UG004','Bilal Raza Sheikh','BSCS-2026-002','4714c1cb7629a49d94da6c3db6cfd760','vhms2115','2030-12-31','Y');
INSERT INTO `users` VALUES (7,'U0006','UG004','Hassan Ali Malik','BSEE-2026-003','4714c1cb7629a49d94da6c3db6cfd760','vhms2115','2030-12-31','Y');
INSERT INTO `users` VALUES (8,'U0007','UG004','Ayesha Tariq Butt','BSSE-2026-004','4714c1cb7629a49d94da6c3db6cfd760','vhms2115','2030-12-31','Y');
INSERT INTO `users` VALUES (9,'U0008','UG004','Fatima Iqbal Shahzad','BBA-2026-005','4714c1cb7629a49d94da6c3db6cfd760','vhms2115','2030-12-31','Y');
INSERT INTO `users` VALUES (10,'U0009','UG004','Usman Javed Ch.','BSAI-2026-006','4714c1cb7629a49d94da6c3db6cfd760','vhms2115','2030-12-31','Y');
INSERT INTO `users` VALUES (11,'EMP0001','UG003','Muhammad Asif Raza','03001112201','d15d7f2ea9714830336b59ab4b676f88','vhms2115','2030-12-31','Y');
INSERT INTO `users` VALUES (12,'EMP0002','UG003','Imran Ahmed','03001112202','d15d7f2ea9714830336b59ab4b676f88','vhms2115','2030-12-31','Y');
INSERT INTO `users` VALUES (13,'EMP0003','UG003','Nadia Khan','03001112203','d15d7f2ea9714830336b59ab4b676f88','vhms2115','2030-12-31','Y');
INSERT INTO `users` VALUES (14,'EMP0004','UG003','Tariq Mahmood','03001112204','d15d7f2ea9714830336b59ab4b676f88','vhms2115','2030-12-31','Y');
INSERT INTO `users` VALUES (15,'EMP0005','UG003','Saima Yousuf','03001112205','d15d7f2ea9714830336b59ab4b676f88','vhms2115','2030-12-31','Y');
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

