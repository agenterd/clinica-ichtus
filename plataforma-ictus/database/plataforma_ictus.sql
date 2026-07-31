-- Plataforma Ichtus CMS â€” ClÃ­nica Ichtus
-- Importar en phpMyAdmin o: mysql -u root < plataforma_ictus.sql

CREATE DATABASE IF NOT EXISTS `clinic29_plataforma_ictus` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `clinic29_plataforma_ictus`;

SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;
SET CHARACTER SET utf8mb4;

SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS `plans`;
DROP TABLE IF EXISTS `convenio_banners`;
DROP TABLE IF EXISTS `convenios`;
DROP TABLE IF EXISTS `specialty_topics`;
DROP TABLE IF EXISTS `specialty_areas`;
DROP TABLE IF EXISTS `ventas`;
DROP TABLE IF EXISTS `testimonials`;
DROP TABLE IF EXISTS `professionals`;
DROP TABLE IF EXISTS `hero_slides`;
DROP TABLE IF EXISTS `page_sections`;
DROP TABLE IF EXISTS `pages`;
DROP TABLE IF EXISTS `menu_items`;
DROP TABLE IF EXISTS `site_settings`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `migrations`;

SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'admin',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `payload` longtext NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `site_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) NOT NULL,
  `value` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `site_settings_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `menu_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` bigint unsigned DEFAULT NULL,
  `label` varchar(255) NOT NULL,
  `url` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `location` varchar(30) NOT NULL DEFAULT 'main',
  `sort_order` smallint unsigned NOT NULL DEFAULT 0,
  `is_visible` tinyint(1) NOT NULL DEFAULT 1,
  `is_system` tinyint(1) NOT NULL DEFAULT 0,
  `opens_new_tab` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `menu_items_parent_id_foreign` (`parent_id`),
  CONSTRAINT `menu_items_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `menu_items` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text,
  `meta_keywords` varchar(255) DEFAULT NULL,
  `template` varchar(50) NOT NULL DEFAULT 'default',
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` smallint unsigned NOT NULL DEFAULT 0,
  `settings` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pages_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `page_sections` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `page_id` bigint unsigned NOT NULL,
  `section_key` varchar(255) NOT NULL,
  `section_type` varchar(50) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `content` json DEFAULT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `page_sections_page_id_section_key_unique` (`page_id`,`section_key`),
  CONSTRAINT `page_sections_page_id_foreign` FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `hero_slides` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `page_slug` varchar(50) NOT NULL DEFAULT 'index',
  `image_path` varchar(255) NOT NULL,
  `alt` varchar(255) DEFAULT NULL,
  `link_url` varchar(255) DEFAULT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `professionals` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `area` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `role` varchar(255) DEFAULT NULL,
  `specialty` varchar(255) DEFAULT NULL,
  `rut` varchar(20) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT 0,
  `show_on_home` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `professionals_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `specialty_areas` (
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

CREATE TABLE `specialty_topics` (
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

CREATE TABLE `testimonials` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(120) DEFAULT NULL,
  `author` varchar(255) NOT NULL,
  `role` varchar(255) DEFAULT NULL,
  `quote` text NOT NULL,
  `stars` tinyint unsigned NOT NULL DEFAULT 5,
  `photo_path` varchar(255) DEFAULT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `testimonials_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `ventas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `commerce_order` varchar(64) NOT NULL,
  `flow_plan_id` varchar(80) NOT NULL,
  `plan_label` varchar(255) NOT NULL,
  `amount_clp` int unsigned NOT NULL,
  `currency` varchar(8) NOT NULL DEFAULT 'CLP',
  `full_name` varchar(180) NOT NULL,
  `email` varchar(180) NOT NULL,
  `phone` varchar(32) NOT NULL,
  `region` varchar(120) NOT NULL,
  `commune` varchar(120) NOT NULL,
  `street` varchar(180) NOT NULL,
  `street_number` varchar(32) NOT NULL,
  `note` text DEFAULT NULL,
  `payment_status` varchar(32) NOT NULL DEFAULT 'pending',
  `flow_token` varchar(120) DEFAULT NULL,
  `flow_status` varchar(64) DEFAULT NULL,
  `flow_payload` json DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ventas_commerce_order_unique` (`commerce_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `convenios` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `logo_path` varchar(255) NOT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `show_in_carousel` tinyint(1) NOT NULL DEFAULT 1,
  `show_in_grid` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` smallint unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `convenio_banners` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) DEFAULT NULL,
  `image_path` varchar(255) NOT NULL,
  `image_path_2x` varchar(255) DEFAULT NULL,
  `alt` varchar(255) DEFAULT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `plans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `badge` varchar(255) DEFAULT NULL,
  `doctor_name` varchar(255) DEFAULT NULL,
  `price_label` varchar(255) DEFAULT NULL,
  `price_amount` varchar(255) DEFAULT NULL,
  `includes` json DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `flow_plan_id` varchar(255) DEFAULT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `plans_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Admin: contacto@clinicaichtus.cl / Ichtus2026!
INSERT INTO `users` (`id`, `name`, `email`, `role`, `password`, `created_at`, `updated_at`) VALUES
(1, 'Administrador Ichtus', 'contacto@clinicaichtus.cl', 'admin', '$2y$10$pX5V.IqpR/zytMVBzmYZ0eH5Z42IpX2Scj76RvOI2z8TiW1nY0YRi', NOW(), NOW());

INSERT INTO `site_settings` (`key`, `value`, `created_at`, `updated_at`) VALUES
('global', JSON_OBJECT(
  'site_name', 'ClÃ­nica Ichtus',
  'site_url', 'https://www.clinicaichtus.cl',
  'email', 'contacto@clinicaichtus.cl',
  'booking_url', 'https://ff.healthatom.io/gHGMm0',
  'hours', 'Lunes a Viernes 08:30 - 20:30 Â· SÃ¡bado 09:00 - 18:00',
  'facebook', 'https://www.facebook.com/clinica.ichtus/',
  'instagram', 'https://www.instagram.com/clinica_ichtus/',
  'whatsapp_float', '56983749487',
  'phone_casa_matriz', '+56 9 8374 9487',
  'phone_aconcagua', '+56 9 3400 5411',
  'address_casa_matriz', 'Pasaje 12, Ignacio Carrera Pinto, Colina, RegiÃ³n Metropolitana',
  'address_aconcagua', 'Av. Aconcagua 291, 2Â° Piso, Local 6, Colina',
  'map_embed_casa_matriz', 'https://maps.google.com/maps?q=Pasaje+12+Ignacio+Carrera+Pinto+Colina+Chile&hl=es&z=18&output=embed',
  'map_embed_aconcagua', 'https://maps.google.com/maps?q=Avenida+Aconcagua+291+Local+6+Colina+Chile&hl=es&z=18&output=embed'
), NOW(), NOW());

INSERT INTO `menu_items` (`id`, `parent_id`, `label`, `url`, `location`, `sort_order`, `is_visible`, `is_system`, `created_at`, `updated_at`) VALUES
(1, NULL, 'INICIO', 'index.php', 'main', 1, 1, 1, NOW(), NOW()),
(2, NULL, 'NUESTRA CLÃNICA', 'nuestra-clinica.php', 'main', 2, 1, 1, NOW(), NOW()),
(3, NULL, 'ESPECIALIDADES', 'especialidades.php', 'main', 3, 1, 1, NOW(), NOW()),
(4, NULL, 'PLANES', 'planes.php', 'main', 4, 1, 1, NOW(), NOW()),
(5, NULL, 'CONVENIOS', 'convenios.php', 'main', 5, 1, 1, NOW(), NOW()),
(6, NULL, 'CONTACTO', 'contacto.php', 'main', 6, 1, 1, NOW(), NOW()),
(7, 2, 'Profesionales', 'profesionales.php', 'sub', 1, 1, 0, NOW(), NOW()),
(8, 2, 'Testimonios', 'testimonios.php', 'sub', 2, 1, 0, NOW(), NOW());

INSERT INTO `pages` (`slug`, `title`, `meta_title`, `meta_description`, `template`, `is_published`, `sort_order`, `created_at`, `updated_at`) VALUES
('index', 'Inicio', 'ClÃ­nica Ichtus Colina | Dental y MÃ©dica â€” Sentirse Bien', 'ClÃ­nica Ichtus en Colina: odontologÃ­a, ortodoncia, medicina general, pediatrÃ­a y mÃ¡s.', 'home', 1, 1, NOW(), NOW()),
('convenios', 'Convenios', 'Convenios | ClÃ­nica Ichtus Colina', 'Convenios y beneficios preferenciales en ClÃ­nica Ichtus.', 'convenios', 1, 5, NOW(), NOW());

INSERT INTO `page_sections` (`page_id`, `section_key`, `section_type`, `title`, `content`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'about', 'contenido', 'QuiÃ©nes Somos', JSON_OBJECT('body', 'Somos una clÃ­nica dental y mÃ©dica integral en Colina, comprometida con la excelencia en el cuidado de la salud de nuestros pacientes.', 'subtitle', 'Sentirse Bien'), 1, 1, NOW(), NOW());

INSERT INTO `hero_slides` (`page_slug`, `image_path`, `alt`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
('index', 'assets/img/banner1.webp', 'ClÃ­nica Ichtus â€” Sentirse Bien', 1, 1, NOW(), NOW()),
('index', 'assets/img/banner2.webp', 'ClÃ­nica Ichtus â€” Sentirse Bien', 2, 1, NOW(), NOW()),
('index', 'assets/img/banner3.webp', 'ClÃ­nica Ichtus â€” Sentirse Bien', 3, 1, NOW(), NOW());

INSERT INTO `convenio_banners` (`title`, `image_path`, `image_path_2x`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
('GendarmerÃ­a', 'assets/img/convenios/banners/gendarmeria.webp', 'assets/img/convenios/banners/gendarmeria@2x.webp', 1, 1, NOW(), NOW()),
('Adultos Mayores', 'assets/img/convenios/banners/adultos-mayores.webp', 'assets/img/convenios/banners/adultos-mayores@2x.webp', 2, 1, NOW(), NOW()),
('Bomberos', 'assets/img/convenios/banners/bomberos.webp', 'assets/img/convenios/banners/bomberos@2x.webp', 3, 1, NOW(), NOW()),
('Colegio de Profesores', 'assets/img/convenios/banners/colegio-profesores.webp', 'assets/img/convenios/banners/colegio-profesores@2x.webp', 4, 1, NOW(), NOW());

INSERT INTO `convenios` (`name`, `logo_path`, `caption`, `show_in_carousel`, `show_in_grid`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
('Carabineros', 'assets/img/convenios/logos/carabineros.png', 'Carabineros', 1, 1, 1, 1, NOW(), NOW()),
('Bomberos', 'assets/img/convenios/logos/bomberos.png', 'Bomberos', 1, 0, 2, 1, NOW(), NOW()),
('Servicio de Bienestar', 'assets/img/convenios/logos/bienestar.png', 'Servicio de Bienestar', 1, 1, 3, 1, NOW(), NOW()),
('Colegio de Profesores', 'assets/img/convenios/logos/colegio-de-profesores.png', 'Colegio de Profesores', 1, 0, 4, 1, NOW(), NOW()),
('GendarmerÃ­a', 'assets/img/convenios/logos/gendarmeri-a.png', 'GendarmerÃ­a', 1, 0, 5, 1, NOW(), NOW()),
('CorporaciÃ³n Municipal', 'assets/img/convenios/logos/corporacio-n.png', 'CorporaciÃ³n Municipal', 1, 1, 6, 1, NOW(), NOW()),
('Hacienda Chicureo', 'assets/img/convenios/logos/hacienda-chicureo.png', 'Hacienda Chicureo', 1, 1, 7, 1, NOW(), NOW()),
('Terracars', 'assets/img/convenios/logos/terracars.png', 'Terracars', 1, 1, 8, 1, NOW(), NOW()),
('Socios Terracars', 'assets/img/convenios/logos/socios-terracars.png', 'Socios Terracars', 1, 1, 9, 1, NOW(), NOW()),
('CorazÃ³n en Azul', 'assets/img/convenios/logos/corazo-n-azul.png', 'CorazÃ³n en Azul', 1, 1, 10, 1, NOW(), NOW()),
('Cristianos', 'assets/img/convenios/logos/cristianos.png', 'Cristianos', 1, 1, 11, 1, NOW(), NOW()),
('AgrupaciÃ³n Baile Adulto Mayor', 'assets/img/convenios/logos/adulto-mayor-agrupacion-de-baile-a-mayor.png', 'AgrupaciÃ³n Baile Adulto Mayor', 1, 1, 12, 1, NOW(), NOW()),
('Alicia CastaÃ±eda', 'assets/img/convenios/logos/adulto-mayor-alicia-castan-eda.png', 'Alicia CastaÃ±eda', 1, 1, 13, 1, NOW(), NOW()),
('Amigos de la Cueca', 'assets/img/convenios/logos/adulto-mayor-amigos-de-la-cueca.png', 'Amigos de la Cueca', 1, 1, 14, 1, NOW(), NOW()),
('La Vida es un Tango', 'assets/img/convenios/logos/adulto-mayor-la-vida-es-un-tango.png', 'La Vida es un Tango', 1, 1, 15, 1, NOW(), NOW()),
('Nuevo Milenio', 'assets/img/convenios/logos/adulto-mayor-nuevo-milenio.png', 'Nuevo Milenio', 1, 1, 16, 1, NOW(), NOW()),
('Terracars (convenio 2)', 'assets/img/convenios/logos/terracars-1.png', 'Terracars', 1, 1, 17, 1, NOW(), NOW());



-- specialty_areas + specialty_topics
DELETE FROM `specialty_topics`;
DELETE FROM `specialty_areas`;

INSERT INTO `specialty_areas` (`id`, `slug`, `title`, `hub_summary`, `lead`, `isotipo_path`, `page_url`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (1, 'dental', 'Área Dental', 'Odontología General, Ortodoncia, Endodoncia, Implantes, Periodoncia, Estética Facial, Ortodoncia Interceptiva y Radiografías periapicales y panorámicas.', 'Diagnóstico, prevención y tratamiento de enfermedades bucales con tecnología de punta en Colina.', 'assets/img/isotipo-dental.webp', 'especialidades-dental.php', 1, 1, NOW(), NOW());
INSERT INTO `specialty_topics` (`specialty_area_id`, `title`, `anchor_id`, `excerpt`, `body_html`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (1, 'Odontología General', 'esp-odonto-general', 'Diagnóstico, prevención y tratamiento de enfermedades bucales comunes.', '<p>Diagnóstico, prevención y tratamiento de enfermedades bucales comunes (caries, gingivitis, limpiezas dentales, etc.).</p><ul class="specialty-list"><li>Urgencias</li><li>Endodoncia</li><li>Limpiezas</li><li>Blanqueamiento</li><li>Prótesis fija y removible</li></ul>', 1, 1, NOW(), NOW());
INSERT INTO `specialty_topics` (`specialty_area_id`, `title`, `anchor_id`, `excerpt`, `body_html`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (1, 'Ortodoncia', 'esp-ortodoncia', 'Corrección de malposiciones dentarias y anomalías en la mordida.', '<p><strong>Correctiva e interceptiva.</strong> Corrección de malposiciones dentarias y anomalías en la mordida mediante el uso de brackets, alineadores, aparatos fijos y removibles.</p>', 2, 1, NOW(), NOW());
INSERT INTO `specialty_topics` (`specialty_area_id`, `title`, `anchor_id`, `excerpt`, `body_html`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (1, 'Endodoncia', 'esp-endodoncia', 'Tratamiento de conductos para conservar el diente.', '<p>La endodoncia trata las enfermedades que afectan la pulpa dentaria. Se elimina la pulpa dañada o infectada y luego se sella el diente.</p>', 3, 1, NOW(), NOW());
INSERT INTO `specialty_topics` (`specialty_area_id`, `title`, `anchor_id`, `excerpt`, `body_html`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (1, 'Implantes', 'esp-implantes', 'Reemplazo de dientes perdidos con implantes dentales.', '<p>Colocación de implantes dentales para reemplazar dientes perdidos, devolviendo estética y función masticatoria.</p>', 4, 1, NOW(), NOW());
INSERT INTO `specialty_topics` (`specialty_area_id`, `title`, `anchor_id`, `excerpt`, `body_html`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (1, 'Periodoncia', 'esp-periodoncia', 'Cuidado de encías y tejidos de soporte dental.', '<p>Prevención, diagnóstico y tratamiento de gingivitis y periodontitis.</p>', 5, 1, NOW(), NOW());
INSERT INTO `specialty_topics` (`specialty_area_id`, `title`, `anchor_id`, `excerpt`, `body_html`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (1, 'Estética Facial', 'esp-estetica-facial', 'Tratamientos no quirúrgicos para mejorar la apariencia del rostro.', '<p>Tratamientos no quirúrgicos para mejorar la apariencia del rostro y embellecer la piel.</p>', 6, 1, NOW(), NOW());
INSERT INTO `specialty_topics` (`specialty_area_id`, `title`, `anchor_id`, `excerpt`, `body_html`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (1, 'Ortodoncia Interceptiva', 'esp-ortodoncia-interceptiva', 'Corrección temprana en pacientes en crecimiento.', '<p>Detecta y corrige a tiempo alteraciones en el desarrollo dentario y maxilar en pacientes en crecimiento.</p>', 7, 1, NOW(), NOW());
INSERT INTO `specialty_topics` (`specialty_area_id`, `title`, `anchor_id`, `excerpt`, `body_html`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (1, 'Rayos (Periapicales y Panorámicas)', 'esp-rayos', 'Radiografías dentales para diagnóstico y planificación.', '<p>Estudios radiográficos periapicales y panorámicos fundamentales para el diagnóstico integral de la salud bucal.</p>', 8, 1, NOW(), NOW());
INSERT INTO `specialty_areas` (`id`, `slug`, `title`, `hub_summary`, `lead`, `isotipo_path`, `page_url`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (2, 'medicina', 'Área Médica', 'Medicina General, Cirugía Gástrica, Kinesiología, Fonoaudiología, Psicología, Neurología, Traumatología, Toma de Exámenes, Ecografías y más.', 'Atención primaria y especialidades médicas para adultos y niños, con chequeos preventivos y seguimiento integral.', 'assets/img/isotipo-medicina.webp', 'especialidades-medicina.php', 2, 1, NOW(), NOW());
INSERT INTO `specialty_topics` (`specialty_area_id`, `title`, `anchor_id`, `excerpt`, `body_html`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (2, 'Medicina General', 'esp-medicina-general', 'Atención primaria para adultos y niños.', '<p><strong>Atención primaria:</strong> evaluación y tratamiento para adultos y niños, chequeos preventivos y seguimiento de condiciones crónicas.</p>', 1, 1, NOW(), NOW());
INSERT INTO `specialty_topics` (`specialty_area_id`, `title`, `anchor_id`, `excerpt`, `body_html`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (2, 'Cirugía Gástrica', 'esp-cirugia-gastrica', 'Trastornos digestivos y cirugía bariátrica.', '<p>Evaluación y diagnóstico de trastornos digestivos y enfermedades hepáticas y pancreáticas.</p>', 2, 1, NOW(), NOW());
INSERT INTO `specialty_topics` (`specialty_area_id`, `title`, `anchor_id`, `excerpt`, `body_html`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (2, 'Kinesiología', 'esp-kinesiologia', 'Rehabilitación física y funcional.', '<p>Rehabilitación para lesiones musculoesqueléticas o neurológicas, manejo del dolor crónico y recuperación postoperatoria.</p>', 3, 1, NOW(), NOW());
INSERT INTO `specialty_topics` (`specialty_area_id`, `title`, `anchor_id`, `excerpt`, `body_html`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (2, 'Fonoaudiología', 'esp-fonoaudiologia', 'Habla, lenguaje, audición y voz.', '<p>Evaluación y tratamiento del habla, lenguaje, audición, voz y deglución.</p>', 4, 1, NOW(), NOW());
INSERT INTO `specialty_topics` (`specialty_area_id`, `title`, `anchor_id`, `excerpt`, `body_html`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (2, 'Psicología', 'esp-psicologia', 'Apoyo en salud mental.', '<p>Apoyo en salud mental: ansiedad, depresión, estrés y acompañamiento emocional.</p>', 5, 1, NOW(), NOW());
INSERT INTO `specialty_topics` (`specialty_area_id`, `title`, `anchor_id`, `excerpt`, `body_html`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (2, 'Neurología', 'esp-neurologia', 'Enfermedades del sistema nervioso.', '<p>Diagnóstico y tratamiento de enfermedades que afectan al sistema nervioso.</p>', 6, 1, NOW(), NOW());
INSERT INTO `specialty_topics` (`specialty_area_id`, `title`, `anchor_id`, `excerpt`, `body_html`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (2, 'Traumatología', 'esp-traumatologia', 'Lesiones del sistema musculoesquelético.', '<p>Diagnóstico y tratamiento de lesiones y enfermedades del sistema musculoesquelético.</p>', 7, 1, NOW(), NOW());
INSERT INTO `specialty_topics` (`specialty_area_id`, `title`, `anchor_id`, `excerpt`, `body_html`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (2, 'Toma de Exámenes', 'esp-examenes', 'Muestras para análisis de laboratorio.', '<p>Recolección de muestras biológicas para análisis de laboratorio.</p>', 8, 1, NOW(), NOW());
INSERT INTO `specialty_topics` (`specialty_area_id`, `title`, `anchor_id`, `excerpt`, `body_html`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (2, 'Ecografías', 'esp-ecografias', 'Estudios por imagen con ultrasonido.', '<p>Estudios por imagen con ultrasonido para evaluar órganos y tejidos internos.</p>', 9, 1, NOW(), NOW());
INSERT INTO `specialty_topics` (`specialty_area_id`, `title`, `anchor_id`, `excerpt`, `body_html`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (2, 'Ginecología y Obstetricia', 'esp-gine-obstetricia', 'Salud femenina y embarazo.', '<p>Atención integral a la salud femenina, controles ginecológicos y seguimiento del embarazo.</p>', 10, 1, NOW(), NOW());
INSERT INTO `specialty_topics` (`specialty_area_id`, `title`, `anchor_id`, `excerpt`, `body_html`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (2, 'Nutrición', 'esp-nutricion', 'Evaluación y planificación nutricional.', '<p>Evaluación nutricional personalizada y educación alimentaria.</p>', 11, 1, NOW(), NOW());
-- Profesionales Clínica Ichtus (desde js/professionals.json)
SET NAMES utf8mb4;
DELETE FROM `professionals`;

INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('ADMINISTRACION', 'Catherine Fuentes', 'Directora Técnica', 'Directora Técnica', NULL, 'catherine-fuentes', 'assets/img/profesionales/catherine-fuentes-caamano.webp', 1, 1, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('ADMINISTRACION', 'Carlos Maureira', 'Administrador', 'Administrador', NULL, 'carlos-maureira', 'assets/img/profesionales/carlos-maureira.webp', 2, 1, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('AREA MEDICINA', 'Lianet Perez Esquivel', 'Médico / Neuróloga', 'Médico / Neuróloga', '28673654-8', 'lianet-perez-esquivel', 'assets/img/profesionales/lianet-perez-esquivel.webp', 3, 1, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('AREA MEDICINA', 'Gerardo Jaeschke Ubiergo', 'Ginecólogo', 'Ginecólogo', '16367528-5', 'gerardo-jaeschke-ubiergo', 'assets/img/profesionales/gerardo-jaeschke-ubiergo.webp', 4, 1, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('AREA MEDICINA', 'Ariel Carrera Abreu', 'Cirugía Gástrica / Bariátrica', 'Cirugía Gástrica / Bariátrica', '25249911-3', 'ariel-carrera-abreu', 'assets/img/profesionales/ariel-carrera-abreu.webp', 5, 1, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('AREA MEDICINA', 'Katherine Silva Valverde', 'Fonoaudióloga', 'Fonoaudióloga', '20127981-K', 'katherine-silva-valverde', 'assets/img/profesionales/katherine-silva-valverde.webp', 6, 1, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('AREA MEDICINA', 'Paz Silva Bahamondes', 'Matrona', 'Matrona', '19756010-K', 'paz-silva-bahamondes', 'assets/img/profesionales/paz-silva-bahamondes.webp', 7, 1, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('AREA MEDICINA', 'Fabiola Sáez Valdés', 'Matrona', 'Matrona', '20673165-6', 'fabiola-saez-valdes', 'assets/img/profesionales/fabiola-saez-valdes.webp', 8, 1, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('AREA MEDICINA', 'Valentina Castro Aguiló', 'Matrona', 'Matrona', '18949609-5', 'valentina-castro-aguilo', 'assets/img/profesionales/valentina-castro-aguilo.webp', 9, 1, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('AREA MEDICINA', 'Stephanie Garrido González', 'Nutricionista', 'Nutricionista', '18841147-9', 'stephanie-garrido-gonzalez', 'assets/img/profesionales/stephanie-garrido-gonzalez.webp', 10, 1, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('AREA MEDICINA', 'Emilio Figueroa Mejías', 'Kinesiólogo', 'Kinesiólogo', '17024495-8', 'emilio-figueroa-mejias', 'assets/img/profesionales/emilio-figueroa-mejias.webp', 11, 1, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('AREA MEDICINA', 'Angela Saravia González', 'Kinesióloga', 'Kinesióloga', '20634667-1', 'angela-saravia-gonzales', 'assets/img/profesionales/angela-saravia-gonzales.webp', 12, 1, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('AREA MEDICINA', 'Javier Arredondo Valdivia', 'Psicólogo', 'Psicólogo', '12484084-8', 'javier-arredondo-valdivia', 'assets/img/profesionales/javier-arredondo-valdivia.webp', 13, 1, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('AREA MEDICINA', 'Alejandro Campos Briones', 'Psicólogo', 'Psicólogo', '16372526-6', 'alejandro-campos-briones', 'assets/img/profesionales/alejandro-campos-briones.webp', 14, 1, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('AREA DENTAL', 'Jose Mora Arce', 'Ortodoncia', 'Ortodoncia', '17133921-9', 'jose-mora-arce', 'assets/img/profesionales/jose-mora-arce.webp', 15, 1, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('AREA DENTAL', 'Felipe Berrios Riquelme', 'Ortodoncia', 'Ortodoncia', '17518019-2', 'felipe-berrios-riquelme', 'assets/img/profesionales/felipe-berrios-riquelme.webp', 16, 0, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('AREA DENTAL', 'Adriana Carrillo Angarita', 'Ortodoncia', 'Ortodoncia', '14679234-0', 'adriana-carrillo-angarita', 'assets/img/profesionales/adriana-carrillo-angarita.webp', 17, 0, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('AREA DENTAL', 'Muriel Rivas Sanchez', 'Ortodoncia', 'Ortodoncia', '13026443-3', 'muriel-rivas-sanchez', 'assets/img/profesionales/muriel-rivas-sanchez.webp', 18, 0, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('AREA DENTAL', 'Andrei Morgado Ibar', 'Ortodoncia', 'Ortodoncia', '17915259-2', 'andrei-morgado-ibar', 'assets/img/profesionales/andrei-morgado-ibar.webp', 19, 0, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('AREA DENTAL', 'Javier Montecinos Nuñez', 'Periodoncista / Implante', 'Periodoncista / Implante', '15725530-4', 'javier-montecinos-nunez', 'assets/img/profesionales/javier-montecinos-nunez.webp', 20, 0, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('AREA DENTAL', 'Constanza Zuloaga Rojas', 'Endodoncista', 'Endodoncista', '16009439-7', 'constanza-zuloaga-rojas', 'assets/img/profesionales/constanza-zuloaga-rojas.webp', 21, 0, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('AREA DENTAL', 'Patricio Celedón Olivera', 'Cirujano Maxilofacial / Implantólogo', 'Cirujano Maxilofacial / Implantólogo', '16940710-K', 'patricio-celedon-olivera', 'assets/img/profesionales/patricio-celedon-olivera.webp', 22, 0, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('AREA DENTAL', 'Maria Cardenas Camus', 'Odontopediatra', 'Odontopediatra', '10248362-6', 'maria-cardenas-camus', 'assets/img/profesionales/maria-cardenas-camus.webp', 23, 0, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('AREA DENTAL', 'Josefina Acevedo Rada', 'Odontopediatra', 'Odontopediatra', '19245783-1', 'josefina-acevedo-rada', 'assets/img/profesionales/josefina-acevedo-rada.webp', 24, 0, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('AREA DENTAL', 'Sebastian Araneda Vergara', 'Dentista General', 'Dentista General', '19361955-K', 'sebastian-araneda-vergara', 'assets/img/profesionales/sebastian-araneda-vergara.webp', 25, 0, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('AREA DENTAL', 'Piera Barrera Chapa', 'Dentista General / Estética Facial', 'Dentista General / Estética Facial', '18862635-1', 'piera-barrera-chapa', 'assets/img/profesionales/piera-barrera-chapa.webp', 26, 0, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('AREA DENTAL', 'Camila Olmos Jimenez', 'Dentista General', 'Dentista General', '20352402-1', 'camila-olmos-jimenez', 'assets/img/profesionales/camila-olmos-jimenez.webp', 27, 0, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('AREA DENTAL', 'Camila Navea Castro', 'Dentista General', 'Dentista General', '19959899-6', 'camila-navea-castro', 'assets/img/profesionales/camila-navea-castro.webp', 28, 0, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('AREA DENTAL', 'Hector Torres Orellana', 'Dentista General', 'Dentista General', '17859061-8', 'hector-torres-orellana', 'assets/img/profesionales/hector-torres-orellana.webp', 29, 0, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('AREA DENTAL', 'Catherine Fuentes Caamaño', 'Dentista General / Rehabilitación / Ortodoncia Interceptiva', 'Dentista General / Rehabilitación / Ortodoncia Interceptiva', '17728302-9', 'catherine-fuentes-caamano', 'assets/img/profesionales/catherine-fuentes-caamano.webp', 30, 0, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('AREA DENTAL', 'Liz Ordoñez Palomino', 'Dentista General', 'Dentista General', '21689085-K', 'liz-ordonez-palomino', 'assets/img/profesionales/liz-ordonez-palomino.webp', 31, 0, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('AREA DENTAL', 'Pablo Rojas Diaz', 'Dentista General / Endodoncia', 'Dentista General / Endodoncia', '18229465-9', 'pablo-rojas-diaz', 'assets/img/profesionales/pablo-rojas-diaz.webp', 32, 0, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('RECEPCION', 'Miguel Fuentes', 'Supervisor', 'Supervisor', '20473390-2', 'miguel-fuentes', 'assets/img/profesionales/miguel-fuentes.webp', 33, 0, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('RECEPCION', 'Elena Allendes', 'Recepción', 'Recepción', '20330068-9', 'elena-allendes', 'assets/img/profesionales/elena-allendes.webp', 34, 0, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('RECEPCION', 'Elkis Moreno', 'Recepción', 'Recepción', '28842002-5', 'elkis-moreno', 'assets/img/profesionales/elkis-moreno.webp', 35, 0, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('RECEPCION', 'Madelaine Barrera', 'Recepción', 'Recepción', '17070041-4', 'madelaine-barrera', 'assets/img/profesionales/madelaine-barrera.webp', 36, 0, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('RECEPCION', 'Camilo Morales', 'Recepción', 'Recepción', '16257718-2', 'camilo-morales', 'assets/img/profesionales/camilo-morales.webp', 37, 0, 1, NOW(), NOW());
INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES ('RECEPCION', 'Javiera Leiva', 'Recepción', 'Recepción', '21138163-9', 'javiera-leiva', 'assets/img/profesionales/javiera-leiva.webp', 38, 0, 1, NOW(), NOW());
-- Testimonios Clínica Ichtus (desde js/testimonials.json)
SET NAMES utf8mb4;
DELETE FROM `testimonials`;

INSERT INTO `testimonials` (`slug`, `author`, `role`, `quote`, `stars`, `photo_path`, `sort_order`, `is_featured`, `is_active`, `created_at`, `updated_at`) VALUES ('angela-salinas', 'Angela Salinas', 'Paciente dental', 'Son muy profesionales al momento de sus procesos, aparte de amables y preocupados de que quede conforme con el trabajo que ellos dan. Los recomiendo.', 5, 'assets/img/testimonial-angela-salinas.webp', 1, 1, 1, NOW(), NOW());
INSERT INTO `testimonials` (`slug`, `author`, `role`, `quote`, `stars`, `photo_path`, `sort_order`, `is_featured`, `is_active`, `created_at`, `updated_at`) VALUES ('carlos-vega', 'Carlos Vega', 'Paciente', 'Excelente atención, desde la recepción hasta el tratamiento. Clínica Ichtus es sin duda la mejor opción en Colina.', 5, 'assets/img/testimonial-carlos-vega.webp', 2, 1, 1, NOW(), NOW());
INSERT INTO `testimonials` (`slug`, `author`, `role`, `quote`, `stars`, `photo_path`, `sort_order`, `is_featured`, `is_active`, `created_at`, `updated_at`) VALUES ('maria-gonzalez', 'María González', 'Paciente ortodoncia', 'Me hicieron sentir muy cómoda durante mi tratamiento de ortodoncia. El equipo es cercano y explica cada paso con paciencia.', 5, 'assets/img/testimonial-maria-gonzalez.webp', 3, 1, 1, NOW(), NOW());
INSERT INTO `testimonials` (`slug`, `author`, `role`, `quote`, `stars`, `photo_path`, `sort_order`, `is_featured`, `is_active`, `created_at`, `updated_at`) VALUES ('patricia-ruiz', 'Patricia Ruiz', 'Paciente pediatría', 'Llevé a mi hija a odontopediatría y la experiencia fue excelente. Profesionales, amables y muy buenos con los niños.', 5, 'assets/img/testimonial-patricia-ruiz.webp', 4, 1, 1, NOW(), NOW());
INSERT INTO `testimonials` (`slug`, `author`, `role`, `quote`, `stars`, `photo_path`, `sort_order`, `is_featured`, `is_active`, `created_at`, `updated_at`) VALUES ('rodrigo-munoz', 'Rodrigo Muñoz', 'Paciente medicina general', 'Atención médica rápida y resolutiva. Pude agendar hora sin complicaciones y me entregaron el diagnóstico claro el mismo día.', 5, 'assets/img/testimonial-rodrigo-munoz.webp', 5, 1, 1, NOW(), NOW());
