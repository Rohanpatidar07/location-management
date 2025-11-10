SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------
-- Database: `location_management`
-- --------------------------------------------------------

CREATE DATABASE IF NOT EXISTS `location_management` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `location_management`;

-- --------------------------------------------------------
-- Table structure for table `countries`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `countries` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `code` varchar(10) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `states`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `states` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `country_id` int(11) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `code` varchar(10) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `country_id` (`country_id`),
  KEY `code` (`code`),
  CONSTRAINT `states_ibfk_1` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `cities`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `cities` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `state_id` int(11) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `population` int(11) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `state_id` (`state_id`),
  KEY `name` (`name`),
  CONSTRAINT `cities_ibfk_1` FOREIGN KEY (`state_id`) REFERENCES `states` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Sample Data (Optional)
-- --------------------------------------------------------

-- Sample Countries
INSERT INTO `countries` (`id`, `name`, `code`, `created_at`, `updated_at`) VALUES
(1, 'United States', 'US', NOW(), NOW()),
(2, 'United Kingdom', 'UK', NOW(), NOW()),
(3, 'Canada', 'CA', NOW(), NOW()),
(4, 'India', 'IN', NOW(), NOW());

-- Sample States
INSERT INTO `states` (`id`, `country_id`, `name`, `code`, `created_at`, `updated_at`) VALUES
(1, 1, 'California', 'CA', NOW(), NOW()),
(2, 1, 'New York', 'NY', NOW(), NOW()),
(3, 1, 'Texas', 'TX', NOW(), NOW()),
(4, 2, 'England', 'ENG', NOW(), NOW()),
(5, 2, 'Scotland', 'SCT', NOW(), NOW()),
(6, 3, 'Ontario', 'ON', NOW(), NOW()),
(7, 3, 'Quebec', 'QC', NOW(), NOW()),
(8, 4, 'Maharashtra', 'MH', NOW(), NOW()),
(9, 4, 'Delhi', 'DL', NOW(), NOW());

-- Sample Cities
INSERT INTO `cities` (`id`, `state_id`, `name`, `population`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'Los Angeles', 3971883, 1, NOW(), NOW()),
(2, 1, 'San Francisco', 873965, 1, NOW(), NOW()),
(3, 2, 'New York City', 8336817, 1, NOW(), NOW()),
(4, 3, 'Houston', 2320268, 1, NOW(), NOW()),
(5, 3, 'Dallas', 1343573, 1, NOW(), NOW()),
(6, 4, 'London', 8982000, 1, NOW(), NOW()),
(7, 4, 'Manchester', 547627, 1, NOW(), NOW()),
(8, 5, 'Edinburgh', 506520, 1, NOW(), NOW()),
(9, 6, 'Toronto', 2930000, 1, NOW(), NOW()),
(10, 7, 'Montreal', 1780000, 1, NOW(), NOW()),
(11, 8, 'Mumbai', 12442373, 1, NOW(), NOW()),
(12, 8, 'Pune', 3124458, 1, NOW(), NOW()),
(13, 9, 'New Delhi', 11034555, 1, NOW(), NOW());

COMMIT;

