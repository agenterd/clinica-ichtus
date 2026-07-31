-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 31-07-2026 a las 13:55:26
-- Versión del servidor: 10.6.27-MariaDB-cll-lve
-- Versión de PHP: 8.4.23

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `clinic29_plataforma_ictus`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `bot`
--

CREATE TABLE `bot` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `question` varchar(255) NOT NULL,
  `answer` text NOT NULL,
  `keywords` varchar(500) DEFAULT NULL,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `bot`
--

INSERT INTO `bot` (`id`, `question`, `answer`, `keywords`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, '¿Cómo agrego un profesional?', '1. En el menú lateral entra a **Profesionales**.\n2. Pulsa **Agregar profesional**.\n3. Completa nombre, cargo y especialidad.\n4. Sube la foto (webp o jpg) y define el orden si quieres que aparezca antes en inicio.\n5. Marca **Activo** y guarda.\n\nEl profesional se verá en la página Profesionales y en el carrusel de inicio si está activo.', 'profesional,profesionales,equipo,doctor,dentista,agregar,nuevo', 10, 1, '2026-07-31 01:41:11', '2026-07-31 02:53:39'),
(2, '¿Cómo edito los banners de inicio?', '1. Ve a **Inicio → Portada / Banners**.\n2. Ahí puedes crear, editar o eliminar slides.\n3. Sube la imagen recomendada en formato horizontal.\n4. Ajusta texto alterno y orden.\n5. Guarda y revisa el sitio público con **Ver sitio**.', 'banner,banners,portada,slider,inicio,carrusel,hero', 20, 1, '2026-07-31 01:41:11', '2026-07-31 02:53:39'),
(3, '¿Cómo agrego un testimonio?', '1. Entra a **Testimonios** en el menú.\n2. Clic en **Agregar testimonio**.\n3. Escribe autor, rol y el texto del testimonio.\n4. Sube foto opcional y estrellas (1-5).\n5. Activa **Destacar en inicio** si debe salir en la portada.', 'testimonio,testimonios,paciente,opinion,resena', 30, 1, '2026-07-31 01:41:11', '2026-07-31 02:53:39'),
(4, '¿Cómo cambio el menú del sitio?', '1. Ve a **Inicio → Menú**.\n2. Puedes reordenar arrastrando o editando cada ítem.\n3. Define etiqueta, URL o página interna y si se muestra.\n4. Guarda los cambios.\n\nLos enlaces se actualizan de inmediato en el sitio público.', 'menu,navegacion,enlaces,header,barra', 40, 1, '2026-07-31 01:41:11', '2026-07-31 02:53:39'),
(5, '¿Cómo configuro WhatsApp y datos de contacto?', '1. Abre **Configuración global**.\n2. Revisa teléfonos, WhatsApp Aconcagua, email y dirección.\n3. Guarda.\n\nEsos datos alimentan la barra superior, footer y botones del sitio.', 'whatsapp,telefono,contacto,configuracion,global,email', 50, 1, '2026-07-31 01:41:11', '2026-07-31 02:53:39'),
(6, '¿Cómo administro la cafetería Coffee Break?', '1. Entra a **Cafetería**.\n2. Edita horarios, textos y enlaces de Instagram.\n3. En galería puedes subir fotos del local.\n4. Guarda y revisa la página pública de cafetería.', 'cafeteria,coffee break,galeria,instagram,aconcagua', 60, 1, '2026-07-31 01:41:11', '2026-07-31 02:53:39'),
(7, '¿Cómo agrego un convenio?', '1. Ve a **Convenios → Logos**.\n2. Clic en agregar convenio.\n3. Sube el logo, nombre y descripción.\n4. Opcional: en **Banners slider** agrega banners promocionales de convenios.', 'convenio,convenios,logo,empresa,alianza', 70, 1, '2026-07-31 01:41:11', '2026-07-31 02:53:39'),
(8, '¿Cómo edito una página del sitio?', '1. Entra a **Páginas del sitio**.\n2. Elige la página (Inicio, Nosotros, Contacto, etc.).\n3. Edita título, meta descripción y bloques de contenido.\n4. Guarda y usa **Ver sitio** para comprobar.', 'pagina,paginas,contenido,texto,seo,meta', 80, 1, '2026-07-31 01:41:11', '2026-07-31 02:53:39');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cafeteria_gallery`
--

CREATE TABLE `cafeteria_gallery` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `link_url` varchar(255) DEFAULT NULL,
  `is_reel` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `cafeteria_gallery`
--

INSERT INTO `cafeteria_gallery` (`id`, `image_path`, `caption`, `link_url`, `is_reel`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(11, 'assets/img/cafeteria/instagram-reel-como-llegar.jpg', '¿Cómo llegar a nuestra cafetería? Aconcagua #291', 'https://www.instagram.com/p/C85KpuSh-25/', 1, 1, 1, '2026-07-29 08:12:10', '2026-07-29 08:12:10'),
(12, 'assets/img/cafeteria/galeria-clinica-ambiente.webp', 'Ambiente Clínica Ichtus — Coffee Break', 'https://www.instagram.com/coffebreak.ichtus', 0, 2, 1, '2026-07-29 08:12:10', '2026-07-29 08:12:10'),
(13, 'assets/img/cafeteria/galeria-atencion.webp', 'Atención cálida en sucursal Aconcagua', 'https://www.instagram.com/coffebreak.ichtus', 0, 3, 1, '2026-07-29 08:12:10', '2026-07-29 08:12:10');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cafeteria_settings`
--

CREATE TABLE `cafeteria_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(180) NOT NULL DEFAULT 'Coffee Break Ichtus',
  `intro` text DEFAULT NULL,
  `top_bar_kicker` varchar(120) DEFAULT NULL,
  `location_note` varchar(255) DEFAULT NULL,
  `logo_path` varchar(255) DEFAULT NULL,
  `instagram_url` varchar(255) DEFAULT NULL,
  `featured_instagram_url` varchar(255) DEFAULT NULL,
  `instagram_feed_embed_html` mediumtext DEFAULT NULL,
  `cta_label` varchar(120) DEFAULT NULL,
  `cta_url` varchar(255) DEFAULT NULL,
  `footer_banner_title` varchar(180) DEFAULT NULL,
  `footer_banner_text` text DEFAULT NULL,
  `footer_banner_button_label` varchar(120) DEFAULT NULL,
  `footer_banner_button_url` varchar(255) DEFAULT NULL,
  `footer_banner_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `cafeteria_settings`
--

INSERT INTO `cafeteria_settings` (`id`, `title`, `intro`, `top_bar_kicker`, `location_note`, `logo_path`, `instagram_url`, `featured_instagram_url`, `instagram_feed_embed_html`, `cta_label`, `cta_url`, `footer_banner_title`, `footer_banner_text`, `footer_banner_button_label`, `footer_banner_button_url`, `footer_banner_enabled`, `is_active`, `created_at`, `updated_at`) VALUES
(2, 'Coffee Break Ichtus', 'Un rincón acogedor en nuestra sucursal Aconcagua para tomar un café mientras esperas tu atención o simplemente disfrutar un momento de pausa.', 'Cafetería en Clínica Ichtus', 'Coffee Break · 2° piso, local 6', 'assets/img/cafeteria/logo.png', 'https://www.instagram.com/coffebreak.ichtus', 'https://www.instagram.com/p/C85KpuSh-25/', NULL, 'Síguenos en Instagram', 'https://www.instagram.com/coffebreak.ichtus', '¿Te apetece un café?', 'Visita Coffee Break Ichtus en Av. Aconcagua 291. Te esperamos con buen café y ambiente acogedor.', 'Conocer la cafetería', 'cafeteria.php', 1, 1, '2026-07-29 05:52:04', '2026-07-29 05:52:04');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `convenios`
--

CREATE TABLE `convenios` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `logo_path` varchar(255) NOT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `show_in_carousel` tinyint(1) NOT NULL DEFAULT 1,
  `show_in_grid` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `convenios`
--

INSERT INTO `convenios` (`id`, `name`, `logo_path`, `caption`, `show_in_carousel`, `show_in_grid`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Carabineros', 'assets/img/convenios/logos/carabineros.png', 'Carabineros', 1, 1, 1, 1, '2026-07-29 05:37:53', '2026-07-29 05:37:53'),
(2, 'Bomberos', 'assets/img/convenios/logos/bomberos.png', 'Bomberos', 1, 0, 2, 1, '2026-07-29 05:37:53', '2026-07-29 05:37:53'),
(3, 'Servicio de Bienestar', 'assets/img/convenios/logos/bienestar.png', 'Servicio de Bienestar', 1, 1, 3, 1, '2026-07-29 05:37:53', '2026-07-29 05:37:53'),
(4, 'Colegio de Profesores', 'assets/img/convenios/logos/colegio-de-profesores.png', 'Colegio de Profesores', 1, 0, 4, 1, '2026-07-29 05:37:53', '2026-07-29 05:37:53'),
(5, 'Gendarmería', 'assets/img/convenios/logos/gendarmeri-a.png', 'Gendarmería', 1, 0, 5, 1, '2026-07-29 05:37:53', '2026-07-29 05:37:53'),
(6, 'Corporación Municipal', 'assets/img/convenios/logos/corporacio-n.png', 'Corporación Municipal', 1, 1, 6, 1, '2026-07-29 05:37:53', '2026-07-29 05:37:53'),
(7, 'Hacienda Chicureo', 'assets/img/convenios/logos/hacienda-chicureo.png', 'Hacienda Chicureo', 1, 1, 7, 1, '2026-07-29 05:37:53', '2026-07-29 05:37:53'),
(8, 'Terracars', 'assets/img/convenios/logos/terracars.png', 'Terracars', 1, 1, 8, 1, '2026-07-29 05:37:53', '2026-07-29 05:37:53'),
(9, 'Socios Terracars', 'assets/img/convenios/logos/socios-terracars.png', 'Socios Terracars', 1, 1, 9, 1, '2026-07-29 05:37:53', '2026-07-29 05:37:53'),
(10, 'Corazón en Azul', 'assets/img/convenios/logos/corazo-n-azul.png', 'CorazÃ³n en Azul', 1, 1, 10, 1, '2026-07-29 05:37:53', '2026-07-29 05:37:53'),
(11, 'Cristianos', 'assets/img/convenios/logos/cristianos.png', 'Cristianos', 1, 1, 11, 1, '2026-07-29 05:37:53', '2026-07-29 05:37:53'),
(12, 'Agrupación Baile Adulto Mayor', 'assets/img/convenios/logos/adulto-mayor-agrupacion-de-baile-a-mayor.png', 'AgrupaciÃ³n Baile Adulto Mayor', 1, 1, 12, 1, '2026-07-29 05:37:53', '2026-07-29 05:37:53'),
(13, 'Alicia Castañeda', 'assets/img/convenios/logos/adulto-mayor-alicia-castan-eda.png', 'Alicia CastaÃ±eda', 1, 1, 13, 1, '2026-07-29 05:37:53', '2026-07-29 05:37:53'),
(14, 'Amigos de la Cueca', 'assets/img/convenios/logos/adulto-mayor-amigos-de-la-cueca.png', 'Amigos de la Cueca', 1, 1, 14, 1, '2026-07-29 05:37:53', '2026-07-29 05:37:53'),
(15, 'La Vida es un Tango', 'assets/img/convenios/logos/adulto-mayor-la-vida-es-un-tango.png', 'La Vida es un Tango', 1, 1, 15, 1, '2026-07-29 05:37:53', '2026-07-29 05:37:53'),
(16, 'Nuevo Milenio', 'assets/img/convenios/logos/adulto-mayor-nuevo-milenio.png', 'Nuevo Milenio', 1, 1, 16, 1, '2026-07-29 05:37:53', '2026-07-29 05:37:53'),
(17, 'Terracars (convenio 2)', 'assets/img/convenios/logos/terracars-1.png', 'Terracars', 1, 1, 17, 1, '2026-07-29 05:37:53', '2026-07-29 05:37:53');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `convenio_banners`
--

CREATE TABLE `convenio_banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `image_path` varchar(255) NOT NULL,
  `image_path_2x` varchar(255) DEFAULT NULL,
  `alt` varchar(255) DEFAULT NULL,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `convenio_banners`
--

INSERT INTO `convenio_banners` (`id`, `title`, `image_path`, `image_path_2x`, `alt`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Gendarmería', 'assets/img/convenios/banners/gendarmeria.webp', 'assets/img/convenios/banners/gendarmeria@2x.webp', NULL, 1, 1, '2026-07-29 05:37:53', '2026-07-29 05:37:53'),
(2, 'Adultos Mayores', 'assets/img/convenios/banners/adultos-mayores.webp', 'assets/img/convenios/banners/adultos-mayores@2x.webp', NULL, 2, 1, '2026-07-29 05:37:53', '2026-07-29 05:37:53'),
(3, 'Bomberos', 'assets/img/convenios/banners/bomberos.webp', 'assets/img/convenios/banners/bomberos@2x.webp', NULL, 3, 1, '2026-07-29 05:37:53', '2026-07-29 05:37:53'),
(4, 'Colegio de Profesores', 'assets/img/convenios/banners/colegio-profesores.webp', 'assets/img/convenios/banners/colegio-profesores@2x.webp', NULL, 4, 1, '2026-07-29 05:37:53', '2026-07-29 05:37:53');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `hero_slides`
--

CREATE TABLE `hero_slides` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `page_slug` varchar(50) NOT NULL DEFAULT 'index',
  `image_path` varchar(255) NOT NULL,
  `alt` varchar(255) DEFAULT NULL,
  `link_url` varchar(255) DEFAULT NULL,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `hero_slides`
--

INSERT INTO `hero_slides` (`id`, `page_slug`, `image_path`, `alt`, `link_url`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'index', 'assets/img/banner1.webp', 'Clínica Ichtus — Sentirse Bien', NULL, 1, 1, '2026-07-29 05:37:53', '2026-07-29 05:37:53'),
(2, 'index', 'assets/img/banner2.webp', 'Clínica Ichtus — Sentirse Bien', NULL, 2, 1, '2026-07-29 05:37:53', '2026-07-29 05:37:53'),
(3, 'index', 'assets/img/banner3.webp', 'Clínica Ichtus — Sentirse Bien', NULL, 3, 1, '2026-07-29 05:37:53', '2026-07-29 05:37:53');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `menu_items`
--

CREATE TABLE `menu_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `label` varchar(255) NOT NULL,
  `url` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `location` varchar(30) NOT NULL DEFAULT 'main',
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `is_visible` tinyint(1) NOT NULL DEFAULT 1,
  `is_system` tinyint(1) NOT NULL DEFAULT 0,
  `opens_new_tab` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `menu_items`
--

INSERT INTO `menu_items` (`id`, `parent_id`, `label`, `url`, `icon`, `location`, `sort_order`, `is_visible`, `is_system`, `opens_new_tab`, `created_at`, `updated_at`) VALUES
(1, NULL, 'INICIO', 'index.php', NULL, 'main', 1, 1, 1, 0, '2026-07-29 05:37:53', '2026-07-30 02:50:29'),
(2, NULL, 'NUESTRA CLÍNICA', 'nuestra-clinica.php', NULL, 'main', 2, 1, 1, 0, '2026-07-29 05:37:53', '2026-07-30 02:50:29'),
(3, NULL, 'ESPECIALIDADES', 'especialidades.php', NULL, 'main', 3, 1, 1, 0, '2026-07-29 05:37:53', '2026-07-30 02:50:29'),
(4, NULL, 'PLANES', 'planes.php', NULL, 'main', 4, 1, 1, 0, '2026-07-29 05:37:53', '2026-07-30 02:50:29'),
(5, NULL, 'CONVENIOS', 'convenios.php', NULL, 'main', 5, 1, 1, 0, '2026-07-29 05:37:53', '2026-07-30 02:50:29'),
(6, NULL, 'CONTACTO', 'contacto.php', NULL, 'main', 6, 1, 1, 0, '2026-07-29 05:37:53', '2026-07-30 02:50:29'),
(7, 2, 'Profesionales', 'profesionales.php', NULL, 'sub', 1, 1, 0, 0, '2026-07-29 05:37:53', '2026-07-29 05:37:53'),
(8, 2, 'Testimonios', 'testimonios.php', NULL, 'sub', 2, 1, 0, 0, '2026-07-29 05:37:53', '2026-07-29 05:37:53'),
(9, NULL, 'CAFETERÍA', 'cafeteria.php', NULL, 'main', 7, 1, 0, 0, '2026-07-29 05:38:13', '2026-07-30 02:50:29');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2026_07_24_080000_create_specialty_areas_table', 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pages`
--

CREATE TABLE `pages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `slug` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` varchar(255) DEFAULT NULL,
  `template` varchar(50) NOT NULL DEFAULT 'default',
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `settings` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`settings`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pages`
--

INSERT INTO `pages` (`id`, `slug`, `title`, `meta_title`, `meta_description`, `meta_keywords`, `template`, `is_published`, `sort_order`, `settings`, `created_at`, `updated_at`) VALUES
(1, 'index', 'Inicio', 'Clínica Ichtus Colina | Dental y Médica — Sentirse Bien', 'Clínica Ichtus en Colina: odontología, ortodoncia, medicina general, pediatría y más.', NULL, 'home', 1, 1, NULL, '2026-07-29 05:37:53', '2026-07-29 05:37:53'),
(2, 'convenios', 'Convenios', 'Convenios | Clínica Ichtus Colina', 'Convenios y beneficios preferenciales en Clínica Ichtus.', NULL, 'convenios', 1, 5, NULL, '2026-07-29 05:37:53', '2026-07-29 05:37:53');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `page_sections`
--

CREATE TABLE `page_sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `page_id` bigint(20) UNSIGNED NOT NULL,
  `section_key` varchar(255) NOT NULL,
  `section_type` varchar(50) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `content` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`content`)),
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `page_sections`
--

INSERT INTO `page_sections` (`id`, `page_id`, `section_key`, `section_type`, `title`, `content`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'about', 'contenido', 'Quiénes Somos', '{\"body\": \"Clínica Ichtus nace con el propósito de entregar atención dental y médica integral en Colina. Somos un equipo de profesionales comprometidos con la salud y el bienestar de nuestros pacientes y sus familias, en un ambiente moderno, acogedor y de confianza.\", \"mission\": \"Avanzar y crecer juntos de forma continua. Además, queremos atenderte como tú y tu familia lo merecen.\", \"vision\": \"Consolidarnos como el mejor referente de atención dental y médica para nuestros pacientes.\", \"subtitle\": \"Sentirse Bien\"}', 1, 1, '2026-07-29 05:37:53', '2026-07-29 05:37:53');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `plans`
--

CREATE TABLE `plans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `slug` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `badge` varchar(255) DEFAULT NULL,
  `doctor_name` varchar(255) DEFAULT NULL,
  `price_label` varchar(255) DEFAULT NULL,
  `price_amount` varchar(255) DEFAULT NULL,
  `includes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`includes`)),
  `image_path` varchar(255) DEFAULT NULL,
  `flow_plan_id` varchar(255) DEFAULT NULL,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `professionals`
--

CREATE TABLE `professionals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `area` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `role` varchar(255) DEFAULT NULL,
  `specialty` varchar(255) DEFAULT NULL,
  `rut` varchar(20) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `show_on_home` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `professionals`
--

INSERT INTO `professionals` (`id`, `area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES
(39, 'ADMINISTRACION', 'Catherine Fuentes', 'Directora Técnica', 'Directora Técnica', NULL, 'catherine-fuentes', 'assets/img/profesionales/catherine-fuentes-camano.webp', 1, 1, 1, '2026-07-29 05:38:26', '2026-07-29 23:53:29'),
(40, 'ADMINISTRACION', 'Carlos Maureira', 'Administrador', 'Administrador', NULL, 'carlos-maureira', 'assets/img/profesionales/carlos-maureira.webp', 2, 1, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(41, 'AREA MEDICINA', 'Lianet Perez Esquivel', 'Médico / Neuróloga', 'Médico / Neuróloga', '28673654-8', 'lianet-perez-esquivel', 'assets/img/profesionales/captura-de-pantalla-2026-07-30-a-las-43957-pm-1785444145.png', 3, 1, 1, '2026-07-29 05:38:26', '2026-07-31 00:42:25'),
(42, 'AREA MEDICINA', 'Gerardo Jaeschke Ubiergo', 'Ginecólogo', 'Ginecólogo', '16367528-5', 'gerardo-jaeschke-ubiergo', 'assets/img/profesionales/gerardo-jaeschke-ubiergo.webp', 4, 1, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(43, 'AREA MEDICINA', 'Ariel Carrera Abreu', 'Cirugía Gástrica / Bariátrica', 'Cirugía Gástrica / Bariátrica', '25249911-3', 'ariel-carrera-abreu', 'assets/img/profesionales/ariel-carrera-abreu.webp', 5, 1, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(44, 'AREA MEDICINA', 'Katherine Silva Valverde', 'Fonoaudióloga', 'Fonoaudióloga', '20127981-K', 'katherine-silva-valverde', 'assets/img/profesionales/katherine-silva-valverde.webp', 6, 1, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(45, 'AREA MEDICINA', 'Paz Silva Bahamondes', 'Matrona', 'Matrona', '19756010-K', 'paz-silva-bahamondes', 'assets/img/profesionales/captura-de-pantalla-2026-07-30-a-las-44331-pm-1785444228.png', 7, 1, 1, '2026-07-29 05:38:26', '2026-07-31 00:43:48'),
(46, 'AREA MEDICINA', 'Fabiola Sáez Valdés', 'Matrona', 'Matrona', '20673165-6', 'fabiola-saez-valdes', 'assets/img/profesionales/captura-de-pantalla-2026-07-30-a-las-44052-pm-1785444172.png', 8, 1, 1, '2026-07-29 05:38:26', '2026-07-31 00:42:52'),
(47, 'AREA MEDICINA', 'Valentina Castro Aguiló', 'Matrona', 'Matrona', '18949609-5', 'valentina-castro-aguilo', 'assets/img/profesionales/captura-de-pantalla-2026-07-30-a-las-43855-pm-1785444182.png', 9, 1, 1, '2026-07-29 05:38:26', '2026-07-31 00:43:02'),
(48, 'AREA MEDICINA', 'Stephanie Garrido González', 'Nutricionista', 'Nutricionista', '18841147-9', 'stephanie-garrido-gonzalez', 'assets/img/profesionales/stephanie-garrido-gonzalez.webp', 10, 1, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(49, 'AREA MEDICINA', 'Emilio Figueroa Mejías', 'Kinesiólogo', 'Kinesiólogo', '17024495-8', 'emilio-figueroa-mejias', 'assets/img/profesionales/emilio-figueroa-mejias.webp', 11, 1, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(50, 'AREA MEDICINA', 'Angela Saravia González', 'Kinesióloga', 'Kinesióloga', '20634667-1', 'angela-saravia-gonzales', 'assets/img/profesionales/angela-saravia-gonzales.webp', 12, 1, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(51, 'AREA MEDICINA', 'Javier Arredondo Valdivia', 'Psicólogo', 'Psicólogo', '12484084-8', 'javier-arredondo-valdivia', 'assets/img/profesionales/javier-arredondo-valdivia.webp', 13, 1, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(52, 'AREA MEDICINA', 'Alejandro Campos Briones', 'Psicólogo', 'Psicólogo', '16372526-6', 'alejandro-campos-briones', 'assets/img/profesionales/alejandro-campos-briones.webp', 14, 1, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(53, 'AREA DENTAL', 'Jose Mora Arce', 'Ortodoncia', 'Ortodoncia', '17133921-9', 'jose-mora-arce', 'assets/img/profesionales/jose-mora-arce.webp', 15, 1, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(54, 'AREA DENTAL', 'Felipe Berrios Riquelme', 'Ortodoncia', 'Ortodoncia', '17518019-2', 'felipe-berrios-riquelme', 'assets/img/profesionales/felipe-berrios-riquelme.webp', 16, 0, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(55, 'AREA DENTAL', 'Adriana Carrillo Angarita', 'Ortodoncia', 'Ortodoncia', '14679234-0', 'adriana-carrillo-angarita', 'assets/img/profesionales/adriana-carrillo-angarita.webp', 17, 0, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(56, 'AREA DENTAL', 'Muriel Rivas Sanchez', 'Ortodoncia', 'Ortodoncia', '13026443-3', 'muriel-rivas-sanchez', 'assets/img/profesionales/muriel-rivas-sanchez.webp', 18, 0, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(57, 'AREA DENTAL', 'Andrei Morgado Ibar', 'Ortodoncia', 'Ortodoncia', '17915259-2', 'andrei-morgado-ibar', 'assets/img/profesionales/andrei-morgado-ibar.webp', 19, 0, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(58, 'AREA DENTAL', 'Javier Montecinos Nuñez', 'Periodoncista / Implante', 'Periodoncista / Implante', '15725530-4', 'javier-montecinos-nunez', 'assets/img/profesionales/javier-montecinos-nunez.webp', 20, 0, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(59, 'AREA DENTAL', 'Constanza Zuloaga Rojas', 'Endodoncista', 'Endodoncista', '16009439-7', 'constanza-zuloaga-rojas', 'assets/img/profesionales/constanza-zuloaga-rojas.webp', 21, 0, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(60, 'AREA DENTAL', 'Patricio Celedón Olivera', 'Cirujano Maxilofacial / Implantólogo', 'Cirujano Maxilofacial / Implantes', '16940710-K', 'patricio-celedon-olivera', 'assets/img/profesionales/patricio-celedon-olivera.webp', 22, 0, 1, '2026-07-29 05:38:26', '2026-07-30 01:59:36'),
(61, 'AREA DENTAL', 'Maria Cardenas Camus', 'Odontopediatra', 'Odontopediatra', '10248362-6', 'maria-cardenas-camus', 'assets/img/profesionales/captura-de-pantalla-2026-07-30-a-las-45804-pm-1785445107.png', 23, 0, 1, '2026-07-29 05:38:26', '2026-07-31 00:58:27'),
(62, 'AREA DENTAL', 'Josefina Acevedo Rada', 'Odontopediatra', 'Odontopediatra', '19245783-1', 'josefina-acevedo-rada', 'assets/img/profesionales/captura-de-pantalla-2026-07-30-a-las-43832-pm-1785444082.png', 24, 0, 1, '2026-07-29 05:38:26', '2026-07-31 00:41:22'),
(63, 'AREA DENTAL', 'Sebastian Araneda Vergara', 'Dentista General', 'Dentista General', '19361955-K', 'sebastian-araneda-vergara', 'assets/img/profesionales/sebastian-araneda-vergara.webp', 25, 0, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(64, 'AREA DENTAL', 'Piera Barrera Chapa', 'Dentista General / Estética Facial', 'Dentista General / Estética Facial', '18862635-1', 'piera-barrera-chapa', 'assets/img/profesionales/captura-de-pantalla-2026-07-30-a-las-43909-pm-1785444117.png', 26, 0, 1, '2026-07-29 05:38:26', '2026-07-31 00:41:57'),
(65, 'AREA DENTAL', 'Camila Olmos Jimenez', 'Dentista General', 'Dentista General', '20352402-1', 'camila-olmos-jimenez', 'assets/img/profesionales/captura-de-pantalla-2026-07-30-a-las-45700-pm-1785445073.png', 27, 0, 1, '2026-07-29 05:38:26', '2026-07-31 00:57:53'),
(66, 'AREA DENTAL', 'Camila Navea Castro', 'Dentista General', 'Dentista General', '19959899-6', 'camila-navea-castro', 'assets/img/profesionales/camila-navea-castro.webp', 28, 0, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(67, 'AREA DENTAL', 'Hector Torres Orellana', 'Dentista General', 'Dentista General', '17859061-8', 'hector-torres-orellana', 'assets/img/profesionales/hector-torres-orellana.webp', 29, 0, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(68, 'AREA DENTAL', 'Catherine Fuentes Caamaño', 'Dentista General / Rehabilitación / Ortodoncia Interceptiva', 'Dentista General / Rehabilitación / Ortodoncia Interceptiva', '17728302-9', 'catherine-fuentes-camano', 'assets/img/profesionales/catherine-fuentes-camano.webp', 30, 0, 1, '2026-07-29 05:38:26', '2026-07-29 23:53:29'),
(69, 'AREA DENTAL', 'Liz Ordoñez Palomino', 'Dentista General', 'Dentista General', '21689085-K', 'liz-ordonez-palomino', 'assets/img/profesionales/liz-ordonez-palomino.webp', 31, 0, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(70, 'AREA DENTAL', 'Pablo Rojas Diaz', 'Dentista General / Endodoncia', 'Dentista General / Endodoncia', '18229465-9', 'pablo-rojas-diaz', 'assets/img/profesionales/pablo-rojas-diaz.webp', 32, 0, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(71, 'RECEPCION', 'Miguel Fuentes', 'Supervisor', 'Supervisor', '20473390-2', 'miguel-fuentes', 'assets/img/profesionales/miguel-fuentes.webp', 33, 0, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(72, 'RECEPCION', 'Elena Allendes', 'Recepción', 'Recepción', '20330068-9', 'elena-allendes', 'assets/img/profesionales/captura-de-pantalla-2026-07-30-a-las-45812-pm-1785445117.png', 34, 0, 1, '2026-07-29 05:38:26', '2026-07-31 00:58:37'),
(73, 'RECEPCION', 'Elkis Moreno', 'Recepción', 'Recepción', '28842002-5', 'elkis-moreno', 'assets/img/profesionales/elkis-moreno.webp', 35, 0, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(74, 'RECEPCION', 'Madelaine Barrera', 'Recepción', 'Recepción', '17070041-4', 'madelaine-barrera', 'assets/img/profesionales/madelaine-barrera.webp', 36, 0, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(75, 'RECEPCION', 'Camilo Morales', 'Recepción', 'Recepción', '16257718-2', 'camilo-morales', 'assets/img/profesionales/camilo-morales.webp', 37, 0, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(76, 'RECEPCION', 'Javiera Leiva', 'Recepción', 'Recepción', '21138163-9', 'javiera-leiva', 'assets/img/profesionales/javiera-leiva.webp', 38, 0, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('HJZX7FQvwLkmyMkc0PLuZ9oWo2cqrFXXjtuTuJR7', NULL, '57.141.0.50', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-externalagent/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaXFFTVZPVHVwU2pBME1lVFh1SXdtOU9uNVdmalVzUXo5bFpma09RViI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHBzOi8vd3d3LmludmVyc2lvbmN5Yy5jbC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1785475538),
('tdyOaBRVOSXHXve39AmyzErDgxGIivZkBIzOtgSc', NULL, '207.46.13.107', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; bingbot/2.0; +http://www.bing.com/bingbot.htm) Chrome/116.0.1938.76 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiS2s3RmRhSjdMaGVwN1ZhdkxZTXYySENIalFTOTNIeDZZQWtJZWlHUiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHBzOi8vY2xpbmljYWljaHR1cy5jbC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1785494651),
('vwX3KvvQeJUPSa0md9Sox70srQ3BqHArTYlNltUU', NULL, '190.114.37.131', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSjBPcW5rVWtuSVhkZXhQbkk4a0FFZ05jS2IybnIwSjRJRWpIT1paMiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHBzOi8vY2xpbmljYWljaHR1cy5jbC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1785467136);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `site_settings`
--

CREATE TABLE `site_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`value`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `site_settings`
--

INSERT INTO `site_settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES
(1, 'global', '{\"site_name\": \"Clínica Ichtus\", \"site_url\": \"https://www.clinicaichtus.cl\", \"email\": \"contacto@clinicaichtus.cl\", \"booking_url\": \"https://ff.healthatom.io/gHGMm0\", \"hours\": \"Lunes a Viernes 08:30 - 20:30 · Sábado 09:00 - 18:00\", \"facebook\": \"https://www.facebook.com/clinica.ichtus/\", \"instagram\": \"https://www.instagram.com/clinica_ichtus/\", \"youtube\": \"https://www.youtube.com/@clinicaichtus\", \"whatsapp_float\": \"56983749487\", \"phone_casa_matriz\": \"+56 9 8374 9487\", \"phone_aconcagua\": \"+56 9 3400 5411\", \"address_casa_matriz\": \"Pasaje Doce 902, Ignacio Carrera Pinto, Colina, Región Metropolitana\", \"address_aconcagua\": \"Av. Aconcagua 291, 2° Piso, Local 6, Colina\", \"map_embed_casa_matriz\": \"https://maps.google.com/maps?q=Pasaje+Doce+902+Ignacio+Carrera+Pinto+Colina+Chile&hl=es&z=18&output=embed\", \"map_embed_aconcagua\": \"https://maps.google.com/maps?q=Avenida+Aconcagua+291+Local+6+Colina+Chile&hl=es&z=18&output=embed\", \"og_image\": \"assets/img/logo/logo.png\"}', '2026-07-29 05:37:53', '2026-07-29 05:37:53');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `specialty_areas`
--

CREATE TABLE `specialty_areas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `slug` varchar(40) NOT NULL,
  `title` varchar(120) NOT NULL,
  `hub_summary` text DEFAULT NULL,
  `lead` text DEFAULT NULL,
  `isotipo_path` varchar(255) DEFAULT NULL,
  `page_url` varchar(120) DEFAULT NULL,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `specialty_areas`
--

INSERT INTO `specialty_areas` (`id`, `slug`, `title`, `hub_summary`, `lead`, `isotipo_path`, `page_url`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'dental', 'Área Dental', 'Odontología General, Ortodoncia, Endodoncia, Implantes, Periodoncia, Estética Facial, Ortodoncia Interceptiva y Radiografías periapicales y panorámicas.', 'Diagnóstico, prevención y tratamiento de enfermedades bucales con tecnología de punta en Colina.', 'assets/img/isotipo-dental.webp', 'especialidades-dental.php', 1, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(2, 'medicina', 'Área Médica', 'Medicina General, Cirugía Gástrica, Kinesiología, Fonoaudiología, Psicología, Neurología, Traumatología, Toma de Exámenes, Ecografías y más.', 'Atención primaria y especialidades médicas para adultos y niños, con chequeos preventivos y seguimiento integral.', 'assets/img/isotipo-medicina.webp', 'especialidades-medicina.php', 2, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `specialty_topics`
--

CREATE TABLE `specialty_topics` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `specialty_area_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(180) NOT NULL,
  `anchor_id` varchar(80) NOT NULL,
  `excerpt` text DEFAULT NULL,
  `body_html` longtext DEFAULT NULL,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `specialty_topics`
--

INSERT INTO `specialty_topics` (`id`, `specialty_area_id`, `title`, `anchor_id`, `excerpt`, `body_html`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(20, 1, 'Odontología General', 'esp-odonto-general', 'Diagnóstico, prevención y tratamiento de enfermedades bucales comunes.', '<p>Diagnóstico, prevención y tratamiento de enfermedades bucales comunes (caries, gingivitis, limpiezas dentales, etc.).</p><ul class=\"specialty-list\"><li>Urgencias</li><li>Endodoncia</li><li>Limpiezas</li><li>Blanqueamiento</li><li>Prótesis fija y removible</li></ul>', 1, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(21, 1, 'Ortodoncia', 'esp-ortodoncia', 'Corrección de malposiciones dentarias y anomalías en la mordida.', '<p><strong>Correctiva e interceptiva.</strong> Corrección de malposiciones dentarias y anomalías en la mordida mediante el uso de brackets, alineadores, aparatos fijos y removibles.</p>', 2, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(22, 1, 'Endodoncia', 'esp-endodoncia', 'Tratamiento de conductos para conservar el diente.', '<p>La endodoncia trata las enfermedades que afectan la pulpa dentaria. Se elimina la pulpa dañada o infectada y luego se sella el diente.</p>', 3, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(23, 1, 'Implantes', 'esp-implantes', 'Reemplazo de dientes perdidos con implantes dentales.', '<p>Colocación de implantes dentales para reemplazar dientes perdidos, devolviendo estética y función masticatoria.</p>', 4, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(24, 1, 'Periodoncia', 'esp-periodoncia', 'Cuidado de encías y tejidos de soporte dental.', '<p>Prevención, diagnóstico y tratamiento de gingivitis y periodontitis.</p>', 5, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(25, 1, 'Estética Facial', 'esp-estetica-facial', 'Tratamientos no quirúrgicos para mejorar la apariencia del rostro.', '<p>Tratamientos no quirúrgicos para mejorar la apariencia del rostro y embellecer la piel.</p>', 6, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(26, 1, 'Ortodoncia Interceptiva', 'esp-ortodoncia-interceptiva', 'Corrección temprana en pacientes en crecimiento.', '<p>Detecta y corrige a tiempo alteraciones en el desarrollo dentario y maxilar en pacientes en crecimiento.</p>', 7, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(27, 1, 'Rayos (Periapicales y Panorámicas)', 'esp-rayos', 'Radiografías dentales para diagnóstico y planificación.', '<p>Estudios radiográficos periapicales y panorámicos fundamentales para el diagnóstico integral de la salud bucal.</p>', 8, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(28, 2, 'Medicina General', 'esp-medicina-general', 'Atención primaria para adultos y niños.', '<p><strong>Atención primaria:</strong> evaluación y tratamiento para adultos y niños, chequeos preventivos y seguimiento de condiciones crónicas.</p>', 1, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(29, 2, 'Cirugía Gástrica', 'esp-cirugia-gastrica', 'Trastornos digestivos y cirugía bariátrica.', '<p>Evaluación y diagnóstico de trastornos digestivos y enfermedades hepáticas y pancreáticas.</p>', 2, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(30, 2, 'Kinesiología', 'esp-kinesiologia', 'Rehabilitación física y funcional.', '<p>Rehabilitación para lesiones musculoesqueléticas o neurológicas, manejo del dolor crónico y recuperación postoperatoria.</p>', 3, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(31, 2, 'Fonoaudiología', 'esp-fonoaudiologia', 'Habla, lenguaje, audición y voz.', '<p>Evaluación y tratamiento del habla, lenguaje, audición, voz y deglución.</p>', 4, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(32, 2, 'Psicología', 'esp-psicologia', 'Apoyo en salud mental.', '<p>Apoyo en salud mental: ansiedad, depresión, estrés y acompañamiento emocional.</p>', 5, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(33, 2, 'Neurología', 'esp-neurologia', 'Enfermedades del sistema nervioso.', '<p>Diagnóstico y tratamiento de enfermedades que afectan al sistema nervioso.</p>', 6, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(34, 2, 'Traumatología', 'esp-traumatologia', 'Lesiones del sistema musculoesquelético.', '<p>Diagnóstico y tratamiento de lesiones y enfermedades del sistema musculoesquelético.</p>', 7, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(35, 2, 'Toma de Exámenes', 'esp-examenes', 'Muestras para análisis de laboratorio.', '<p>Recolección de muestras biológicas para análisis de laboratorio.</p>', 8, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(36, 2, 'Ecografías', 'esp-ecografias', 'Estudios por imagen con ultrasonido.', '<p>Estudios por imagen con ultrasonido para evaluar órganos y tejidos internos.</p>', 9, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(37, 2, 'Ginecología y Obstetricia', 'esp-gine-obstetricia', 'Salud femenina y embarazo.', '<p>Atención integral a la salud femenina, controles ginecológicos y seguimiento del embarazo.</p>', 10, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(38, 2, 'Nutrición', 'esp-nutricion', 'Evaluación y planificación nutricional.', '<p>Evaluación nutricional personalizada y educación alimentaria.</p>', 11, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `specialty_youtube_videos`
--

CREATE TABLE `specialty_youtube_videos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `specialty_topic_id` bigint(20) UNSIGNED DEFAULT NULL,
  `professional_id` bigint(20) UNSIGNED DEFAULT NULL,
  `youtube_id` varchar(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `specialty_youtube_videos`
--

INSERT INTO `specialty_youtube_videos` (`id`, `specialty_topic_id`, `professional_id`, `youtube_id`, `title`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(20, 37, 45, 'wek1JbvjkIA', 'Matrona Paz', 1, 1, '2026-07-29 05:38:45', '2026-07-29 05:38:45'),
(21, 20, NULL, 'NkSCqJi761s', 'Oxido Nitroso HGS', 2, 1, '2026-07-29 05:38:45', '2026-07-29 05:38:45'),
(22, 21, 53, 'Hs2y16zGxHY', 'Dientes Alineados por Dr Mora', 3, 1, '2026-07-29 05:38:45', '2026-07-29 05:38:45'),
(23, 25, 68, 'Q9P3CWoio3s', 'Dra Catherine, Diseños de Sonrisa', 4, 1, '2026-07-29 05:38:45', '2026-07-29 05:38:45'),
(24, 25, 68, 'gAKYAzVxHwY', 'Dra Catherine Fuentes, Diseños de Sonrisa', 5, 1, '2026-07-29 05:38:45', '2026-07-29 05:38:45'),
(25, 25, 68, 'BUrUN-dDEFo', 'Dra Catherine, Carillas.', 6, 1, '2026-07-29 05:38:45', '2026-07-29 05:38:45'),
(26, 20, NULL, 'lGc6w1AR4w4', 'Dra Paulina Delgado, Blanqueamiento.', 7, 1, '2026-07-29 05:38:45', '2026-07-29 05:38:45'),
(27, 29, 43, 'yl0o8JrmTVc', 'Dr Ariel Carrera, Cirugía Bariatrica.', 8, 1, '2026-07-29 05:38:45', '2026-07-29 05:38:45'),
(28, 20, 62, 'MrUEthT31yw', 'Dra Josefina Acevedo, Odontopediatría', 9, 1, '2026-07-29 05:38:45', '2026-07-29 05:38:45'),
(29, 35, NULL, 'c0O6LOSGb54', 'Toma de Examenes', 10, 1, '2026-07-29 05:38:45', '2026-07-29 05:38:45'),
(30, 36, 47, 'jZ3m-zmb8ds', 'Matrona Valentina Castro, Ecografías.', 11, 1, '2026-07-29 05:38:45', '2026-07-29 05:38:45'),
(31, 25, 64, 'Te_aZOoavHM', 'Dra Piera Barrera, Estetica Facial', 12, 1, '2026-07-29 05:38:45', '2026-07-29 05:38:45'),
(32, 34, NULL, 'jK0JVp-N-a8', 'Dr Antonio Zaragozi, Traumatología.', 13, 1, '2026-07-29 05:38:45', '2026-07-29 05:38:45'),
(33, 20, 68, 'mkVB7MXCJR4', 'Dra Catherine Fuentes, Limpieza con Oxido Nitroso.', 14, 1, '2026-07-29 05:38:45', '2026-07-29 05:38:45'),
(34, 21, 57, 'W_x_g8Upy-Q', 'Dr Andrei Morgado, Ortodoncia.', 15, 1, '2026-07-29 05:38:45', '2026-07-29 05:38:45'),
(35, 21, 53, 'CS65ldwdoC8', 'Dr Jose Mora, Ortodoncia.', 16, 1, '2026-07-29 05:38:45', '2026-07-29 05:38:45'),
(36, 33, 41, 'eTzjv9heQbA', 'Dra Lianet, Neurología.', 17, 1, '2026-07-29 05:38:45', '2026-07-29 05:38:45'),
(37, 37, 46, 'kMH3FoKK4PE', 'IFU Intimo Matrona Fabiola', 18, 1, '2026-07-29 05:38:45', '2026-07-29 05:38:45'),
(38, 37, 46, 'Zc_yNS8_FB4', 'Fabioa Saez Matrona', 19, 1, '2026-07-29 05:38:45', '2026-07-29 05:38:45');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `testimonials`
--

CREATE TABLE `testimonials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `slug` varchar(120) DEFAULT NULL,
  `author` varchar(255) NOT NULL,
  `role` varchar(255) DEFAULT NULL,
  `quote` text NOT NULL,
  `stars` tinyint(3) UNSIGNED NOT NULL DEFAULT 5,
  `photo_path` varchar(255) DEFAULT NULL,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `testimonials`
--

INSERT INTO `testimonials` (`id`, `slug`, `author`, `role`, `quote`, `stars`, `photo_path`, `sort_order`, `is_featured`, `is_active`, `created_at`, `updated_at`) VALUES
(6, 'angela-salinas', 'Angela Salinas', 'Paciente dental', 'Son muy profesionales al momento de sus procesos, aparte de amables y preocupados de que quede conforme con el trabajo que ellos dan. Los recomiendo.', 5, 'assets/img/testimonial-angela-salinas.webp', 1, 1, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(7, 'carlos-vega', 'Carlos Vega', 'Paciente', 'Excelente atención, desde la recepción hasta el tratamiento. Clínica Ichtus es sin duda la mejor opción en Colina.', 5, 'assets/img/testimonial-carlos-vega.webp', 2, 1, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(8, 'maria-gonzalez', 'María González', 'Paciente ortodoncia', 'Me hicieron sentir muy cómoda durante mi tratamiento de ortodoncia. El equipo es cercano y explica cada paso con paciencia.', 5, 'assets/img/testimonial-maria-gonzalez.webp', 3, 1, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(9, 'patricia-ruiz', 'Patricia Ruiz', 'Paciente pediatría', 'Llevé a mi hija a odontopediatría y la experiencia fue excelente. Profesionales, amables y muy buenos con los niños.', 5, 'assets/img/testimonial-patricia-ruiz.webp', 4, 1, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26'),
(10, 'rodrigo-munoz', 'Rodrigo Muñoz', 'Paciente medicina general', 'Atención médica rápida y resolutiva. Pude agendar hora sin complicaciones y me entregaron el diagnóstico claro el mismo día.', 5, 'assets/img/testimonial-rodrigo-munoz.webp', 5, 1, 1, '2026-07-29 05:38:26', '2026-07-29 05:38:26');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'admin',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrador Ichtus', 'contacto@clinicaichtus.cl', 'admin', NULL, '$2y$12$xY/ggZEIjw1Aw43cyOtrjedAnSW2vAzpd7yPVxVevqYIeLv48MnnG', '1H174lQyIcbKblBJib4j2rHhYMCJjaVl89lzisMVqREmqzRN1GOYU3XlprgE', '2026-07-29 05:37:53', '2026-07-30 01:59:04');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `commerce_order` varchar(64) NOT NULL,
  `flow_plan_id` varchar(80) NOT NULL,
  `plan_label` varchar(255) NOT NULL,
  `amount_clp` int(10) UNSIGNED NOT NULL,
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
  `flow_payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`flow_payload`)),
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `bot`
--
ALTER TABLE `bot`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `bot_question_unique` (`question`);

--
-- Indices de la tabla `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indices de la tabla `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indices de la tabla `cafeteria_gallery`
--
ALTER TABLE `cafeteria_gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `cafeteria_settings`
--
ALTER TABLE `cafeteria_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `convenios`
--
ALTER TABLE `convenios`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `convenio_banners`
--
ALTER TABLE `convenio_banners`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `hero_slides`
--
ALTER TABLE `hero_slides`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `menu_items_parent_id_foreign` (`parent_id`);

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pages_slug_unique` (`slug`);

--
-- Indices de la tabla `page_sections`
--
ALTER TABLE `page_sections`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `page_sections_page_id_section_key_unique` (`page_id`,`section_key`);

--
-- Indices de la tabla `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indices de la tabla `plans`
--
ALTER TABLE `plans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `plans_slug_unique` (`slug`);

--
-- Indices de la tabla `professionals`
--
ALTER TABLE `professionals`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `professionals_slug_unique` (`slug`);

--
-- Indices de la tabla `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indices de la tabla `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `site_settings_key_unique` (`key`);

--
-- Indices de la tabla `specialty_areas`
--
ALTER TABLE `specialty_areas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `specialty_areas_slug_unique` (`slug`);

--
-- Indices de la tabla `specialty_topics`
--
ALTER TABLE `specialty_topics`
  ADD PRIMARY KEY (`id`),
  ADD KEY `specialty_topics_specialty_area_id_foreign` (`specialty_area_id`);

--
-- Indices de la tabla `specialty_youtube_videos`
--
ALTER TABLE `specialty_youtube_videos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `specialty_youtube_videos_youtube_id_unique` (`youtube_id`),
  ADD KEY `specialty_youtube_videos_specialty_topic_id_foreign` (`specialty_topic_id`),
  ADD KEY `specialty_youtube_videos_professional_id_foreign` (`professional_id`);

--
-- Indices de la tabla `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `testimonials_slug_unique` (`slug`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ventas_commerce_order_unique` (`commerce_order`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `bot`
--
ALTER TABLE `bot`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `cafeteria_gallery`
--
ALTER TABLE `cafeteria_gallery`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `cafeteria_settings`
--
ALTER TABLE `cafeteria_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `convenios`
--
ALTER TABLE `convenios`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de la tabla `convenio_banners`
--
ALTER TABLE `convenio_banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `hero_slides`
--
ALTER TABLE `hero_slides`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `pages`
--
ALTER TABLE `pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `page_sections`
--
ALTER TABLE `page_sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `plans`
--
ALTER TABLE `plans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `professionals`
--
ALTER TABLE `professionals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT de la tabla `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `specialty_areas`
--
ALTER TABLE `specialty_areas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `specialty_topics`
--
ALTER TABLE `specialty_topics`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT de la tabla `specialty_youtube_videos`
--
ALTER TABLE `specialty_youtube_videos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT de la tabla `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `menu_items`
--
ALTER TABLE `menu_items`
  ADD CONSTRAINT `menu_items_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `menu_items` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `page_sections`
--
ALTER TABLE `page_sections`
  ADD CONSTRAINT `page_sections_page_id_foreign` FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `specialty_topics`
--
ALTER TABLE `specialty_topics`
  ADD CONSTRAINT `specialty_topics_specialty_area_id_foreign` FOREIGN KEY (`specialty_area_id`) REFERENCES `specialty_areas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `specialty_youtube_videos`
--
ALTER TABLE `specialty_youtube_videos`
  ADD CONSTRAINT `specialty_youtube_videos_professional_id_foreign` FOREIGN KEY (`professional_id`) REFERENCES `professionals` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `specialty_youtube_videos_specialty_topic_id_foreign` FOREIGN KEY (`specialty_topic_id`) REFERENCES `specialty_topics` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
