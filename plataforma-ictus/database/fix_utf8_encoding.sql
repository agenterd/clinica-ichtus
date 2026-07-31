-- Reparar UTF-8 y textos con tildes (ejecutar en phpMyAdmin sobre plataforma_ictus)
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER DATABASE `plataforma_ictus` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

UPDATE `menu_items` SET `label` = 'NUESTRA CLÍNICA' WHERE `url` = 'nuestra-clinica.php' AND `parent_id` IS NULL;
UPDATE `menu_items` SET `label` = 'INICIO' WHERE `url` = 'index.php' AND `parent_id` IS NULL;
UPDATE `menu_items` SET `label` = 'ESPECIALIDADES' WHERE `url` = 'especialidades.php' AND `parent_id` IS NULL;
UPDATE `menu_items` SET `label` = 'PLANES' WHERE `url` = 'planes.php' AND `parent_id` IS NULL;
UPDATE `menu_items` SET `label` = 'CONVENIOS' WHERE `url` = 'convenios.php' AND `parent_id` IS NULL;
UPDATE `menu_items` SET `label` = 'CONTACTO' WHERE `url` = 'contacto.php' AND `parent_id` IS NULL;

UPDATE `convenios` SET `name` = 'Gendarmería' WHERE `logo_path` LIKE '%gendarmer%';
UPDATE `convenio_banners` SET `title` = 'Gendarmería' WHERE `title` LIKE 'Gendarmer%';

-- Preferible: php artisan ictus:fix-encoding --seed
