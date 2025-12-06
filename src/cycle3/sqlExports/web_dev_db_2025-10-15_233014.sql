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
-- Table structure for table `admin_alert_prefs`
--

DROP TABLE IF EXISTS `admin_alert_prefs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `admin_alert_prefs` (
  `admin_id` bigint NOT NULL,
  `event_type` varchar(80) NOT NULL,
  `notify_email` tinyint(1) NOT NULL DEFAULT '0',
  `notify_in_app` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`admin_id`,`event_type`),
  CONSTRAINT `fk_admin_alert_prefs_admin` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin_alert_prefs`
--

/*!40000 ALTER TABLE `admin_alert_prefs` DISABLE KEYS */;
INSERT INTO `admin_alert_prefs` VALUES (1,'artwork.reported',1,1),(1,'submission.created',0,1),(1,'submission.submitted',1,1),(1,'user.role_changed',0,1),(2,'artwork.reported',1,1),(2,'submission.created',0,1),(2,'submission.submitted',1,1),(2,'user.role_changed',0,1);
/*!40000 ALTER TABLE `admin_alert_prefs` ENABLE KEYS */;

--
-- Table structure for table `admin_audit_log`
--

DROP TABLE IF EXISTS `admin_audit_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `admin_audit_log` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `actor_id` bigint unsigned NOT NULL,
  `actor_name` varchar(120) NOT NULL,
  `action` varchar(60) NOT NULL,
  `entity_type` varchar(30) NOT NULL,
  `entity_id` bigint unsigned NOT NULL,
  `meta_json` json DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_entity` (`entity_type`,`entity_id`,`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin_audit_log`
--

/*!40000 ALTER TABLE `admin_audit_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `admin_audit_log` ENABLE KEYS */;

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
  `request_status` enum('pending','approved','rejected') DEFAULT 'pending',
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
INSERT INTO `artists` VALUES (3,'Allira Warragul','Indigenous artist and cultural singer from Tanami, Northern Territory. Works on both traditional songs and visual artwork with related culture. Speaks Yawuru and English. Working to create an online portfolio which shows her musical and artistic identity and connect to other artists and cultural organisations.',NULL,NULL,NULL,'Australia','1997-01-01',NULL,'approved','2025-10-12 23:02:46','2025-10-12 23:02:46'),(4,'Kelly Yunupingu','Indigenous Artist from Nhulunbuy, Northern Territory. Paints on canvas and attends art gatherings and events. Speaks Djambarrpuyngu and English. Passionate about sharing her paintings with many people and uploading her artwork independently.',NULL,NULL,NULL,'Australia','1953-01-01',NULL,'approved','2025-10-12 23:02:46','2025-10-12 23:02:46'),(5,'Bouddi Dazza','Contemporary visual artist and cultural singer from Kununurra, Western Australia. Secondary school student with creative and reflective personality, respectful of cultural traditions. Speaks YolKu Matha and beginner level English.',NULL,NULL,NULL,'Australia','2010-01-01',NULL,'approved','2025-10-12 23:02:46','2025-10-12 23:02:46'),(6,'Hiroshi Akihiko','Photography enthusiast and cultural tourist with strong interest in ancient Aboriginal art. Works in IT with advanced computer skills. On a cultural tour in Australia. Enjoys photography, history documentaries, and hiking.',NULL,NULL,NULL,'Japan','1985-01-01',NULL,'pending','2025-10-12 23:02:46','2025-10-12 23:02:46'),(7,'Robert Edwards','Retired Art Teacher. Travels to indigenous art centres and galleries. Supports Indigenous artists. Bachelor of Education (Visual Arts). Enjoys scrolling Facebook for updates from family and friends and traveling to indigenous art centres and galleries.',NULL,NULL,NULL,'Australia','1953-01-01',NULL,'pending','2025-10-12 23:02:46','2025-10-12 23:02:46'),(8,'Michael Jordan','American businessman, former professional basketball and baseball player, who is a minority owner of the Charlotte Hornets of the National Basketball Association (NBA).',NULL,NULL,NULL,'Australia','1963-02-17',NULL,'approved','2025-10-12 23:02:46','2025-10-12 23:02:46');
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
INSERT INTO `artwork_categories` VALUES (1,1,'Painting','Traditional and contemporary painting artworks',NULL,'2025-10-12 23:03:08','2025-10-12 23:03:08'),(2,1,'Contemporary','Modern artistic interpretations',NULL,'2025-10-12 23:03:08','2025-10-12 23:03:08'),(3,1,'Coastal','Artworks depicting coastal landscapes and ocean themes',NULL,'2025-10-12 23:03:08','2025-10-12 23:03:08'),(4,2,'Cave Art','Ancient rock art and cave paintings preserving cultural narratives',NULL,'2025-10-12 23:03:08','2025-10-12 23:03:08'),(5,2,'Ancient','Historical and archaeological artworks',NULL,'2025-10-12 23:03:08','2025-10-12 23:03:08'),(6,2,'Traditional','Traditional Aboriginal art techniques and styles',NULL,'2025-10-12 23:03:08','2025-10-12 23:03:08'),(7,2,'Historical','Artworks with significant historical and cultural value',NULL,'2025-10-12 23:03:08','2025-10-12 23:03:08'),(8,3,'Mural','Large-scale wall paintings and public art installations',NULL,'2025-10-12 23:03:08','2025-10-12 23:03:08'),(9,3,'Contemporary','Modern artistic interpretations',NULL,'2025-10-12 23:03:08','2025-10-12 23:03:08'),(10,3,'Urban Art','Street art and urban contemporary works',NULL,'2025-10-12 23:03:08','2025-10-12 23:03:08'),(11,3,'Public Art','Artworks created for public spaces and communities',NULL,'2025-10-12 23:03:08','2025-10-12 23:03:08');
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
INSERT INTO `artwork_images` VALUES (1,1,'src/cycle3/pages/browse-art-list/img/91108_Main.jpg','Tjukurrpa: Sunset Story',0,'2025-10-12 23:03:03'),(2,2,'src/cycle3/pages/browse-art-list/img/art-sexual-health.jpg','River Country Stories',0,'2025-10-12 23:03:03'),(3,3,'src/cycle3/pages/browse-art-list/img/b_4877.webp','Mimi Spirits on Bark',0,'2025-10-12 23:03:03'),(4,4,'src/cycle3/pages/browse-art-list/img/img.jpg','Constellation Songline',0,'2025-10-12 23:03:03'),(5,5,'src/cycle3/pages/browse-art-list/img/UR_AH35.jpg','Kangaroo Track — Country Markings',0,'2025-10-12 23:03:03'),(6,6,'src/cycle3/pages/browse-art-list/img/Movement_of_the_Red_Kangaroo1_3479af1e-d54a-4d28-8ac3-9c2e384b4bf0_1280x.webp','Water Dreaming',0,'2025-10-12 23:03:03'),(7,7,'src/cycle3/pages/browse-art-list/img/resizedcanvaswomensbusiness.jpg','Bush Medicine',0,'2025-10-12 23:03:03'),(8,8,'src/cycle3/pages/browse-art-list/img/uluru.webp','Corroboree Dance',0,'2025-10-12 23:03:03'),(9,9,'src/cycle3/pages/browse-art-list/img/aboriginal-art-painting-1-scaled.jpg','Saltbush Horizons',0,'2025-10-12 23:03:03'),(10,10,'src/cycle3/pages/browse-art-list/img/AO218.webp','Woven Country',0,'2025-10-12 23:03:03'),(11,11,'src/cycle3/pages/browse-art-list/img/7eb7d17594473654f773ab075d1be158.jpeg','Ochre Landscapes',0,'2025-10-12 23:03:03'),(12,12,'src/cycle3/pages/browse-art-list/img/22941.jpg','Ceremonial Shell Necklace',0,'2025-10-12 23:03:03'),(13,13,'src/cycle3/pages/browse-art-list/img/Aboriginal-Art_The-Sun_Large-1.webp','Fire Ceremony — Night Sky',0,'2025-10-12 23:03:03'),(14,14,'src/cycle3/pages/browse-art-list/img/bs094_tuzzles-aboriginal-art-turtle-floor-puzzle-22-pieces_v1_1.webp','Birdsong Tracks',0,'2025-10-12 23:03:03'),(15,15,'src/cycle3/pages/browse-art-list/img/cw-dreamtime-trutle_1080x.webp','Shell Pathways',0,'2025-10-12 23:03:03');
/*!40000 ALTER TABLE `artwork_images` ENABLE KEYS */;

--
-- Table structure for table `artwork_reports`
--

DROP TABLE IF EXISTS `artwork_reports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `artwork_reports` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `artwork_id` bigint NOT NULL,
  `reporter_id` bigint NOT NULL,
  `reason` enum('inappropriate','copyright_violation','spam','other') NOT NULL,
  `description` text,
  `status` enum('pending','under_review','resolved','dismissed') NOT NULL DEFAULT 'pending',
  `admin_notes` text,
  `reviewed_by` bigint DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_artwork_reports_unique_reporter` (`artwork_id`,`reporter_id`),
  KEY `idx_artwork_reports_status` (`status`),
  KEY `idx_artwork_reports_created` (`created_at`),
  KEY `fk_ar_reporter` (`reporter_id`),
  KEY `fk_ar_reviewed_by` (`reviewed_by`),
  CONSTRAINT `fk_ar_artwork` FOREIGN KEY (`artwork_id`) REFERENCES `artworks` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ar_reporter` FOREIGN KEY (`reporter_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ar_reviewed_by` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `artwork_reports_chk_1` CHECK (((`reason` <> _utf8mb4'other') or ((`description` is not null) and (`description` <> _utf8mb4''))))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `artwork_reports`
--

/*!40000 ALTER TABLE `artwork_reports` DISABLE KEYS */;
/*!40000 ALTER TABLE `artwork_reports` ENABLE KEYS */;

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
-- Table structure for table `artwork_versions`
--

DROP TABLE IF EXISTS `artwork_versions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `artwork_versions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `artwork_id` bigint unsigned NOT NULL,
  `version_no` int unsigned NOT NULL,
  `source` enum('create','edit','rollback') NOT NULL DEFAULT 'edit',
  `title` varchar(500) NOT NULL,
  `description` text NOT NULL,
  `details` text NOT NULL,
  `edited_by` bigint unsigned NOT NULL,
  `edited_name` varchar(120) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_art_ver` (`artwork_id`,`version_no`),
  KEY `idx_art_created` (`artwork_id`,`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `artwork_versions`
--

/*!40000 ALTER TABLE `artwork_versions` DISABLE KEYS */;
INSERT INTO `artwork_versions` VALUES (1,42,1,'create','Tjukurrpa: Sunset Story','Approved baseline text for the artwork.','Medium: Painting; Location: Central Desert.',1,'Admin User','2025-10-13 00:54:05'),(2,43,1,'create','River Country Stories','Initial approved copy.','Medium: Painting; Location: Arnhem Land.',2,'Curator Jane','2025-10-13 00:54:05'),(3,44,1,'create','Mimi Spirits on Bark','First approved version.','Medium: Bark Painting; Location: Kakadu.',1,'Admin User','2025-10-13 00:54:05');
/*!40000 ALTER TABLE `artwork_versions` ENABLE KEYS */;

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
  `sensitivity_level` enum('level-1','level-2','level-3','level-4') NOT NULL DEFAULT 'level-2',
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
INSERT INTO `artworks` VALUES (1,'Tjukurrpa: Sunset Story','Dot-painted ochre work inspired by the Tjukurrpa (Dreaming) stories of Country.','Painting',8,'','Good — minor surface wear',-23.69800000,133.88070000,'','level-2','2025-10-12 23:02:55','2025-10-12 23:02:55'),(2,'River Country Stories','A narrative painting that traces the life of the river and its people.','Painting',8,'','Excellent',-11.76100000,130.62900000,'','level-2','2025-10-12 23:02:55','2025-10-12 23:02:55'),(3,'Mimi Spirits on Bark','Traditional bark painting depicting Mimi spirits and ancestral law.','Painting',8,'','Good',-26.28100000,132.19300000,'','level-3','2025-10-12 23:02:55','2025-10-12 23:02:55'),(4,'Constellation Songline','A contemporary interpretation of songlines linking stars, stories and Country.','Painting',8,'','Good',-22.50000000,134.50000000,'','level-3','2025-10-12 23:02:55','2025-10-12 23:02:55'),(5,'Kangaroo Track — Country Markings','Ochre and stipple work mapping animal tracks and seasonal movement across Country.','Painting',8,'','Good',-25.00000000,133.00000000,'','level-4','2025-10-12 23:02:55','2025-10-13 01:27:41'),(6,'Water Dreaming','Layered patterns represent water sources and ceremonies connected to waterways.','Painting',8,'','Good',-20.00000000,135.00000000,'','level-4','2025-10-12 23:02:55','2025-10-13 01:27:41'),(7,'Bush Medicine','Mixed-media piece celebrating traditional plant knowledge and healing practices.','Mixed media',8,'','Good',-30.00000000,138.00000000,'','level-4','2025-10-12 23:02:55','2025-10-13 01:27:41'),(8,'Corroboree Dance','Photographic series and painted panels inspired by corroboree movement and ceremony.','Photography',8,'','Good',-12.21530000,136.88970000,'','level-2','2025-10-12 23:02:55','2025-10-12 23:02:55'),(9,'Saltbush Horizons','Textured landscape made with natural ochres and layered marks.','Painting',8,'','Good',-34.92850000,138.60070000,'','level-1','2025-10-12 23:02:55','2025-10-12 23:02:55'),(10,'Woven Country','Hand-woven fibres and natural dyes preserving traditional weaving techniques.','Textile',8,'','Good',-27.00000000,152.00000000,'','level-4','2025-10-12 23:02:55','2025-10-13 01:27:41'),(11,'Ochre Landscapes','Layered ochre fields and geometric motifs mapping seasonal country.','Painting',8,'','Good',-31.00000000,136.00000000,'','level-4','2025-10-12 23:02:55','2025-10-13 01:27:41'),(12,'Ceremonial Shell Necklace','Handcrafted shell work referencing ceremony and family exchange.','Jewellery',8,'','Excellent',-33.00000000,151.00000000,'','level-4','2025-10-12 23:02:55','2025-10-13 01:27:41'),(13,'Fire Ceremony — Night Sky','Ceremonial panel depicting fire and ancestral presence beneath the night sky.','Painting',8,'','Good',-12.21530000,136.70000000,'','level-3','2025-10-12 23:02:55','2025-10-12 23:02:55'),(14,'Birdsong Tracks','Delicate line work and stippling of seasonal movements of birdlife.','Painting',8,'','Good',-29.00000000,145.00000000,'','level-4','2025-10-12 23:02:55','2025-10-13 01:27:41'),(15,'Shell Pathways','Woven panel incorporating shell fragments to map family pathways.','Textile',8,'','Good',-34.00000000,151.00000000,'','level-1','2025-10-12 23:02:55','2025-10-12 23:02:55');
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
-- Table structure for table `events`
--

DROP TABLE IF EXISTS `events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `events` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(80) NOT NULL,
  `actor_id` bigint unsigned DEFAULT NULL,
  `entity_type` varchar(40) NOT NULL,
  `entity_id` bigint unsigned NOT NULL,
  `payload_json` json DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_events_type_created` (`type`,`created_at`),
  KEY `idx_events_entity` (`entity_type`,`entity_id`,`created_at`),
  KEY `idx_events_actor` (`actor_id`,`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `events`
--

/*!40000 ALTER TABLE `events` DISABLE KEYS */;
INSERT INTO `events` VALUES (1,'artwork.reported',3,'artwork',1,'{\"reason\": \"spam\", \"artwork_id\": 1, \"description\": \"Seeded test report\", \"reporter_id\": 3}','2025-10-15 23:28:48'),(2,'submission.created',3,'submission',1,'{\"submitter_id\": 3, \"submission_id\": 1, \"approval_status\": \"Pending\", \"submission_status\": \"Draft\"}','2025-10-15 23:28:48'),(3,'submission.submitted',3,'submission',1,'{\"submitter_id\": 3, \"submission_id\": 1, \"approval_status\": \"Pending\", \"submission_status\": \"Submitted\"}','2025-10-15 23:28:48'),(4,'user.role_changed',1,'user',3,'{\"to_role\": \"artist\", \"user_id\": 3, \"from_role\": \"user\"}','2025-10-15 23:28:48');
/*!40000 ALTER TABLE `events` ENABLE KEYS */;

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
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `admin_id` bigint NOT NULL,
  `event_id` bigint unsigned NOT NULL,
  `channel` enum('in_app','email') NOT NULL,
  `status` enum('pending','sent','read','failed') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `read_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_notifications_event` (`event_id`),
  KEY `idx_notifications_admin_status` (`admin_id`,`status`,`created_at`),
  CONSTRAINT `fk_notifications_admin` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_notifications_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES (1,1,1,'in_app','pending','2025-10-15 23:28:48',NULL),(2,1,2,'in_app','pending','2025-10-15 23:28:48',NULL),(3,1,3,'in_app','pending','2025-10-15 23:28:48',NULL),(4,1,4,'in_app','pending','2025-10-15 23:28:48',NULL),(5,2,1,'in_app','pending','2025-10-15 23:28:48',NULL),(6,2,2,'in_app','pending','2025-10-15 23:28:48',NULL),(7,2,3,'in_app','pending','2025-10-15 23:28:48',NULL),(8,2,4,'in_app','pending','2025-10-15 23:28:48',NULL),(16,1,1,'email','pending','2025-10-15 23:28:48',NULL),(17,1,3,'email','pending','2025-10-15 23:28:48',NULL),(18,2,1,'email','pending','2025-10-15 23:28:48',NULL),(19,2,3,'email','pending','2025-10-15 23:28:48',NULL);
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;

--
-- Table structure for table `sensitive_regions`
--

DROP TABLE IF EXISTS `sensitive_regions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sensitive_regions` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `type` enum('sacred-site','cultural-boundary','restricted-area','indigenous-land','ceremonial-ground','other') NOT NULL DEFAULT 'other',
  `description` text,
  `geometry_type` enum('point','circle','polygon') NOT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `radius_km` decimal(8,2) DEFAULT NULL,
  `polygon_geojson` json DEFAULT NULL,
  `sensitivity` enum('level-1','level-2','level-3','level-4') NOT NULL DEFAULT 'level-2',
  `auto_apply` tinyint(1) NOT NULL DEFAULT '0',
  `override_allowed` tinyint(1) NOT NULL DEFAULT '0',
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `affected_artworks` int unsigned NOT NULL DEFAULT '0',
  `added_date` date NOT NULL DEFAULT (curdate()),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sensitive_regions`
--

/*!40000 ALTER TABLE `sensitive_regions` DISABLE KEYS */;
INSERT INTO `sensitive_regions` VALUES (1,'Uluru Sacred Site','sacred-site','Uluru, or Ayers Rock. Significant sacred site in Central Australia.','circle',-25.3444000,131.0369000,40.00,NULL,'level-4',1,0,1,0,'2025-09-30'),(2,'Arnhem Land Cultural Region','indigenous-land','Traditional lands of the Yolngu people in Northern Territory.','circle',-12.2153000,136.8897000,100.00,NULL,'level-3',1,0,1,0,'2025-09-30'),(3,'Central Desert Aboriginal Lands','indigenous-land','Extensive Aboriginal lands across Central Australia.','circle',-23.6980000,133.8807000,150.00,NULL,'level-3',1,1,1,0,'2025-09-30'),(4,'Kakadu Rock Art Sites','sacred-site','Ancient rock art galleries with cultural and spiritual significance.','circle',-12.6500000,132.4330000,75.00,NULL,'level-4',1,0,1,0,'2025-09-30'),(5,'Kimberley Cultural Boundary','cultural-boundary','Traditional boundary area in WA.','circle',-17.5500000,124.8500000,120.00,NULL,'level-3',1,1,1,0,'2025-09-30'),(6,'Adelaide River Ceremonial Grounds','ceremonial-ground','Active ceremonial area used for corroboree and cultural gatherings.','circle',-13.2400000,131.1000000,25.00,NULL,'level-4',1,0,1,0,'2025-09-30'),(7,'South Coast Shell Middens Area','cultural-boundary','Coastal region containing moderate sensitivity for textile and shell-based artworks.','polygon',NULL,NULL,NULL,'[{\"lat\": -34.5, \"lng\": 150.5}, {\"lat\": -34.5, \"lng\": 151.5}, {\"lat\": -35.5, \"lng\": 151.5}, {\"lat\": -35.5, \"lng\": 150.5}]','level-2',0,1,1,0,'2025-09-30'),(8,'Northern Territory Ceremonial Corridor','ceremonial-ground','Multiple ceremonial sites across NT.','polygon',NULL,NULL,NULL,'[{\"lat\": -12.0, \"lng\": 136.0}, {\"lat\": -12.0, \"lng\": 137.5}, {\"lat\": -13.0, \"lng\": 137.5}, {\"lat\": -13.0, \"lng\": 136.0}]','level-3',1,0,1,0,'2025-09-30'),(9,'Western Desert Art Communities','indigenous-land','Region encompassing multiple remote art communities.','circle',-26.2810000,132.1930000,100.00,NULL,'level-3',1,1,1,0,'2025-09-30'),(10,'Warlu Track Section','indigenous-land','Section of traditional Warlu songline track.','polygon',NULL,NULL,NULL,'[[-20.1, 123.45], [-20.15, 123.62], [-20.24, 123.56], [-20.2, 123.47], [-20.1, 123.45]]','level-3',1,0,1,0,'2025-09-30');
/*!40000 ALTER TABLE `sensitive_regions` ENABLE KEYS */;

--
-- Table structure for table `submissions`
--

DROP TABLE IF EXISTS `submissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `submissions` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `submitter_id` bigint NOT NULL,
  `artwork_id` bigint NOT NULL,
  `submission_status` enum('Submitted','Draft') DEFAULT 'Submitted',
  `approval_status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `date_submitted` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_submissions_artwork` (`artwork_id`),
  KEY `fk_submissions_submitter` (`submitter_id`),
  CONSTRAINT `fk_submissions_artwork` FOREIGN KEY (`artwork_id`) REFERENCES `artworks` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_submissions_submitter` FOREIGN KEY (`submitter_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `submissions`
--

/*!40000 ALTER TABLE `submissions` DISABLE KEYS */;
INSERT INTO `submissions` VALUES (1,2,1,'Submitted','Pending','2025-10-08 14:00:00'),(2,3,2,'Submitted','Approved','2025-10-01 09:30:00'),(3,4,3,'Draft','Pending','2025-10-05 11:15:00'),(4,5,4,'Submitted','Rejected','2025-10-04 11:15:00'),(5,6,1,'Submitted','Pending','2025-10-08 14:00:00'),(6,1,2,'Submitted','Approved','2025-10-01 09:30:00'),(7,3,3,'Draft','Pending','2025-10-05 11:15:00'),(8,4,4,'Submitted','Rejected','2025-10-04 11:15:00'),(9,1,5,'Submitted','Approved','2025-10-13 12:00:00'),(10,1,6,'Submitted','Approved','2025-10-13 12:00:00'),(11,1,7,'Submitted','Approved','2025-10-13 12:00:00'),(12,1,8,'Submitted','Approved','2025-10-13 12:00:00'),(13,1,9,'Submitted','Approved','2025-10-13 12:00:00'),(14,1,10,'Submitted','Approved','2025-10-13 12:00:00'),(15,1,11,'Submitted','Approved','2025-10-13 12:00:00'),(16,1,12,'Submitted','Approved','2025-10-13 12:00:00'),(17,1,13,'Submitted','Approved','2025-10-13 12:00:00'),(18,1,14,'Submitted','Approved','2025-10-13 12:00:00'),(19,1,15,'Submitted','Approved','2025-10-13 12:00:00');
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
  `request_artist_role` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin@flinders.edu.au','08fa299aecc0c034e037033e3b0bbfaef26b78c742f16cf88ac3194502d6c394','Admin User','0112345678','123 Admin St, Adelaide, SA','Administrator',NULL,1,0,'2025-10-12 23:02:40','2025-10-12 23:02:40'),(2,'user1@flinders.edu.au','08fa299aecc0c034e037033e3b0bbfaef26b78c742f16cf88ac3194502d6c394','John Harry','0212345678','456 User Rd, Adelaide, SA','IT Manager. Ensures smooth platform operation and security.',NULL,1,0,'2025-10-12 23:02:40','2025-10-12 23:02:40'),(3,'artist1@flinders.edu.au','08fa299aecc0c034e037033e3b0bbfaef26b78c742f16cf88ac3194502d6c394','Allira Warragul','0312345678','789 Artist Ln, Adelaide, SA','Indigenous artist and cultural singer from Tanami, Northern Territory. Works on traditional songs and visual artwork.',NULL,0,1,'2025-10-12 23:02:40','2025-10-12 23:02:40'),(4,'artist2@flinders.edu.au','08fa299aecc0c034e037033e3b0bbfaef26b78c742f16cf88ac3194502d6c394','Kelly Yunupingu','0412345678','456 Artist Rd, Adelaide, SA','Indigenous Artist from Nhulunbuy, Northern Territory. Paints on canvas and attends art gatherings.',NULL,0,1,'2025-10-12 23:02:40','2025-10-12 23:02:40'),(5,'artist3@flinders.edu.au','08fa299aecc0c034e037033e3b0bbfaef26b78c742f16cf88ac3194502d6c394','Bouddi Dazza','0512345678','759 Artist Ln, Adelaide, SA','Contemporary visual artist and cultural singer from Kununurra, Western Australia.',NULL,0,1,'2025-10-12 23:02:40','2025-10-12 23:02:40'),(6,'artist4@flinders.edu.au','08fa299aecc0c034e037033e3b0bbfaef26b78c742f16cf88ac3194502d6c394','Hiroshi Akihiko','0612345678','123 Artist St, Adelaide, SA','Photography enthusiast and cultural tourist with strong interest in ancient Aboriginal art.',NULL,0,1,'2025-10-12 23:02:40','2025-10-12 23:02:40'),(7,'artist7@flinders.edu.au','08fa299aecc0c034e037033e3b0bbfaef26b78c742f16cf88ac3194502d6c394','Robert Edwards','0712345678','123 Artist St, Adelaide, SA','Retired Art Teacher. Travels to indigenous art centres and galleries. Supports Indigenous artists.',NULL,0,1,'2025-10-12 23:02:40','2025-10-12 23:02:40'),(8,'artist8@flinders.edu.au','08fa299aecc0c034e037033e3b0bbfaef26b78c742f16cf88ac3194502d6c394','Michael Jordan','0812345678','123 Artist St, Adelaide, SA','Retired professional basketball and baseball player of National Basketball Association (NBA).',NULL,0,1,'2025-10-12 23:02:40','2025-10-12 23:02:40');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;

--
-- Temporary table structure for view `v_artwork_reports`
--

DROP TABLE IF EXISTS `v_artwork_reports`;
/*!50001 DROP VIEW IF EXISTS `v_artwork_reports`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `v_artwork_reports` AS SELECT
 1 AS `id`,
  1 AS `artwork_id`,
  1 AS `artwork_title`,
  1 AS `reporter_id`,
  1 AS `reporter_name`,
  1 AS `reporter_email`,
  1 AS `reason`,
  1 AS `description`,
  1 AS `status`,
  1 AS `admin_notes`,
  1 AS `reviewed_by`,
  1 AS `reviewed_by_name`,
  1 AS `reviewed_at`,
  1 AS `created_at`,
  1 AS `updated_at` */;
SET character_set_client = @saved_cs_client;

--
-- Dumping routines for database 'web_dev_db'
--

--
-- Final view structure for view `v_artwork_reports`
--

/*!50001 DROP VIEW IF EXISTS `v_artwork_reports`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_unicode_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`%` SQL SECURITY DEFINER */
/*!50001 VIEW `v_artwork_reports` AS select `ar`.`id` AS `id`,`ar`.`artwork_id` AS `artwork_id`,`a`.`title` AS `artwork_title`,`ar`.`reporter_id` AS `reporter_id`,`u`.`full_name` AS `reporter_name`,`u`.`email` AS `reporter_email`,`ar`.`reason` AS `reason`,`ar`.`description` AS `description`,`ar`.`status` AS `status`,`ar`.`admin_notes` AS `admin_notes`,`ar`.`reviewed_by` AS `reviewed_by`,`admin`.`full_name` AS `reviewed_by_name`,`ar`.`reviewed_at` AS `reviewed_at`,`ar`.`created_at` AS `created_at`,`ar`.`updated_at` AS `updated_at` from (((`artwork_reports` `ar` join `artworks` `a` on((`a`.`id` = `ar`.`artwork_id`))) join `users` `u` on((`u`.`id` = `ar`.`reporter_id`))) left join `users` `admin` on((`admin`.`id` = `ar`.`reviewed_by`))) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-10-15 23:30:16
