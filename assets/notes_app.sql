/*
SQLyog Community v13.2.1 (64 bit)
MySQL - 10.4.32-MariaDB : Database - notesapp
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`notesapp` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `notesapp`;

/*Table structure for table `notes` */

DROP TABLE IF EXISTS `notes`;

CREATE TABLE `notes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `notes` */

insert  into `notes`(`id`,`title`,`content`,`created_at`) values 
(12,'Learn PHP Basics','Start with variables, loops, and functions before moving to OOP.','2025-10-01 09:15:00'),
(13,'MVC Pattern','Model-View-Controller separates business logic, presentation, and routing.','2025-10-01 10:30:00'),
(14,'Git & GitHub','Version control is essential. Learn branching, merging, and pull requests.','2025-10-01 11:45:00'),
(15,'SQL Joins','INNER JOIN combines rows with matching values, LEFT JOIN keeps unmatched rows too.','2025-10-01 13:00:00'),
(16,'REST API Basics','APIs use HTTP methods like GET, POST, PUT, DELETE to interact with resources.','2025-10-01 14:20:00'),
(17,'ultralearning','Ultralearning is a strategy for acquiring skills and knowledge in a self-directed and intense manner','2025-10-01 10:25:43');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
