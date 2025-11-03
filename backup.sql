-- MySQL dump 10.13  Distrib 8.0.30, for Win64 (x86_64)
--
-- Host: localhost    Database: compro_ubed
-- ------------------------------------------------------
-- Server version	8.0.30

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `faq`
--

DROP TABLE IF EXISTS `faq`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `faq` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tanya` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `jawab` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `faq`
--

LOCK TABLES `faq` WRITE;
/*!40000 ALTER TABLE `faq` DISABLE KEYS */;
INSERT INTO `faq` VALUES (1,'Do you offer WiFi for customers?','Yes! We provide free high-speed WiFi for all our customers. Perfect for working, studying, or just browsing while enjoying your coffee.','2025-09-03 20:25:24','2025-09-08 17:43:29'),(2,'Do you have vegan and dairy-free options?','Absolutely! We offer various plant-based milk alternatives including oat milk, almond milk, and soy milk. We also have vegan pastries and snacks available.','2025-09-03 20:25:24','2025-09-03 20:25:24'),(3,'Can I book the space for private events?','Yes, we offer private event bookings for corporate meetings, birthday parties, and other special occasions. Please contact us at least 2 weeks in advance to discuss availability and arrangements.','2025-09-03 20:25:24','2025-09-03 20:25:24'),(4,'Do you sell coffee beans for home brewing?','Yes! We sell our premium coffee beans in various sizes. You can purchase them in-store or order online for delivery. We also offer grinding services if you don\'t have a grinder at home.','2025-09-03 20:25:24','2025-09-03 21:42:58'),(5,'Do you offer coffee workshops for beginners?','Yes, we regularly host coffee workshops for all skill levels! Our workshops cover brewing techniques, latte art, and coffee cupping. Check our social media or contact us for upcoming workshop schedules.','2025-09-03 20:25:24','2025-09-03 20:25:24');
/*!40000 ALTER TABLE `faq` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2025_09_03_101037_create_faq_table',1),(2,'2025_09_03_101214_create_services_table',1),(3,'2025_09_04_024906_create_profile_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `profile`
--

DROP TABLE IF EXISTS `profile`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `profile` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `favicon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `about` text COLLATE utf8mb4_unicode_ci,
  `contact` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `profile`
--

LOCK TABLES `profile` WRITE;
/*!40000 ALTER TABLE `profile` DISABLE KEYS */;
INSERT INTO `profile` VALUES (1,'https://cdn-icons-png.flaticon.com/256/4682/4682478.png','Founded in 2022, Senja Coffee began as a passion project to showcase the incredible diversity and quality of Indonesian coffee beans. Like a forest that grows strong and tall, we aspire to create a thriving community around exceptional coffee.\r\n\r\nOur name \"Senja\" means \"twilight\" in Indonesian, reflecting those perfect moments when day meets night - just like how our coffee brings people together in perfect harmony.\r\n\r\nWe work directly with local farmers across Indonesia\'s coffee-growing regions, ensuring fair trade practices and sustainable farming methods that benefit both our partners and the environment.\r\n\r\nOur Mission: To elevate the coffee experience by delivering exceptional quality, fostering sustainable practices, and building meaningful connections within our community. We strive to make every cup a moment of joy and discovery.\r\n\r\nOur Vision: To become the leading specialty coffee brand that celebrates Indonesian coffee heritage while setting new standards for quality, sustainability, and community impact in the global coffee industry.','Visit Our Store:\r\nJl. Buah Batu No.159, Kota Bandung, Jawa Barat, Indonesia 40264\r\n\r\nCall Us:\r\nPhone: +62 895 1965 8853\r\nWhatsApp: +62 812 8786 7137\r\nAvailable: 7 AM - 10 PM\r\n\r\nEmail Us:\r\ninfo@senjacoffe.com\r\norders@senjacoffe.com\r\nWe reply within 24 hours\r\n\r\nOpening Hours:\r\nMonday - Friday: 7:00 AM - 10:00 PM\r\nSaturday - Sunday: 8:00 AM - 11:00 PM\r\n\r\nSocial Media:\r\nInstagram: @kaiskuukzky\r\nTwitter: @chillwhithkaii\r\nLinkedIn: Arief Akbar','2025-09-03 20:16:43','2025-09-04 01:53:35');
/*!40000 ALTER TABLE `profile` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `services` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `services`
--

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
INSERT INTO `services` VALUES (1,'Korean Iced Americano','The coffee shots of espresso served over ice, topped up with water has become the country\'s South unofficial national drink','https://brewthatcoffee.com/wp-content/uploads/2021/12/iced-Americano-1-720x720.png',25000.00,'2025-09-03 20:06:57','2025-09-03 20:42:42'),(2,'Matcha Iced Latte','Matcha Iced Latte is a refreshing and unique coffee drink that combines the rich flavor of matcha with the smooth texture of iced latte','https://mocktail.net/wp-content/uploads/2021/05/Matcha-Iced-Latte_ig.jpg',40000.00,'2025-09-03 20:06:57','2025-09-03 20:06:57'),(3,'Creamy Latte','Few drinks offer the comforting and luxurious experience that a creamy latte does in the world of coffee','https://static.vecteezy.com/system/resources/previews/054/505/700/non_2x/creamy-latte-with-intricate-art-paired-with-chocolate-chip-cookies-on-wooden-tray-perfect-for-cafes-food-blogs-snack-menus-cozy-atmospheres-and-coffee-enthusiasts-photo.jpg',38000.00,'2025-09-03 20:06:57','2025-09-03 20:06:57'),(4,'Nitro Cold Brew','We\'re infusing it with nitrogen to create a sweet flavor without sugar and cascading, velvety crema. Perfection is served.','https://i0.wp.com/melscoffeetravels.com/wp-content/uploads/2023/10/IMG_1565-scaled.jpg?fit=2560%2C1706&ssl=1',32000.00,'2025-09-03 20:06:57','2025-09-03 20:06:57'),(5,'Caramel Macchiato','Freshly steamed milk with vanilla-flavored syrup marked with espresso and topped with a caramel drizzle for an oh-so-sweet finish.','https://www.thespruceeats.com/thmb/863O-HoGf6j9MzXWU5ql7sJ0Vac=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/caramelmacchiato-2-f5d9acb8178c4136a43202100d8e61d7.jpg',42000.00,'2025-09-03 20:06:57','2025-09-03 20:06:57'),(6,'Spanish Latte','A Spanish latte is an espresso-based drink made with espresso, steamed milk, and sweetened condensed milk','https://api.omela.com/storage/1245/conversions/7cd2c93531b30d5d724f623ea1511127-large.png',45000.00,'2025-09-03 20:06:57','2025-09-03 20:06:57'),(7,'Oreo Milkshake','Creamy vanilla milkshake blended with crushed Oreo cookies, topped with whipped cream and more cookie crumbles for the ultimate treat.','https://jakartapowdersupply.com/wp-content/uploads/2025/06/Oreo-Milkshake-Premium-2-1200x600.jpg',35000.00,'2025-09-03 20:06:57','2025-09-03 20:06:57'),(8,'Fresh Lemonade','Perfectly balanced sweet and tangy lemonade made with freshly squeezed lemons and a hint of mint for a refreshing summer drink.','https://myincrediblerecipes.com/wp-content/uploads/2023/02/set-2-Lemonade-15-scaled.jpg',28000.00,'2025-09-03 20:06:57','2025-09-03 20:06:57'),(9,'Hazelnut Choco Milk Tea','Rich chocolate milk tea infused with the nutty flavor of hazelnut, served with chewy tapioca pearls for a delightful texture.','https://media.istockphoto.com/id/1089719670/photo/cocoa-with-cream-cinnamon-chocolate-pieces-and-various-spices.jpg?s=612x612&w=0&k=20&c=-jQy0AmVJiqtv29tyiZOsbEB5dFZPutIo7Y5sxi79z0=',38000.00,'2025-09-03 20:06:57','2025-09-03 20:06:57'),(11,'Kuch Nafari','Todak Langgar','https://pbs.twimg.com/media/GzCsq36WQAIOB1g?format=jpg&name=large',50000.00,'2025-09-04 02:05:37','2025-09-08 00:58:34'),(12,'Golf','Sahroni dan Mas Agus','https://media.suara.com/pictures/653x366/2025/09/01/56140-ahmad-sahroni.webp',40000.00,'2025-09-04 02:07:15','2025-09-08 17:42:27'),(13,'Silver Surfer','In another version','https://pbs.twimg.com/media/GzrbvuWbEAAoznZ?format=jpg&name=medium',30000.00,'2025-09-08 01:00:27','2025-09-08 17:42:11');
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-09-19 14:32:16
