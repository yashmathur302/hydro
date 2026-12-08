-- Lucky Instru Hydro: database update 008 (services)
-- phpMyAdmin > select your database > Import > this file.
-- Creates the table used by Admin > Services and adds the six starting
-- services (without photos; upload them in Admin > Services).
-- Safe to import more than once.

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `services` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` varchar(300) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `services_is_active_sort_order_index` (`is_active`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `services` (`name`, `description`, `is_active`, `sort_order`, `created_at`, `updated_at`)
SELECT `defaults`.`name`, `defaults`.`description`, 1, `defaults`.`sort_order`, NOW(), NOW()
FROM (
  SELECT 'All Type Hydro Testing With Swabbing' AS `name`, 'Hydrostatic testing of pipelines with swabbing to clean the line and remove water after the test.' AS `description`, 10 AS `sort_order`
  UNION ALL SELECT 'Pigging Services', 'Cleaning, gauging and dewatering runs with the right pig for every line size and condition.', 20
  UNION ALL SELECT 'Vacuum Drying Services', 'Drying pipelines under vacuum to remove remaining moisture before they go into service.', 30
  UNION ALL SELECT 'N2 Purging & Commissioning Services', 'Nitrogen purging and inerting to make pipelines safe and ready for commissioning.', 40
  UNION ALL SELECT 'Pneumatic Testing', 'Pressure testing with air or nitrogen where water cannot be used in the line.', 50
  UNION ALL SELECT 'Leak Testing', 'Finding and confirming leaks in pipelines and joints before commissioning.', 60
) AS `defaults`
WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_12_08_000001_create_services_table');

INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_12_08_000001_create_services_table', `next_batch`
FROM (SELECT COALESCE(MAX(`batch`), 0) + 1 AS `next_batch` FROM `migrations`) AS `batches`
WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_12_08_000001_create_services_table');
