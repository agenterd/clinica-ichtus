-- =============================================================================
-- PATCH producción — ejecutar en phpMyAdmin sobre clinic29_plataforma_ictus
-- Especialidades + profesionales + testimonios (NO incluye plans: ya vienen en el dump inicial)
-- =============================================================================
USE `clinic29_plataforma_ictus`;

SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;
SET FOREIGN_KEY_CHECKS=0;

CREATE TABLE IF NOT EXISTS `specialty_areas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(40) NOT NULL,
  `title` varchar(120) NOT NULL,
  `hub_summary` text,
  `lead` text,
  `isotipo_path` varchar(255) DEFAULT NULL,
  `page_url` varchar(120) DEFAULT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `specialty_areas_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `specialty_topics` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `specialty_area_id` bigint unsigned NOT NULL,
  `title` varchar(180) NOT NULL,
  `anchor_id` varchar(80) NOT NULL,
  `excerpt` text,
  `body_html` longtext,
  `sort_order` smallint unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `specialty_topics_specialty_area_id_foreign` (`specialty_area_id`),
  CONSTRAINT `specialty_topics_specialty_area_id_foreign` FOREIGN KEY (`specialty_area_id`) REFERENCES `specialty_areas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `migrations` (`migration`, `batch`) VALUES
('2026_07_24_080000_create_specialty_areas_table', 2);

SET FOREIGN_KEY_CHECKS=1;
