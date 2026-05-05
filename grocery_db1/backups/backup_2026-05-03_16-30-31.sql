-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: grocery_db1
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
-- Table structure for table `discounts`
--

DROP TABLE IF EXISTS `discounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `discounts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) DEFAULT NULL,
  `discount_percent` int(11) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `discounts`
--

LOCK TABLES `discounts` WRITE;
/*!40000 ALTER TABLE `discounts` DISABLE KEYS */;
INSERT INTO `discounts` VALUES (1,6,20,'2026-05-05','2026-06-30'),(2,7,10,'2026-05-03','2026-05-31'),(3,11,50,'2026-05-03','2026-05-13'),(4,13,90,'2026-05-03','2026-05-04');
/*!40000 ALTER TABLE `discounts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `logs`
--

DROP TABLE IF EXISTS `logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `action` text DEFAULT NULL,
  `log_time` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `logs`
--

LOCK TABLES `logs` WRITE;
/*!40000 ALTER TABLE `logs` DISABLE KEYS */;
INSERT INTO `logs` VALUES (1,1,'Added product','2026-05-03 11:01:11'),(2,NULL,'User logged in','2026-05-03 11:47:17'),(3,3,'User logged in','2026-05-03 11:50:24'),(4,3,'Added product: ','2026-05-03 11:50:24'),(5,3,'User logged in','2026-05-03 11:52:48'),(6,3,'User logged in','2026-05-03 11:53:01'),(7,3,'Added product: HP Ryzen 8','2026-05-03 11:55:33'),(8,2,'User logged in','2026-05-03 12:03:23'),(9,2,'Placed an order','2026-05-03 12:03:57'),(10,2,'Placed an order','2026-05-03 12:03:59'),(11,3,'User logged in','2026-05-03 12:06:49'),(12,2,'User logged in','2026-05-03 12:08:07'),(13,3,'User logged in','2026-05-03 12:11:08'),(14,3,'Added product: Royce Cream','2026-05-03 12:16:34'),(15,3,'Created database backup','2026-05-03 12:22:57'),(16,3,'User logged in','2026-05-03 12:41:39'),(17,2,'User logged in','2026-05-03 12:41:51'),(18,5,'User logged in','2026-05-03 12:42:35'),(19,5,'User logged in','2026-05-03 12:45:57'),(20,5,'User logged in','2026-05-03 12:51:13'),(21,5,'User logged in','2026-05-03 12:51:23'),(22,2,'User logged in','2026-05-03 12:55:00'),(23,2,'User logged in','2026-05-03 12:55:11'),(24,4,'User logged in','2026-05-03 12:55:39'),(25,5,'User logged in','2026-05-03 12:57:34'),(26,4,'User logged in','2026-05-03 12:57:50'),(27,2,'User logged in','2026-05-03 13:01:32'),(28,3,'User logged in','2026-05-03 13:24:36'),(29,3,'User logged in','2026-05-03 13:34:37'),(30,3,'Restocked product ID  (Qty: )','2026-05-03 13:34:48'),(31,3,'Restocked product ID: 7 (Qty: 1)','2026-05-03 13:38:07'),(32,2,'User logged in','2026-05-03 13:39:06'),(33,3,'User logged in','2026-05-03 13:39:57'),(34,2,'User logged in','2026-05-03 13:46:03'),(35,3,'User logged in','2026-05-03 13:49:04'),(36,3,'Added product: Pancit Cantoon','2026-05-03 14:04:26'),(37,3,'Added product: Princess Bea ','2026-05-03 14:05:55'),(38,3,'Added product: Hansel','2026-05-03 14:06:14'),(39,2,'User logged in','2026-05-03 14:26:02'),(40,5,'User logged in','2026-05-03 14:26:44'),(41,4,'User logged in','2026-05-03 14:27:27'),(42,3,'User logged in','2026-05-03 14:27:46'),(43,3,'Restocked product ID: 14 (Qty: 2)','2026-05-03 14:28:13');
/*!40000 ALTER TABLE `logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (26,23,14,2,30.00);
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','completed') DEFAULT 'pending',
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,2,50.00,'2026-05-02 15:01:52','completed'),(2,3,60.00,'2026-05-02 15:08:37','completed'),(3,3,1200.00,'2026-05-02 15:56:14','completed'),(4,2,1200.00,'2026-05-02 16:18:44','completed'),(5,2,2420.00,'2026-05-02 16:19:31','completed'),(6,2,10.00,'2026-05-02 16:19:48','completed'),(7,2,1200.00,'2026-05-02 16:21:18','completed'),(8,3,1500.00,'2026-05-02 16:47:04','completed'),(9,5,1500.00,'2026-05-02 17:19:33','completed'),(10,2,1500.00,'2026-05-03 10:41:27','completed'),(11,3,64500.00,'2026-05-03 10:42:38','completed'),(12,3,6000.00,'2026-05-03 10:42:51','completed'),(13,3,1210.00,'2026-05-03 11:02:55','completed'),(14,3,1200.00,'2026-05-03 11:03:02','completed'),(15,3,960.00,'2026-05-03 11:08:53','completed'),(16,3,9.00,'2026-05-03 11:09:26','completed'),(17,5,18.00,'2026-05-03 11:16:49','completed'),(18,3,9.00,'2026-05-03 11:21:00','completed'),(19,2,41551.00,'2026-05-03 12:03:59','completed'),(20,2,1200.00,'2026-05-03 13:24:06','completed'),(21,2,1200.00,'2026-05-03 13:24:12','completed'),(22,2,10.00,'2026-05-03 13:24:18','completed'),(23,2,30.00,'2026-05-03 14:26:29','completed');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (14,'Pancit Cantoon',15.00,100,'product_12_4e90b3e9.webp','','Food'),(15,'Princess Bea ',1200.00,50,'images__1_-removebg-preview.png','','Food'),(16,'Hansel',10.00,100,'rebisco-hansel-plain-round-biscuit.jpg','','Snacks');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `purchases`
--

DROP TABLE IF EXISTS `purchases`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `purchases` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `supplier_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `purchase_date` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchases`
--

LOCK TABLES `purchases` WRITE;
/*!40000 ALTER TABLE `purchases` DISABLE KEYS */;
INSERT INTO `purchases` VALUES (1,1,7,1,'2026-05-03 13:38:07'),(2,1,14,2,'2026-05-03 14:28:13');
/*!40000 ALTER TABLE `purchases` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `returns`
--

DROP TABLE IF EXISTS `returns`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `returns` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `returns`
--

LOCK TABLES `returns` WRITE;
/*!40000 ALTER TABLE `returns` DISABLE KEYS */;
INSERT INTO `returns` VALUES (1,10,'Lain og lami\r\n','approved','2026-05-03 12:06:38'),(2,10,'Lain man','approved','2026-05-03 12:10:57'),(3,19,'lag','approved','2026-05-03 13:39:45');
/*!40000 ALTER TABLE `returns` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `suppliers`
--

DROP TABLE IF EXISTS `suppliers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `suppliers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `contact` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `suppliers`
--

LOCK TABLES `suppliers` WRITE;
/*!40000 ALTER TABLE `suppliers` DISABLE KEYS */;
INSERT INTO `suppliers` VALUES (1,'ABC Supplier','09123456789','Zamboanga City'),(2,'Fresh Goods Co.','09987654321','Davao City'),(3,'Food Supply Inc.','09000000000','Manila');
/*!40000 ALTER TABLE `suppliers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','customer','cashier','supplier') DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (2,'Admin','admin@gmail.com','$2y$10$OggdTDTCDUN0zi9Yptv31ujN1nrgCI8/jc.Ty4q36m6tzJGyX2dtW','customer'),(3,'Admin2','admin1@gmail.com','$2y$10$P/dinimpkMjbqAuo04uMCOuGopZEi07g5anQV95McUdrvQwyIHofC','admin'),(4,'Earl John S. Parami','paramiearljohn@gmail.com','$2y$10$L0EuRm95IlxzwZ270JjnDOQIFz5r49RU2JMI/.bQ8eOHpiCCAlA0K','supplier'),(5,'Royce Candy','cashier@gmail.com','$2y$10$HHHc2CT3/aI/YU4Wfc6ZPO.kPm6OavNlBwpQ9HPo.1mia4dwiH0mO','cashier');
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

-- Dump completed on 2026-05-03 22:30:31
