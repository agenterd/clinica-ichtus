<?php

namespace App\Console\Commands;

use App\Models\Convenio;
use App\Models\ConvenioBanner;
use App\Models\HeroSlide;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Plan;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use Database\Seeders\ProfessionalsSeeder;
use Database\Seeders\TestimonialsSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FixIchtusEncoding extends Command
{
    protected $signature = 'ictus:fix-encoding {--seed : Vuelve a cargar profesionales y testimonios desde JSON}';

    protected $description = 'Corrige UTF-8 (utf8mb4) y textos con tildes en la base de datos Ichtus';

    public function handle(): int
    {
        $this->info('Aplicando UTF-8 y correcciones de texto…');

        DB::statement('SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci');
        DB::statement('ALTER DATABASE `'.DB::getDatabaseName().'` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');

        foreach ([
            'users', 'menu_items', 'pages', 'page_sections', 'hero_slides', 'professionals',
            'testimonials', 'ventas', 'convenios', 'convenio_banners', 'plans', 'site_settings',
            'specialty_areas', 'specialty_topics',
        ] as $table) {
            if ($this->tableExists($table)) {
                DB::statement("ALTER TABLE `{$table}` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            }
        }

        $this->fixMenuItems();
        $this->fixPagesAndSections();
        $this->fixHeroSlides();
        $this->fixConvenios();
        $this->fixPlans();
        $this->fixTestimonials();
        $this->fixSiteSettings();

        if ($this->option('seed') || ! $this->input->isInteractive() || $this->confirm('¿Recargar profesionales y testimonios desde JSON?', true)) {
            $this->call('db:seed', ['--class' => ProfessionalsSeeder::class, '--force' => true]);
            $this->call('db:seed', ['--class' => TestimonialsSeeder::class, '--force' => true]);
        }

        $this->info('Listo. Revisa el menú y profesionales en el admin.');

        return self::SUCCESS;
    }

    private function tableExists(string $table): bool
    {
        return (bool) DB::selectOne(
            'SELECT 1 FROM information_schema.tables WHERE table_schema = ? AND table_name = ? LIMIT 1',
            [DB::getDatabaseName(), $table]
        );
    }

    private function fixMenuItems(): void
    {
        $main = [
            ['url' => 'index.php', 'label' => 'INICIO'],
            ['url' => 'nuestra-clinica.php', 'label' => 'NUESTRA CLÍNICA'],
            ['url' => 'especialidades.php', 'label' => 'ESPECIALIDADES'],
            ['url' => 'planes.php', 'label' => 'PLANES'],
            ['url' => 'convenios.php', 'label' => 'CONVENIOS'],
            ['url' => 'contacto.php', 'label' => 'CONTACTO'],
        ];

        foreach ($main as $row) {
            MenuItem::query()
                ->whereNull('parent_id')
                ->where('url', $row['url'])
                ->update(['label' => $row['label']]);
        }

        $clinica = MenuItem::query()->where('url', 'nuestra-clinica.php')->whereNull('parent_id')->first();
        if ($clinica) {
            MenuItem::query()->where('parent_id', $clinica->id)->where('url', 'profesionales.php')->update(['label' => 'Profesionales', 'icon' => 'bi-people']);
            MenuItem::query()->where('parent_id', $clinica->id)->where('url', 'testimonios.php')->update(['label' => 'Testimonios', 'icon' => 'bi-chat-quote']);
        }

        $especialidades = MenuItem::query()->where('url', 'especialidades.php')->whereNull('parent_id')->first();
        if ($especialidades) {
            foreach ([
                ['url' => 'especialidades-dental.php', 'label' => 'Área Dental', 'icon' => 'bi-heart-pulse', 'sort_order' => 1],
                ['url' => 'especialidades-medicina.php', 'label' => 'Área Médica', 'icon' => 'bi-plus-lg', 'sort_order' => 2],
            ] as $sub) {
                MenuItem::query()->updateOrCreate(
                    ['url' => $sub['url'], 'parent_id' => $especialidades->id],
                    $sub + ['location' => 'sub', 'is_visible' => true, 'is_system' => true]
                );
            }
        }
    }

    private function fixPagesAndSections(): void
    {
        Page::query()->where('slug', 'index')->update([
            'title' => 'Inicio',
            'meta_title' => 'Clínica Ichtus Colina | Dental y Médica — Sentirse Bien',
            'meta_description' => 'Clínica Ichtus en Colina: odontología, ortodoncia, medicina general, pediatría y más.',
        ]);

        Page::query()->where('slug', 'convenios')->update([
            'title' => 'Convenios',
            'meta_title' => 'Convenios | Clínica Ichtus Colina',
            'meta_description' => 'Convenios y beneficios preferenciales en Clínica Ichtus.',
        ]);

        PageSection::query()->where('section_key', 'about')->update([
            'title' => 'Quiénes Somos',
            'content' => [
                'body' => 'Somos una clínica dental y médica integral en Colina, comprometida con la excelencia en el cuidado de la salud de nuestros pacientes.',
                'subtitle' => 'Sentirse Bien',
            ],
        ]);
    }

    private function fixHeroSlides(): void
    {
        HeroSlide::query()->update(['alt' => 'Clínica Ichtus — Sentirse Bien']);
    }

    private function fixConvenios(): void
    {
        Convenio::query()->where('logo_path', 'like', '%gendarmer%')->update(['name' => 'Gendarmería']);
        ConvenioBanner::query()->where('title', 'like', 'Gendarmer%')->update(['title' => 'Gendarmería']);
    }

    private function fixPlans(): void
    {
        Plan::query()->where('slug', 'ortodoncia-mora')->update([
            'title' => 'Ortodoncia Dr. Mora',
            'doctor_name' => 'Dr. José Mora',
            'includes' => ['Evaluación', 'Tratamiento', 'Controles'],
        ]);
        Plan::query()->where('slug', 'limpieza-nitroso')->update([
            'title' => 'Limpieza con Óxido Nitroso',
            'doctor_name' => 'Clínica Ichtus',
            'includes' => ['Evaluación', 'Limpieza', 'Óxido nitroso'],
        ]);
    }

    private function fixTestimonials(): void
    {
        $this->call('db:seed', ['--class' => TestimonialsSeeder::class, '--force' => true]);
    }

    private function fixSiteSettings(): void
    {
        SiteSetting::setValue('global', [
            'site_name' => 'Clínica Ichtus',
            'site_url' => 'https://www.clinicaichtus.cl',
            'email' => 'contacto@clinicaichtus.cl',
            'booking_url' => 'https://ff.healthatom.io/gHGMm0',
            'hours' => 'Lunes a Viernes 08:30 - 20:30 · Sábado 09:00 - 18:00',
            'facebook' => 'https://www.facebook.com/clinica.ichtus/',
            'instagram' => 'https://www.instagram.com/clinica_ichtus/',
            'whatsapp_float' => '56983749487',
            'phone_casa_matriz' => '+56 9 8374 9487',
            'phone_aconcagua' => '+56 9 3400 5411',
            'address_casa_matriz' => 'Pasaje 12, Ignacio Carrera Pinto, Colina, Región Metropolitana',
            'address_aconcagua' => 'Av. Aconcagua 291, 2° Piso, Local 6, Colina',
            'map_embed_casa_matriz' => 'https://maps.google.com/maps?q=Pasaje+12+Ignacio+Carrera+Pinto+Colina+Chile&hl=es&z=18&output=embed',
            'map_embed_aconcagua' => 'https://maps.google.com/maps?q=Avenida+Aconcagua+291+Local+6+Colina+Chile&hl=es&z=18&output=embed',
        ]);
    }
}
