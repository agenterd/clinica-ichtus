<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Plan;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CmsSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'contacto@clinicaichtus.cl'],
            ['name' => 'Administrador Ichtus', 'password' => Hash::make('Ichtus2026!'), 'role' => 'admin']
        );

        SiteSetting::setValue('global', [
            'site_name' => 'Clínica Ichtus',
            'site_url' => 'https://www.clinicaichtus.cl',
            'email' => 'contacto@clinicaichtus.cl',
            'booking_url' => 'https://ff.healthatom.io/gHGMm0',
            'hours' => 'Lunes a Viernes 08:30 - 20:30 · Sábado 09:00 - 18:00',
            'facebook' => 'https://www.facebook.com/clinica.ichtus/',
            'instagram' => 'https://www.instagram.com/clinica_ichtus/',
            'youtube' => 'https://www.youtube.com/@clinicaichtus',
            'whatsapp_float' => '56983749487',
            'phone_casa_matriz' => '+56 9 8374 9487',
            'phone_aconcagua' => '+56 9 3400 5411',
            'address_casa_matriz' => 'Pasaje Doce, Ignacio Carrera Pinto, Colina, Región Metropolitana',
            'address_aconcagua' => 'Av. Aconcagua 291, 2° Piso, Local 6, Colina',
            'map_embed_casa_matriz' => 'https://maps.google.com/maps?q=Pasaje+Doce+Ignacio+Carrera+Pinto+Colina+Chile&hl=es&z=18&output=embed',
            'map_embed_aconcagua' => 'https://maps.google.com/maps?q=Avenida+Aconcagua+291+Local+6+Colina+Chile&hl=es&z=18&output=embed',
        ]);

        $menus = [
            ['label' => 'INICIO', 'url' => 'index.php', 'sort_order' => 1, 'is_system' => true],
            ['label' => 'NUESTRA CLÍNICA', 'url' => 'nuestra-clinica.php', 'sort_order' => 2, 'is_system' => true],
            ['label' => 'ESPECIALIDADES', 'url' => 'especialidades.php', 'sort_order' => 3, 'is_system' => true],
            ['label' => 'PLANES', 'url' => 'planes.php', 'sort_order' => 4, 'is_system' => true],
            ['label' => 'CONVENIOS', 'url' => 'convenios.php', 'sort_order' => 5, 'is_system' => true],
            ['label' => 'CONTACTO', 'url' => 'contacto.php', 'sort_order' => 6, 'is_system' => true],
        ];
        foreach ($menus as $menu) {
            MenuItem::query()->updateOrCreate(
                ['url' => $menu['url'], 'parent_id' => null],
                $menu + ['location' => 'main', 'is_visible' => true]
            );
        }

        $clinica = MenuItem::query()->where('url', 'nuestra-clinica.php')->whereNull('parent_id')->first();
        if ($clinica) {
            foreach ([
                ['label' => 'Profesionales', 'url' => 'profesionales.php', 'icon' => 'bi-people', 'sort_order' => 1],
                ['label' => 'Testimonios', 'url' => 'testimonios.php', 'icon' => 'bi-chat-quote', 'sort_order' => 2],
            ] as $sub) {
                MenuItem::query()->updateOrCreate(
                    ['url' => $sub['url'], 'parent_id' => $clinica->id],
                    $sub + ['location' => 'sub', 'is_visible' => true]
                );
            }
        }

        $especialidades = MenuItem::query()->where('url', 'especialidades.php')->whereNull('parent_id')->first();
        if ($especialidades) {
            foreach ([
                ['label' => 'Área Dental', 'url' => 'especialidades-dental.php', 'icon' => 'bi-heart-pulse', 'sort_order' => 1],
                ['label' => 'Área Médica', 'url' => 'especialidades-medicina.php', 'icon' => 'bi-plus-lg', 'sort_order' => 2],
            ] as $sub) {
                MenuItem::query()->updateOrCreate(
                    ['url' => $sub['url'], 'parent_id' => $especialidades->id],
                    $sub + ['location' => 'sub', 'is_visible' => true]
                );
            }
        }

        foreach ([
            ['image_path' => 'assets/img/banner1.webp', 'alt' => 'Clínica Ichtus — Sentirse Bien', 'sort_order' => 1],
            ['image_path' => 'assets/img/banner2.webp', 'alt' => 'Clínica Ichtus — Sentirse Bien', 'sort_order' => 2],
            ['image_path' => 'assets/img/banner3.webp', 'alt' => 'Clínica Ichtus — Sentirse Bien', 'sort_order' => 3],
        ] as $slide) {
            HeroSlide::query()->updateOrCreate(['image_path' => $slide['image_path']], $slide + ['page_slug' => 'index', 'is_active' => true]);
        }

        $home = Page::query()->updateOrCreate(
            ['slug' => 'index'],
            [
                'title' => 'Inicio',
                'meta_title' => 'Clínica Ichtus Colina | Dental y Médica — Sentirse Bien',
                'meta_description' => 'Clínica Ichtus en Colina: odontología, ortodoncia, medicina general, pediatría y más.',
                'template' => 'home',
                'is_published' => true,
                'sort_order' => 1,
            ]
        );

        PageSection::query()->updateOrCreate(
            ['page_id' => $home->id, 'section_key' => 'about'],
            [
                'section_type' => 'contenido',
                'title' => 'Quiénes Somos',
                'content' => [
                    'body' => 'Clínica Ichtus nace con el propósito de entregar atención dental y médica integral en Colina. Somos un equipo de profesionales comprometidos con la salud y el bienestar de nuestros pacientes y sus familias, en un ambiente moderno, acogedor y de confianza.',
                    'mission' => 'Avanzar y crecer juntos de forma continua. Además, queremos atenderte como tú y tu familia lo merecen.',
                    'vision' => 'Consolidarnos como el mejor referente de atención dental y médica para nuestros pacientes.',
                    'subtitle' => 'Sentirse Bien',
                ],
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        PageSection::query()->updateOrCreate(
            ['page_id' => $home->id, 'section_key' => 'welcome'],
            [
                'section_type' => 'contenido',
                'title' => 'Bienvenidos a Clínica Ichtus',
                'content' => [
                    'body' => 'Atención dental y médica de excelencia en Colina. Cuidamos de ti y tu familia con profesionalismo, calidez y un equipo clínico comprometido.',
                ],
                'sort_order' => 2,
                'is_active' => true,
            ]
        );

        $this->call(ProfessionalsSeeder::class);
        $this->call(TestimonialsSeeder::class);
        $this->call(SpecialtiesSeeder::class);

        $this->call(ConveniosSeeder::class);

        foreach ([
            ['slug' => 'ortodoncia-mora', 'title' => 'Ortodoncia Dr. Mora', 'doctor_name' => 'Dr. José Mora', 'price_amount' => '$890.000', 'flow_plan_id' => 'ortodonciaMora'],
            ['slug' => 'limpieza-nitroso', 'title' => 'Limpieza con Óxido Nitroso', 'doctor_name' => 'Clínica Ichtus', 'price_amount' => '$45.000', 'flow_plan_id' => 'limpiezaNitroso'],
        ] as $i => $plan) {
            Plan::query()->updateOrCreate(['slug' => $plan['slug']], $plan + [
                'includes' => ['Evaluación', 'Tratamiento', 'Controles'],
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
        }
    }
}
