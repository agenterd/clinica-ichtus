<?php

namespace Database\Seeders;

use App\Models\Professional;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProfessionalsSeeder extends Seeder
{
    public static function jsonPath(): string
    {
        return dirname(base_path()).DIRECTORY_SEPARATOR.'js'.DIRECTORY_SEPARATOR.'professionals.json';
    }

    public function run(): void
    {
        $jsonPath = self::jsonPath();
        if (! is_file($jsonPath)) {
            $this->command?->warn('No se encontró js/professionals.json');

            return;
        }

        $areas = json_decode(file_get_contents($jsonPath), true) ?: [];
        $order = 0;

        foreach ($areas as $block) {
            foreach ($block['profesionales'] ?? [] as $pro) {
                $order++;
                $slug = $pro['slug'] ?? Str::slug($pro['nombre'] ?? 'profesional');
                $photoBase = $pro['foto'] ?? $slug;

                Professional::query()->updateOrCreate(
                    ['slug' => $slug],
                    [
                        'area' => $block['area'] ?? 'GENERAL',
                        'name' => $pro['nombre'],
                        'role' => $pro['cargo'] ?? null,
                        'specialty' => $pro['especialidad'] ?? null,
                        'rut' => $pro['rut'] !== '' ? ($pro['rut'] ?? null) : null,
                        'photo_path' => 'assets/img/profesionales/'.$photoBase.'.webp',
                        'sort_order' => $order,
                        'show_on_home' => $order <= 15,
                        'is_active' => true,
                    ]
                );
            }
        }

        $this->command?->info('Profesionales cargados: '.Professional::query()->count());
    }
}
