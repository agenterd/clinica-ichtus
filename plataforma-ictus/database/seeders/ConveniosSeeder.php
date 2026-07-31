<?php

namespace Database\Seeders;

use App\Models\Convenio;
use App\Models\ConvenioBanner;
use Illuminate\Database\Seeder;

class ConveniosSeeder extends Seeder
{
    public function run(): void
    {
        $logos = require database_path('data/convenios-seed.php');
        foreach ($logos as $row) {
            Convenio::query()->updateOrCreate(
                ['logo_path' => $row['logo_path']],
                $row + ['is_active' => true]
            );
        }

        foreach ([
            ['title' => 'Gendarmería', 'image_path' => 'assets/img/convenios/banners/gendarmeria.webp', 'image_path_2x' => 'assets/img/convenios/banners/gendarmeria@2x.webp', 'alt' => 'Nuevo convenio dental Gendarmería Provincial Chacabuco — Clínica Ichtus', 'sort_order' => 1],
            ['title' => 'Adultos Mayores', 'image_path' => 'assets/img/convenios/banners/adultos-mayores.webp', 'image_path_2x' => 'assets/img/convenios/banners/adultos-mayores@2x.webp', 'alt' => 'Nuevo convenio dental Adultos Mayores de Colina — Clínica Ichtus', 'sort_order' => 2],
            ['title' => 'Bomberos', 'image_path' => 'assets/img/convenios/banners/bomberos.webp', 'image_path_2x' => 'assets/img/convenios/banners/bomberos@2x.webp', 'alt' => 'Nuevo convenio dental Bomberos Colina Lampa — Clínica Ichtus', 'sort_order' => 3],
            ['title' => 'Colegio de Profesores', 'image_path' => 'assets/img/convenios/banners/colegio-profesores.webp', 'image_path_2x' => 'assets/img/convenios/banners/colegio-profesores@2x.webp', 'alt' => 'Nuevo convenio dental Colegio de Profesores Provincial Chacabuco — Clínica Ichtus', 'sort_order' => 4],
        ] as $banner) {
            ConvenioBanner::query()->updateOrCreate(
                ['title' => $banner['title']],
                $banner + ['is_active' => true]
            );
        }
    }
}
