<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TestimonialsSeeder extends Seeder
{
    public static function jsonPath(): string
    {
        return dirname(base_path()).DIRECTORY_SEPARATOR.'js'.DIRECTORY_SEPARATOR.'testimonials.json';
    }

    public function run(): void
    {
        $jsonPath = self::jsonPath();
        if (! is_file($jsonPath)) {
            $this->command?->warn('No se encontró js/testimonials.json');

            return;
        }

        $rows = json_decode(file_get_contents($jsonPath), true) ?: [];
        $order = 0;
        $slugs = [];

        foreach ($rows as $row) {
            $order++;
            $slug = $row['slug'] ?? Str::slug($row['autor'] ?? 'testimonio');
            $slugs[] = $slug;
            $photoBase = $row['foto'] ?? ('testimonial-'.$slug);

            Testimonial::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'author' => $row['autor'],
                    'role' => $row['rol'] ?? null,
                    'quote' => $row['texto'],
                    'stars' => (int) ($row['estrellas'] ?? 5),
                    'photo_path' => 'assets/img/'.$photoBase.'.webp',
                    'sort_order' => $order,
                    'is_featured' => ! empty($row['destacado']),
                    'is_active' => true,
                ]
            );
        }

        Testimonial::query()
            ->where(function ($q) use ($slugs) {
                $q->whereNull('slug')->orWhereNotIn('slug', $slugs);
            })
            ->delete();

        $this->command?->info('Testimonios cargados: '.Testimonial::query()->count());
    }
}
