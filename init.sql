-- MariaDB dump 10.19  Distrib 10.4.28-MariaDB, for osx10.10 (x86_64)
--
-- Host: localhost    Database: bhadamaa
-- ------------------------------------------------------
-- Server version	10.4.28-MariaDB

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
-- Table structure for table `bookings`
--

DROP TABLE IF EXISTS `bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bookings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `item_id` int(11) NOT NULL,
  `buyer_id` int(11) NOT NULL,
  `buyer_phone` varchar(15) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `status` enum('Pending','Approved','Rejected','Returned') DEFAULT 'Pending',
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `item_id` (`item_id`),
  KEY `buyer_id` (`buyer_id`),
  CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE CASCADE,
  CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`buyer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bookings`
--

LOCK TABLES `bookings` WRITE;
/*!40000 ALTER TABLE `bookings` DISABLE KEYS */;
INSERT INTO `bookings` VALUES (5,14,1,NULL,'2026-06-16','2026-06-18',9000.00,'Pending','2026-06-15 00:56:58'),(6,18,6,NULL,'2026-06-16','2026-06-17',500.00,'Rejected','2026-06-15 00:58:37');
/*!40000 ALTER TABLE `bookings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_name` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Electronics'),(2,'Vehicles'),(3,'Furniture'),(4,'Tools'),(5,'Events'),(6,'Sports');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_messages`
--

LOCK TABLES `contact_messages` WRITE;
/*!40000 ALTER TABLE `contact_messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `contact_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `items`
--

DROP TABLE IF EXISTS `items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `seller_id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `price_per_day` decimal(10,2) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `featured` tinyint(1) DEFAULT 0,
  `commission_rate` decimal(5,2) DEFAULT 0.00,
  PRIMARY KEY (`id`),
  KEY `seller_id` (`seller_id`),
  CONSTRAINT `items_ibfk_1` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `items`
--

LOCK TABLES `items` WRITE;
/*!40000 ALTER TABLE `items` DISABLE KEYS */;
INSERT INTO `items` VALUES (8,3,'Canon EOS R50 Camera','Full-frame mirrorless camera with 24.2MP sensor. Includes kit lens (18-45mm), 2 batteries, charger, and camera bag. Perfect for photography and videography projects.','Electronics',1500.00,'Kathmandu','1781482453_Canon_EOS_R50_Camera.jpg','2026-06-15 00:14:14',1,10.00),(9,3,'PlayStation 5 Console','Sony PS5 with DualSense controller and HDMI cable. Includes 2 controllers and 3 games. Fully functional, excellent condition. Available for weekend rentals.','Electronics',1000.00,'Patan Dhoka, Lalitpur','1781482594_PlayStation_5_Console.jpg','2026-06-15 00:16:34',0,0.00),(12,3,'Camping Tent (4-person)','Waterproof 4-person dome tent with rainfly and footprint. Easy setup, lightweight. Ideal for mountain trekking and camping trips in Nepal.','Tools',700.00,'Pokara','1781482872_Campin_tent.jpg','2026-06-15 00:21:12',1,10.00),(13,3,'Portable Bluetooth Speaker','JBL Xtreme 3 waterproof speaker. 15-hour battery life. Great for events, parties, and outdoor activities. Comes with charging cable and carry strap.','Electronics',600.00,'Kathmandu','1781482982_Portable_Bluetooth_Speaker.jpg','2026-06-15 00:23:02',0,0.00),(14,3,'Mahindra Scorpio (Self-Drive)','2020 Mahindra Scorpio SUV for self-drive rental. AC, music system, good condition. Fuel not included. Valid license and deposit required. Ideal for long trips and Terai/hill routes.','Vehicles',4500.00,'Sano Thimi, Bhaktapur','1781483220_Mahindra_Scorpio__Self-Drive_.jpg','2026-06-15 00:27:00',1,10.00),(15,3,'Bosch Cordless Drill Set','Bosch GSB 180-LI 18V cordless drill with 2 batteries, charger, and 32-piece bit set. Perfect for home renovation, furniture assembly, and construction work. Well maintained.','Tools',450.00,'Sano Thimi, Bhaktapur','1781483342_Bosch_Cordless_Drill_Set.jpg','2026-06-15 00:29:02',0,0.00),(16,3,'Yamaha Acoustic Guitar','Yamaha F310 full-size acoustic guitar in excellent condition. Comes with a soft case, extra strings, capo, and pick set. Great for beginners, events, and recording sessions.','Events',300.00,'Satdobato, Lalitpur','1781483499_Yamaha_Acoustic_Guitar.jpeg','2026-06-15 00:31:39',1,10.00),(17,3,'LED Stage Lighting Kit','Full event lighting kit — 4x LED par lights (RGB), 2x moving head spotlights, 1x fog machine, DMX controller, and all stands and cables. Perfect for stage performances, DJ nights, and cultural programs.','Events',2800.00,'Satdobato, Lalitpur','1781483566_LED_Stage_Lighting_Kit.jpg','2026-06-15 00:32:46',0,0.00),(18,3,'Single Bed with Mattress','Solid wood single bed frame with 6-inch foam mattress. Clean and well maintained. Suitable for guest rooms, PG stays, or short-term accommodations. Bed linen not included. Available for monthly rental.','Furniture',500.00,'Satdobato, Lalitpur','1781483661_Single_Bed_with_Mattress.jpg','2026-06-15 00:34:21',1,10.00),(19,3,'Xpulse 200 2V','Fresh Mint Condition bike , can be used for Himalayan Offroad Trail Riding','Vehicles',1000000.00,'Kathmanndu','1781526713_Hero-Xpulse-200-Red.jpg','2026-06-15 12:31:53',1,10.00);
/*!40000 ALTER TABLE `items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reviews` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `booking_id` int(11) DEFAULT NULL,
  `buyer_id` int(11) DEFAULT NULL,
  `item_id` int(11) DEFAULT NULL,
  `rating` int(11) DEFAULT NULL,
  `review` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `booking_id` (`booking_id`),
  CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('buyer','seller','admin') DEFAULT 'buyer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin','admin@bhadamaa.com',NULL,'$2y$10$BCCcWnMg4aNPekOrZ/uJ7.gshyK.O01/ACNuS56jRM0G0tlasHl5y','admin','2026-06-13 19:11:35'),(3,'Rabina','rabina@gmail.com',NULL,'$2y$10$70bphvyg8KonJl/VCS0sXuMKKBLo2u2XFTrZ0RPBSgbGl.Y.OLn6m','seller','2026-06-13 20:09:31'),(4,'Rishan','rishan@gmail.com','9800000000','$2y$10$eb8C7SVmdoKiuEYrmEfYzeOGumQy1mtiA5cYxhjuwx.WvuWrjXTHy','buyer','2026-06-14 06:18:05'),(6,'Aarika Maharjan','aarikamzn@gmail.com','9841445654','$2y$10$BekCCDRmj12sHrIjEM3kMuUTHJv1zyI4sWeKx.wloO1dqO8rIlZlm','buyer','2026-06-14 12:14:57'),(7,'Rakshit','rakshitdahal9@gmail.com','9840884752','$2y$10$a0BUgN5qv8Yy4zFfuTwc5em/58mKyNwwmtBUbxmv4lgtCgtea2E5W','buyer','2026-06-14 12:16:02');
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

-- Dump completed on 2026-06-15 22:46:43
