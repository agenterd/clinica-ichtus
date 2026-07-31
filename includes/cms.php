<?php

declare(strict_types=1);

require_once __DIR__.'/utf8.php';
require_once __DIR__.'/whatsapp.php';
require_once __DIR__.'/professional-photo.php';
require_once __DIR__.'/testimonial-photo.php';

final class IchtusCms
{
    public const PROFESSIONAL_PHOTO_PLACEHOLDER = 'assets/img/profesionales/placeholder.webp';

    private static ?self $instance = null;

    private \PDO $pdo;

    private function __construct()
    {
        $cfg = require __DIR__.'/cms-config.php';
        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s', $cfg['db_host'], $cfg['db_port'], $cfg['db_name'], $cfg['charset']);
        $this->pdo = new \PDO($dsn, $cfg['db_user'], $cfg['db_pass'], [
            \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            \PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci',
        ]);
        $this->pdo->exec('SET CHARACTER SET utf8mb4');
    }

    public static function instance(): self
    {
        return self::$instance ??= new self();
    }

    public function settings(): array
    {
        $row = $this->pdo->query("SELECT value FROM site_settings WHERE `key` = 'global' LIMIT 1")->fetchColumn();
        if (! $row) {
            return [];
        }

        $data = json_decode((string) $row, true) ?: [];

        return $this->fixNestedMojibake($data);
    }

    /** @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    private function fixNestedMojibake(array $data): array
    {
        foreach ($data as $key => $val) {
            if (is_string($val)) {
                $data[$key] = ichtus_fix_mojibake($val);
            } elseif (is_array($val)) {
                $data[$key] = $this->fixNestedMojibake($val);
            }
        }

        return $data;
    }

    public function setting(string $key, mixed $default = null): mixed
    {
        $settings = $this->settings();
        $val = $settings[$key] ?? $default;
        if (is_string($val)) {
            return ichtus_fix_mojibake($val);
        }

        return $val;
    }

    public function menuItems(string $location = 'main'): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM menu_items WHERE location = :loc AND parent_id IS NULL AND is_visible = 1 ORDER BY sort_order');
        $stmt->execute(['loc' => $location]);
        $items = $stmt->fetchAll();

        foreach ($items as &$item) {
            $item['label'] = ichtus_fix_mojibake((string) ($item['label'] ?? ''));
            $childStmt = $this->pdo->prepare('SELECT * FROM menu_items WHERE parent_id = :pid AND is_visible = 1 ORDER BY sort_order');
            $childStmt->execute(['pid' => $item['id']]);
            $children = $childStmt->fetchAll();
            foreach ($children as &$child) {
                $child['label'] = ichtus_fix_mojibake((string) ($child['label'] ?? ''));
            }
            unset($child);
            $item['children'] = $children;
        }
        unset($item);

        return $items;
    }

    public function page(string $slug): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM pages WHERE slug = :slug AND is_published = 1 LIMIT 1');
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch();
        if (! $row) {
            return null;
        }
        foreach (['title', 'meta_title', 'meta_description', 'meta_keywords'] as $key) {
            if (isset($row[$key]) && is_string($row[$key])) {
                $row[$key] = ichtus_fix_mojibake($row[$key]);
            }
        }

        return $row;
    }

    public function pageSections(int $pageId): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM page_sections WHERE page_id = :pid AND is_active = 1 ORDER BY sort_order');
        $stmt->execute(['pid' => $pageId]);

        return array_map(function (array $row) {
            $row['content'] = json_decode($row['content'] ?? '{}', true) ?: [];
            $row['content'] = ichtus_fix_mojibake_deep($row['content']);

            return $row;
        }, $stmt->fetchAll());
    }

    public function heroSlides(string $pageSlug = 'index'): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM hero_slides WHERE page_slug = :slug AND is_active = 1 ORDER BY sort_order');
        $stmt->execute(['slug' => $pageSlug]);

        return $stmt->fetchAll();
    }

    public function professionalsHome(int $limit = 15): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM professionals WHERE is_active = 1 AND show_on_home = 1 ORDER BY sort_order LIMIT :limit');
        $stmt->bindValue('limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function testimonialsFeatured(): array
    {
        return $this->pdo->query('SELECT * FROM testimonials WHERE is_active = 1 ORDER BY is_featured DESC, sort_order')->fetchAll();
    }

    public function testimonials(): array
    {
        return $this->pdo->query('SELECT * FROM testimonials WHERE is_active = 1 ORDER BY sort_order ASC, author ASC')->fetchAll();
    }

    public function conveniosCarousel(): array
    {
        return $this->pdo->query('SELECT * FROM convenios WHERE is_active = 1 AND show_in_carousel = 1 ORDER BY sort_order')->fetchAll();
    }

    public function conveniosGrid(): array
    {
        return $this->pdo->query('SELECT * FROM convenios WHERE is_active = 1 AND show_in_grid = 1 ORDER BY sort_order')->fetchAll();
    }

    public function convenioBanners(): array
    {
        return $this->pdo->query('SELECT * FROM convenio_banners WHERE is_active = 1 ORDER BY sort_order')->fetchAll();
    }

    public function plans(): array
    {
        return $this->pdo->query('SELECT * FROM plans WHERE is_active = 1 ORDER BY sort_order')->fetchAll();
    }

    /** @return list<array<string, mixed>> */
    public function specialtyAreas(): array
    {
        if (! $this->tableExists('specialty_areas')) {
            return [];
        }

        return $this->pdo->query(
            'SELECT * FROM specialty_areas WHERE is_active = 1 ORDER BY sort_order ASC, title ASC'
        )->fetchAll();
    }

    /** @return list<array<string, mixed>> */
    public function specialtyTopics(string $areaSlug): array
    {
        if (! $this->tableExists('specialty_topics')) {
            return [];
        }

        $stmt = $this->pdo->prepare(
            'SELECT t.* FROM specialty_topics t
             INNER JOIN specialty_areas a ON a.id = t.specialty_area_id
             WHERE a.slug = :slug AND a.is_active = 1 AND t.is_active = 1
             ORDER BY t.sort_order ASC, t.title ASC'
        );
        $stmt->execute(['slug' => $areaSlug]);

        return $stmt->fetchAll();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function specialtyYoutubeVideosForArea(string $areaSlug): array
    {
        if (! $this->tableExists('specialty_youtube_videos')) {
            return [];
        }

        $stmt = $this->pdo->prepare(
            'SELECT v.youtube_id, v.title, v.sort_order, t.anchor_id, t.title AS topic_title,
                    p.name AS professional_name
             FROM specialty_youtube_videos v
             INNER JOIN specialty_topics t ON t.id = v.specialty_topic_id
             INNER JOIN specialty_areas a ON a.id = t.specialty_area_id
             LEFT JOIN professionals p ON p.id = v.professional_id
             WHERE v.is_active = 1 AND a.slug = :slug AND a.is_active = 1 AND t.is_active = 1
             ORDER BY v.sort_order ASC, v.title ASC'
        );
        $stmt->execute(['slug' => $areaSlug]);

        return $stmt->fetchAll();
    }

    /**
     * Todos los shorts/videos activos para el home (filtro por área de especialidad).
     *
     * @return list<array<string, mixed>>
     */
    public function homeYoutubeVideos(): array
    {
        if (! $this->tableExists('specialty_youtube_videos')) {
            return [];
        }

        $stmt = $this->pdo->query(
            'SELECT v.youtube_id, v.title, v.sort_order, t.anchor_id, t.title AS topic_title,
                    a.slug AS area_slug, a.title AS area_title, a.sort_order AS area_sort,
                    p.name AS professional_name
             FROM specialty_youtube_videos v
             INNER JOIN specialty_topics t ON t.id = v.specialty_topic_id
             INNER JOIN specialty_areas a ON a.id = t.specialty_area_id
             LEFT JOIN professionals p ON p.id = v.professional_id
             WHERE v.is_active = 1 AND t.is_active = 1 AND a.is_active = 1
             ORDER BY a.sort_order ASC, v.sort_order ASC, v.title ASC'
        );

        $rows = $stmt->fetchAll();
        foreach ($rows as &$row) {
            foreach (['title', 'topic_title', 'area_title', 'professional_name'] as $key) {
                if (isset($row[$key]) && is_string($row[$key])) {
                    $row[$key] = ichtus_fix_mojibake($row[$key]);
                }
            }
        }
        unset($row);

        return $rows;
    }

    /** @return list<array{slug: string, title: string}> */
    public function homeYoutubeAreaFilters(array $videos): array
    {
        $seen = [];
        $filters = [];
        foreach ($videos as $vid) {
            $slug = (string) ($vid['area_slug'] ?? '');
            if ($slug === '' || isset($seen[$slug])) {
                continue;
            }
            $seen[$slug] = true;
            $filters[] = [
                'slug' => $slug,
                'title' => (string) ($vid['area_title'] ?? $slug),
            ];
        }

        return $filters;
    }

    /**
     * @return array<string, list<array<string, mixed>>>
     */
    public function professionalsGroupedOrdered(): array
    {
        $grouped = $this->professionalsGrouped();
        $order = ['ADMINISTRACION', 'AREA DENTAL', 'AREA MEDICINA', 'RECEPCION'];
        $out = [];
        foreach ($order as $key) {
            if (isset($grouped[$key])) {
                $out[$key] = $grouped[$key];
            }
        }
        foreach ($grouped as $key => $pros) {
            if (! isset($out[$key])) {
                $out[$key] = $pros;
            }
        }

        return $out;
    }

    /** @return array<string, mixed>|null */
    public function cafeteriaSettings(): ?array
    {
        try {
            if (! $this->tableExists('cafeteria_settings')) {
                return null;
            }

            $row = $this->pdo->query('SELECT * FROM cafeteria_settings ORDER BY id ASC LIMIT 1')->fetch();
        } catch (\Throwable $e) {
            return null;
        }

        if (! $row) {
            return null;
        }
        foreach ($row as $key => $val) {
            if (is_string($val)) {
                $row[$key] = ichtus_fix_mojibake($val);
            }
        }

        return $row;
    }

    /** @return list<array<string, mixed>> */
    public function cafeteriaGallery(): array
    {
        if (! $this->tableExists('cafeteria_gallery')) {
            return [];
        }

        return $this->pdo->query(
            'SELECT * FROM cafeteria_gallery WHERE is_active = 1 ORDER BY sort_order ASC, id ASC'
        )->fetchAll();
    }

    /** @return list<array<string, mixed>> */
    public function cafeteriaGalleryUnique(): array
    {
        $seen = [];
        $out = [];
        foreach ($this->cafeteriaGallery() as $row) {
            $path = (string) ($row['image_path'] ?? '');
            if ($path === '' || isset($seen[$path])) {
                continue;
            }
            $seen[$path] = true;
            $out[] = $row;
        }

        return $out;
    }

    private function tableExists(string $table): bool
    {
        $stmt = $this->pdo->prepare(
            'SELECT 1 FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = :t LIMIT 1'
        );
        $stmt->execute(['t' => $table]);

        return (bool) $stmt->fetchColumn();
    }

    public function professionalsGrouped(): array
    {
        $stmt = $this->pdo->query(
            'SELECT * FROM professionals WHERE is_active = 1 ORDER BY sort_order ASC, name ASC'
        );
        $rows = $stmt->fetchAll();
        $grouped = [];
        foreach ($rows as $row) {
            $area = $row['area'] ?: 'GENERAL';
            $grouped[$area][] = $row;
        }

        return $grouped;
    }

    public function professionalAreaLabel(string $areaKey): string
    {
        return match (strtoupper($areaKey)) {
            'ADMINISTRACION' => 'Administración',
            'AREA MEDICINA' => 'Área Médica',
            'AREA DENTAL' => 'Área Dental',
            'RECEPCION' => 'Recepción',
            default => ucwords(strtolower(str_replace('_', ' ', $areaKey))),
        };
    }

    public function professionalPhoto(array $pro): array
    {
        return ichtus_resolve_professional_photo(
            isset($pro['photo_path']) ? (string) $pro['photo_path'] : null,
            isset($pro['slug']) ? (string) $pro['slug'] : null,
            dirname(__DIR__)
        );
    }

    public function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}

function cms(): IchtusCms
{
    return IchtusCms::instance();
}
