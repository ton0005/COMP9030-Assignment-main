/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.5.29-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: db    Database: web_dev_db
-- ------------------------------------------------------
-- Server version	8.0.43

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
-- Table structure for table `artists`
--

DROP TABLE IF EXISTS `artists`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `artists` (
  `id` bigint NOT NULL,
  `name` varchar(255) NOT NULL,
  `biography` text,
  `website` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `death_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `artists_ibfk_1` FOREIGN KEY (`id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `artists`
--

/*!40000 ALTER TABLE `artists` DISABLE KEYS */;
INSERT INTO `artists` VALUES (3,'Allira Warragul','Indigenous artist and cultural singer from Tanami, Northern Territory. Works on both traditional songs and visual artwork with related culture. Speaks Yawuru and English. Working to create an online portfolio which shows her musical and artistic identity and connect to other artists and cultural organisations.',NULL,NULL,NULL,'Australia','1997-01-01',NULL,'2025-10-11 13:11:44','2025-10-11 13:11:44'),(4,'Kelly Yunupingu','Indigenous Artist from Nhulunbuy, Northern Territory. Paints on canvas and attends art gatherings and events. Speaks Djambarrpuyngu and English. Passionate about sharing her paintings with many people and uploading her artwork independently.',NULL,NULL,NULL,'Australia','1953-01-01',NULL,'2025-10-11 13:11:44','2025-10-11 13:11:44'),(5,'Bouddi Dazza','Contemporary visual artist and cultural singer from Kununurra, Western Australia. Secondary school student with creative and reflective personality, respectful of cultural traditions. Speaks YolKu Matha and beginner level English.',NULL,NULL,NULL,'Australia','2010-01-01',NULL,'2025-10-11 13:11:44','2025-10-11 13:11:44'),(6,'Hiroshi Akihiko','Photography enthusiast and cultural tourist with strong interest in ancient Aboriginal art. Works in IT with advanced computer skills. On a cultural tour in Australia. Enjoys photography, history documentaries, and hiking.',NULL,NULL,NULL,'Japan','1985-01-01',NULL,'2025-10-11 13:11:44','2025-10-11 13:11:44'),(7,'Robert Edwards','Retired Art Teacher. Travels to indigenous art centres and galleries. Supports Indigenous artists. Bachelor of Education (Visual Arts). Enjoys scrolling Facebook for updates from family and friends and traveling to indigenous art centres and galleries.',NULL,NULL,NULL,'Australia','1953-01-01',NULL,'2025-10-11 13:11:44','2025-10-11 13:11:44');
/*!40000 ALTER TABLE `artists` ENABLE KEYS */;

--
-- Table structure for table `artwork_categories`
--

DROP TABLE IF EXISTS `artwork_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `artwork_categories` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `artwork_id` bigint NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text,
  `parent_id` bigint DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_artwork_name` (`artwork_id`,`name`),
  KEY `fk_ac_parent` (`parent_id`),
  CONSTRAINT `fk_ac_artwork` FOREIGN KEY (`artwork_id`) REFERENCES `artworks` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ac_parent` FOREIGN KEY (`parent_id`) REFERENCES `artwork_categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `artwork_categories`
--

/*!40000 ALTER TABLE `artwork_categories` DISABLE KEYS */;
INSERT INTO `artwork_categories` VALUES (1,1,'Painting','Traditional and contemporary painting artworks',NULL,'2025-10-11 13:12:25','2025-10-11 13:12:25'),(2,1,'Contemporary','Modern artistic interpretations',NULL,'2025-10-11 13:12:25','2025-10-11 13:12:25'),(3,1,'Coastal','Artworks depicting coastal landscapes and ocean themes',NULL,'2025-10-11 13:12:25','2025-10-11 13:12:25'),(4,2,'Cave Art','Ancient rock art and cave paintings preserving cultural narratives',NULL,'2025-10-11 13:12:25','2025-10-11 13:12:25'),(5,2,'Ancient','Historical and archaeological artworks',NULL,'2025-10-11 13:12:25','2025-10-11 13:12:25'),(6,2,'Traditional','Traditional Aboriginal art techniques and styles',NULL,'2025-10-11 13:12:25','2025-10-11 13:12:25'),(7,2,'Historical','Artworks with significant historical and cultural value',NULL,'2025-10-11 13:12:25','2025-10-11 13:12:25'),(8,3,'Mural','Large-scale wall paintings and public art installations',NULL,'2025-10-11 13:12:25','2025-10-11 13:12:25'),(9,3,'Contemporary','Modern artistic interpretations',NULL,'2025-10-11 13:12:25','2025-10-11 13:12:25'),(10,3,'Urban Art','Street art and urban contemporary works',NULL,'2025-10-11 13:12:25','2025-10-11 13:12:25'),(11,3,'Public Art','Artworks created for public spaces and communities',NULL,'2025-10-11 13:12:25','2025-10-11 13:12:25');
/*!40000 ALTER TABLE `artwork_categories` ENABLE KEYS */;

--
-- Table structure for table `artwork_images`
--

DROP TABLE IF EXISTS `artwork_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `artwork_images` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `artwork_id` bigint NOT NULL,
  `url` text NOT NULL,
  `alt_text` text,
  `sort_order` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `artwork_id` (`artwork_id`),
  CONSTRAINT `artwork_images_ibfk_1` FOREIGN KEY (`artwork_id`) REFERENCES `artworks` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `artwork_images`
--

/*!40000 ALTER TABLE `artwork_images` DISABLE KEYS */;
INSERT INTO `artwork_images` VALUES (1,1,'src/cycle3/pages/browse-art-list/img/91108_Main.jpg','Tjukurrpa: Sunset Story',0,'2025-10-11 13:12:19'),(2,2,'src/cycle3/pages/browse-art-list/img/art-sexual-health.jpg','River Country Stories',0,'2025-10-11 13:12:19'),(3,3,'src/cycle3/pages/browse-art-list/img/b_4877.webp','Mimi Spirits on Bark',0,'2025-10-11 13:12:19'),(4,4,'src/cycle3/pages/browse-art-list/img/img.jpg','Constellation Songline',0,'2025-10-11 13:12:19'),(5,5,'src/cycle3/pages/browse-art-list/img/UR_AH35.jpg','Kangaroo Track — Country Markings',0,'2025-10-11 13:12:19'),(6,6,'src/cycle3/pages/browse-art-list/img/Movement_of_the_Red_Kangaroo1_3479af1e-d54a-4d28-8ac3-9c2e384b4bf0_1280x.webp','Water Dreaming',0,'2025-10-11 13:12:19'),(7,7,'src/cycle3/pages/browse-art-list/img/resizedcanvaswomensbusiness.jpg','Bush Medicine',0,'2025-10-11 13:12:19'),(8,8,'src/cycle3/pages/browse-art-list/img/uluru.webp','Corroboree Dance',0,'2025-10-11 13:12:19'),(9,9,'src/cycle3/pages/browse-art-list/img/aboriginal-art-painting-1-scaled.jpg','Saltbush Horizons',0,'2025-10-11 13:12:19'),(10,10,'src/cycle3/pages/browse-art-list/img/AO218.webp','Woven Country',0,'2025-10-11 13:12:19'),(11,11,'src/cycle3/pages/browse-art-list/img/7eb7d17594473654f773ab075d1be158.jpeg','Ochre Landscapes',0,'2025-10-11 13:12:19'),(12,12,'src/cycle3/pages/browse-art-list/img/22941.jpg','Ceremonial Shell Necklace',0,'2025-10-11 13:12:19'),(13,13,'src/cycle3/pages/browse-art-list/img/Aboriginal-Art_The-Sun_Large-1.webp','Fire Ceremony — Night Sky',0,'2025-10-11 13:12:19'),(14,14,'src/cycle3/pages/browse-art-list/img/bs094_tuzzles-aboriginal-art-turtle-floor-puzzle-22-pieces_v1_1.webp','Birdsong Tracks',0,'2025-10-11 13:12:19'),(15,15,'src/cycle3/pages/browse-art-list/img/cw-dreamtime-trutle_1080x.webp','Shell Pathways',0,'2025-10-11 13:12:19');
/*!40000 ALTER TABLE `artwork_images` ENABLE KEYS */;

--
-- Table structure for table `artwork_tags`
--

DROP TABLE IF EXISTS `artwork_tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `artwork_tags` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `artwork_id` bigint NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_artwork_tag` (`artwork_id`,`name`),
  KEY `idx_name` (`name`),
  CONSTRAINT `fk_at_artwork` FOREIGN KEY (`artwork_id`) REFERENCES `artworks` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `artwork_tags`
--

/*!40000 ALTER TABLE `artwork_tags` DISABLE KEYS */;
/*!40000 ALTER TABLE `artwork_tags` ENABLE KEYS */;

--
-- Table structure for table `artworks`
--

DROP TABLE IF EXISTS `artworks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `artworks` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `title` varchar(500) NOT NULL,
  `description` text,
  `type` varchar(100) DEFAULT NULL,
  `artist_id` bigint NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `condition_notes` text,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `location_notes` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_artworks_artist` (`artist_id`),
  CONSTRAINT `fk_artworks_artist` FOREIGN KEY (`artist_id`) REFERENCES `artists` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `artworks`
--

/*!40000 ALTER TABLE `artworks` DISABLE KEYS */;
INSERT INTO `artworks` VALUES (1,'Tjukurrpa: Sunset Story','Dot-painted ochre work inspired by the Tjukurrpa (Dreaming) stories of Country.','Painting',3,'','Good — minor surface wear',-23.69800000,133.88070000,'','2025-10-11 13:12:07','2025-10-11 13:12:07'),(2,'River Country Stories','A narrative painting that traces the life of the river and its people.','Painting',3,'','Excellent',-11.76100000,130.62900000,'','2025-10-11 13:12:07','2025-10-11 13:12:07'),(3,'Mimi Spirits on Bark','Traditional bark painting depicting Mimi spirits and ancestral law.','Painting',3,'','Good',-26.28100000,132.19300000,'','2025-10-11 13:12:07','2025-10-11 13:12:07'),(4,'Constellation Songline','A contemporary interpretation of songlines linking stars, stories and Country.','Painting',3,'','Good',-22.50000000,134.50000000,'','2025-10-11 13:12:07','2025-10-11 13:12:07'),(5,'Kangaroo Track — Country Markings','Ochre and stipple work mapping animal tracks and seasonal movement across Country.','Painting',3,'','Good',NULL,NULL,'','2025-10-11 13:12:07','2025-10-11 13:12:07'),(6,'Water Dreaming','Layered patterns represent water sources and ceremonies connected to waterways.','Painting',3,'','Good',NULL,NULL,'','2025-10-11 13:12:07','2025-10-11 13:12:07'),(7,'Bush Medicine','Mixed-media piece celebrating traditional plant knowledge and healing practices.','Mixed media',3,'','Good',NULL,NULL,'','2025-10-11 13:12:07','2025-10-11 13:12:07'),(8,'Corroboree Dance','Photographic series and painted panels inspired by corroboree movement and ceremony.','Photography',3,'','Good',-12.21530000,136.88970000,'','2025-10-11 13:12:07','2025-10-11 13:12:07'),(9,'Saltbush Horizons','Textured landscape made with natural ochres and layered marks.','Painting',3,'','Good',-34.92850000,138.60070000,'','2025-10-11 13:12:07','2025-10-11 13:12:07'),(10,'Woven Country','Hand-woven fibres and natural dyes preserving traditional weaving techniques.','Textile',3,'','Good',NULL,NULL,'','2025-10-11 13:12:07','2025-10-11 13:12:07'),(11,'Ochre Landscapes','Layered ochre fields and geometric motifs mapping seasonal country.','Painting',3,'','Good',NULL,NULL,'','2025-10-11 13:12:07','2025-10-11 13:12:07'),(12,'Ceremonial Shell Necklace','Handcrafted shell work referencing ceremony and family exchange.','Jewellery',3,'','Excellent',NULL,NULL,'','2025-10-11 13:12:07','2025-10-11 13:12:07'),(13,'Fire Ceremony — Night Sky','Ceremonial panel depicting fire and ancestral presence beneath the night sky.','Painting',3,'','Good',-12.21530000,136.70000000,'','2025-10-11 13:12:07','2025-10-11 13:12:07'),(14,'Birdsong Tracks','Delicate line work and stippling of seasonal movements of birdlife.','Painting',3,'','Good',NULL,NULL,'','2025-10-11 13:12:07','2025-10-11 13:12:07'),(15,'Shell Pathways','Woven panel incorporating shell fragments to map family pathways.','Textile',3,'','Good',-34.00000000,151.00000000,'','2025-10-11 13:12:07','2025-10-11 13:12:07');
/*!40000 ALTER TABLE `artworks` ENABLE KEYS */;

--
-- Table structure for table `collection_items`
--

DROP TABLE IF EXISTS `collection_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `collection_items` (
  `collection_id` bigint NOT NULL,
  `artwork_id` bigint NOT NULL,
  `position` int DEFAULT NULL,
  `added_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`collection_id`,`artwork_id`),
  KEY `artwork_id` (`artwork_id`),
  CONSTRAINT `collection_items_ibfk_1` FOREIGN KEY (`collection_id`) REFERENCES `collections` (`id`) ON DELETE CASCADE,
  CONSTRAINT `collection_items_ibfk_2` FOREIGN KEY (`artwork_id`) REFERENCES `artworks` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `collection_items`
--

/*!40000 ALTER TABLE `collection_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `collection_items` ENABLE KEYS */;

--
-- Table structure for table `collections`
--

DROP TABLE IF EXISTS `collections`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `collections` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `owner_id` bigint NOT NULL,
  `title` varchar(500) NOT NULL,
  `description` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `owner_id` (`owner_id`),
  CONSTRAINT `collections_ibfk_1` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `collections`
--

/*!40000 ALTER TABLE `collections` DISABLE KEYS */;
/*!40000 ALTER TABLE `collections` ENABLE KEYS */;

--
-- Table structure for table `comments`
--

DROP TABLE IF EXISTS `comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `comments` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `artwork_id` bigint NOT NULL,
  `user_id` bigint NOT NULL,
  `body` text NOT NULL,
  `rating` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `artwork_id` (`artwork_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`artwork_id`) REFERENCES `artworks` (`id`) ON DELETE CASCADE,
  CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `comments_chk_1` CHECK ((`rating` between 1 and 5))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `comments`
--

/*!40000 ALTER TABLE `comments` DISABLE KEYS */;
/*!40000 ALTER TABLE `comments` ENABLE KEYS */;

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `contact_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(80) NOT NULL,
  `email` varchar(191) NOT NULL,
  `subject` varchar(120) NOT NULL,
  `message` text NOT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `handled` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_contact_created` (`created_at`),
  KEY `idx_contact_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_messages`
--

/*!40000 ALTER TABLE `contact_messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `contact_messages` ENABLE KEYS */;

--
-- Table structure for table `likes`
--

DROP TABLE IF EXISTS `likes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `likes` (
  `user_id` bigint NOT NULL,
  `artwork_id` bigint NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`,`artwork_id`),
  KEY `artwork_id` (`artwork_id`),
  CONSTRAINT `likes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `likes_ibfk_2` FOREIGN KEY (`artwork_id`) REFERENCES `artworks` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `likes`
--

/*!40000 ALTER TABLE `likes` DISABLE KEYS */;
/*!40000 ALTER TABLE `likes` ENABLE KEYS */;

--
-- Table structure for table `submissions`
--

DROP TABLE IF EXISTS `submissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `submissions` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `artwork_id` bigint NOT NULL,
  `submission_status` enum('Submitted','Draft') DEFAULT 'Submitted',
  `approval_status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `date_submitted` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_submissions_artwork` (`artwork_id`),
  CONSTRAINT `fk_submissions_artwork` FOREIGN KEY (`artwork_id`) REFERENCES `artworks` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `submissions`
--

/*!40000 ALTER TABLE `submissions` DISABLE KEYS */;
INSERT INTO `submissions` VALUES (1,1,'Submitted','Pending','2025-10-08 14:00:00'),(2,2,'Submitted','Approved','2025-10-01 09:30:00'),(3,3,'Draft','Pending','2025-10-05 11:15:00'),(4,4,'Submitted','Rejected','2025-10-04 11:15:00');
/*!40000 ALTER TABLE `submissions` ENABLE KEYS */;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `password_hash` text NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `address` text,
  `bio` text,
  `avatar_url` text,
  `is_admin` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin@flinders.edu.au','08fa299aecc0c034e037033e3b0bbfaef26b78c742f16cf88ac3194502d6c394','Admin User','0112345678','123 Admin St, Adelaide, SA','Administrator',NULL,1,'2025-10-11 13:11:34','2025-10-11 13:11:34'),(2,'user1@flinders.edu.au','08fa299aecc0c034e037033e3b0bbfaef26b78c742f16cf88ac3194502d6c394','John Harry','0212345678','456 User Rd, Adelaide, SA','IT Manager. Ensures smooth platform operation and security.',NULL,1,'2025-10-11 13:11:34','2025-10-11 13:11:34'),(3,'artist1@flinders.edu.au','08fa299aecc0c034e037033e3b0bbfaef26b78c742f16cf88ac3194502d6c394','Allira Warragul','0312345678','789 Artist Ln, Adelaide, SA','Indigenous artist and cultural singer from Tanami, Northern Territory. Works on traditional songs and visual artwork.',NULL,0,'2025-10-11 13:11:34','2025-10-11 13:11:34'),(4,'artist2@flinders.edu.au','08fa299aecc0c034e037033e3b0bbfaef26b78c742f16cf88ac3194502d6c394','Kelly Yunupingu','0412345678','456 Artist Rd, Adelaide, SA','Indigenous Artist from Nhulunbuy, Northern Territory. Paints on canvas and attends art gatherings.',NULL,0,'2025-10-11 13:11:34','2025-10-11 13:11:34'),(5,'artist3@flinders.edu.au','08fa299aecc0c034e037033e3b0bbfaef26b78c742f16cf88ac3194502d6c394','Bouddi Dazza','0512345678','759 Artist Ln, Adelaide, SA','Contemporary visual artist and cultural singer from Kununurra, Western Australia.',NULL,0,'2025-10-11 13:11:34','2025-10-11 13:11:34'),(6,'artist4@flinders.edu.au','08fa299aecc0c034e037033e3b0bbfaef26b78c742f16cf88ac3194502d6c394','Hiroshi Akihiko','0612345678','123 Artist St, Adelaide, SA','Photography enthusiast and cultural tourist with strong interest in ancient Aboriginal art.',NULL,0,'2025-10-11 13:11:34','2025-10-11 13:11:34'),(7,'artist7@flinders.edu.au','08fa299aecc0c034e037033e3b0bbfaef26b78c742f16cf88ac3194502d6c394','Robert Edwards','0712345678','123 Artist St, Adelaide, SA','Retired Art Teacher. Travels to indigenous art centres and galleries. Supports Indigenous artists.',NULL,0,'2025-10-11 13:11:34','2025-10-11 13:11:34');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;

--
-- Dumping routines for database 'web_dev_db'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-10-11 13:14:43
