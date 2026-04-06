-- ====================================================================
-- Hostel Management System (HMS) - Database Schema
-- ====================================================================
-- Project:     Final Year Project - Hostel Management System
-- Author:      Muhammad Zain Ahmad,Shoaib Riaz,Mueen-UI Din,Aamir Arshad,Anas Jamil.
-- University:  MNS-UET-Multan
-- Department:  Computer Science 
-- Course:      Final Year Project
-- Date:        March 2026
-- ====================================================================

-- ====================================================================
-- DATABASE CREATION
-- ====================================================================

DROP DATABASE IF EXISTS `hms`;
CREATE DATABASE `hms`;
USE `hms`;

-- ====================================================================
-- TABLE STRUCTURES
-- ====================================================================

-- --------------------------------------------------------
-- Table: usergroup - Stores user role categories
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `usergroup` (
    `serial` INT(11) NOT NULL AUTO_INCREMENT,
    `id` VARCHAR(10) NOT NULL,
    `name` VARCHAR(50) NOT NULL,
    `description` VARCHAR(100) NOT NULL,
    PRIMARY KEY (`serial`),
    UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='User role categories';

-- --------------------------------------------------------
-- Table: users - System users authentication
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
    `serial` INT(11) NOT NULL AUTO_INCREMENT,
    `userId` VARCHAR(10) NOT NULL,
    `userGroupId` VARCHAR(10) NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `loginId` VARCHAR(150) NOT NULL,
    `password` VARCHAR(50) NOT NULL,
    `verifyCode` VARCHAR(10) NOT NULL,
    `expireDate` DATE NOT NULL,
    `isVerifed` VARCHAR(1) NOT NULL DEFAULT 'Y',
    PRIMARY KEY (`serial`),
    UNIQUE KEY `userId` (`userId`),
    UNIQUE KEY `loginId` (`loginId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='System users authentication';

-- --------------------------------------------------------
-- Table: studentinfo - Student personal information
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `studentinfo` (
    `serial` INT(11) NOT NULL AUTO_INCREMENT,
    `userId` VARCHAR(10) NOT NULL,
    `userGroupId` VARCHAR(10) NOT NULL,
    `name` VARCHAR(50) NOT NULL,
    `studentId` VARCHAR(15) NOT NULL,
    `cellNo` VARCHAR(15) NOT NULL,
    `email` VARCHAR(80) NOT NULL,
    `nameOfInst` VARCHAR(100) NOT NULL,
    `program` VARCHAR(80) NOT NULL,
    `batchNo` VARCHAR(10) NOT NULL,
    `gender` VARCHAR(8) NOT NULL,
    `dob` DATE NOT NULL,
    `bloodGroup` VARCHAR(5) NOT NULL,
    `nationality` VARCHAR(30) NOT NULL,
    `nationalId` VARCHAR(20) DEFAULT NULL,
    `passportNo` VARCHAR(20) DEFAULT NULL,
    `fatherName` VARCHAR(50) NOT NULL,
    `motherName` VARCHAR(50) NOT NULL,
    `fatherCellNo` VARCHAR(15) NOT NULL,
    `motherCellNo` VARCHAR(15) NOT NULL,
    `localGuardian` VARCHAR(50) NOT NULL,
    `localGuardianCell` VARCHAR(15) NOT NULL,
    `presentAddress` VARCHAR(150) NOT NULL,
    `parmanentAddress` VARCHAR(150) NOT NULL,
    `perPhoto` VARCHAR(20) NOT NULL,
    `admitDate` DATE NOT NULL,
    `isActive` VARCHAR(1) NOT NULL DEFAULT 'Y',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`serial`),
    UNIQUE KEY `userId` (`userId`),
    UNIQUE KEY `studentId` (`studentId`),
    UNIQUE KEY `email` (`email`),
    UNIQUE KEY `cellNo` (`cellNo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='Student personal information';

-- --------------------------------------------------------
-- Table: employee - Staff/Employee information
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `employee` (
    `serial` INT(11) NOT NULL AUTO_INCREMENT,
    `empId` VARCHAR(10) NOT NULL,
    `userGroupId` VARCHAR(10) NOT NULL,
    `name` VARCHAR(50) NOT NULL,
    `empType` VARCHAR(50) NOT NULL,
    `gender` VARCHAR(10) NOT NULL,
    `dob` DATE NOT NULL,
    `cellNo` VARCHAR(15) NOT NULL,
    `address` VARCHAR(150) NOT NULL,
    `doj` DATE NOT NULL,
    `designation` VARCHAR(50) NOT NULL,
    `salary` DECIMAL(18,2) NOT NULL,
    `blockNo` VARCHAR(10) NOT NULL,
    `isActive` VARCHAR(1) NOT NULL DEFAULT 'Y',
    `perPhoto` VARCHAR(20) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`empId`),
    UNIQUE KEY `serial` (`serial`),
    UNIQUE KEY `cellNo` (`cellNo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='Employee/Staff information';

-- --------------------------------------------------------
-- Table: rooms - Room information
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `rooms` (
    `roomId` VARCHAR(10) NOT NULL,
    `roomNo` VARCHAR(20) NOT NULL,
    `blockId` VARCHAR(10) NOT NULL,
    `noOfSeat` INT(11) NOT NULL,
    `description` VARCHAR(50) DEFAULT NULL,
    `isActive` VARCHAR(1) NOT NULL DEFAULT 'Y',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`roomId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='Room information';

-- --------------------------------------------------------
-- Table: blocks - Building block information
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `blocks` (
    `blockId` VARCHAR(10) NOT NULL,
    `blockNo` VARCHAR(10) NOT NULL,
    `blockName` VARCHAR(30) NOT NULL,
    `description` VARCHAR(80) NOT NULL,
    `isActive` VARCHAR(1) NOT NULL DEFAULT 'Y',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`blockId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='Building blocks information';

-- --------------------------------------------------------
-- Table: attendence - Student attendance records
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `attendence` (
    `serial` INT(11) NOT NULL AUTO_INCREMENT,
    `userId` VARCHAR(10) NOT NULL,
    `date` DATE NOT NULL,
    `isAbsence` VARCHAR(3) NOT NULL DEFAULT 'No',
    `isLeave` VARCHAR(3) NOT NULL DEFAULT 'No',
    `remark` VARCHAR(100) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`serial`),
    UNIQUE KEY `userId_date` (`userId`, `date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='Student attendance records';

-- --------------------------------------------------------
-- Table: meal - Student meal records
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `meal` (
    `serial` INT(11) NOT NULL AUTO_INCREMENT,
    `userId` VARCHAR(10) NOT NULL,
    `noOfMeal` INT(11) NOT NULL,
    `date` DATE NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`serial`),
    UNIQUE KEY `userId_date` (`userId`, `date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='Student meal records';

-- --------------------------------------------------------
-- Table: mealrate - Meal rate configuration
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `mealrate` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `rate` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
    `note` VARCHAR(100) NOT NULL,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='Meal rate configuration';

-- --------------------------------------------------------
-- Table: feesinfo - Fee structure information
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `feesinfo` (
    `serial` INT(11) NOT NULL AUTO_INCREMENT,
    `type` VARCHAR(80) NOT NULL,
    `description` VARCHAR(100) DEFAULT NULL,
    `amount` DECIMAL(18,2) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`serial`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='Fee structure information';

-- --------------------------------------------------------
-- Table: cost - Operational costs
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `cost` (
    `serial` INT(11) NOT NULL AUTO_INCREMENT,
    `type` VARCHAR(50) NOT NULL,
    `amount` DECIMAL(18,2) NOT NULL,
    `date` DATE NOT NULL,
    `description` VARCHAR(100) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`serial`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='Operational costs';

-- --------------------------------------------------------
-- Table: notice - Notice board
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `notice` (
    `serial` INT(11) NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(100) NOT NULL,
    `description` VARCHAR(500) NOT NULL,
    `createdDate` DATETIME NOT NULL,
    PRIMARY KEY (`serial`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='Notice board';

-- --------------------------------------------------------
-- Table: deposit - Student deposits
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `deposit` (
    `serial` INT(11) NOT NULL AUTO_INCREMENT,
    `userId` VARCHAR(10) NOT NULL,
    `amount` DECIMAL(18,2) NOT NULL,
    `depositDate` DATE NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`serial`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='Student deposits';

-- --------------------------------------------------------
-- Table: stdpayment - Student payments
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `stdpayment` (
    `serial` INT(11) NOT NULL AUTO_INCREMENT,
    `userId` VARCHAR(10) NOT NULL,
    `paymentBy` VARCHAR(50) NOT NULL,
    `transNo` VARCHAR(50) NOT NULL,
    `amount` DECIMAL(18,2) NOT NULL,
    `transDate` DATE NOT NULL,
    `remark` VARCHAR(50) NOT NULL,
    `isApprove` VARCHAR(3) NOT NULL DEFAULT 'No',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`serial`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='Student payments';

-- --------------------------------------------------------
-- Table: billing - Billing records
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `billing` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `billId` VARCHAR(10) NOT NULL,
    `type` VARCHAR(50) NOT NULL,
    `amount` DECIMAL(18,2) NOT NULL,
    `billTo` VARCHAR(80) NOT NULL,
    `billingDate` DATE NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='Billing records';

-- --------------------------------------------------------
-- Table: auto_id - Auto ID generation
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `auto_id` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `prefix` VARCHAR(10) NOT NULL,
    `number` INT(11) NOT NULL DEFAULT 0,
    `description` VARCHAR(20) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `prefix` (`prefix`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='Auto ID generation';

-- --------------------------------------------------------
-- Table: timeset - Time settings
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `timeset` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `inTime` VARCHAR(15) NOT NULL,
    `outTime` VARCHAR(15) NOT NULL,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='Time settings';

-- ====================================================================
-- INSERT DEFAULT DATA
-- ====================================================================

-- Insert User Groups
INSERT INTO `usergroup` (`id`, `name`, `description`) VALUES
('UG001', 'Admin', 'System Administrator'),
('UG002', 'Supervisor', 'Hostel Supervisor'),
('UG003', 'Employee', 'Staff Employee'),
('UG004', 'Student', 'Student');

-- Insert Admin User (Password: admin123)
INSERT INTO `users` (`userId`, `userGroupId`, `name`, `loginId`, `password`, `verifyCode`, `expireDate`, `isVerifed`) VALUES
('U001', 'UG001', 'System Administrator', 'admin', MD5('admin123'), 'av799', '2030-12-31', 'Y');

-- Insert Auto ID Initial Values
INSERT INTO `auto_id` (`prefix`, `number`, `description`) VALUES
('UG', 4, 'User Group Id'),
('U', 1, 'User Id'),
('EMP', 0, 'Employee Id'),
('BL', 0, 'Block Id'),
('RM', 0, 'Room Number'),
('BIL', 0, 'Billing Id');

-- Insert Default Time Settings
INSERT INTO `timeset` (`inTime`, `outTime`) VALUES
('09:00 AM', '06:00 PM');

-- Insert Default Meal Rate
INSERT INTO `mealrate` (`rate`, `note`) VALUES
(50.00, 'Default meal rate per meal');

-- Insert Default Fee Structure
INSERT INTO `feesinfo` (`type`, `description`, `amount`) VALUES
('Mess Bill', 'Monthly Mess Bill', 3500.00),
('Room Rent', 'Monthly Room Rent', 3000.00),
('Electricity', 'Monthly Electricity Bill', 500.00);

-- ====================================================================
-- SAMPLE DATA FOR TESTING (Optional - Comment out if not needed)
-- ====================================================================

-- Sample Student Account
INSERT INTO `users` (`userId`, `userGroupId`, `name`, `loginId`, `password`, `verifyCode`, `expireDate`, `isVerifed`) VALUES
('S001', 'UG004', 'Sample Student', 'student', MD5('student123'), 'vhms2115', '2030-12-31', 'Y');

-- ====================================================================
-- DATABASE INITIALIZATION COMPLETE
-- ====================================================================
-- Default Admin Login Credentials:
--   Username: admin123@gmail.com
--   Password: admin123
-- ====================================================================