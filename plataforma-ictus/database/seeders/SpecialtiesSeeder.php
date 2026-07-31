<?php

namespace Database\Seeders;

use App\Models\SpecialtyArea;
use App\Models\SpecialtyTopic;
use Illuminate\Database\Seeder;

class SpecialtiesSeeder extends Seeder
{
    public function run(): void
    {
        /** @var array<string, array<string, mixed>> $data */
        $data = require __DIR__.'/../data/specialties-seed.php';

        foreach ($data as $slug => $area) {
            $model = SpecialtyArea::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $area['title'],
                    'hub_summary' => $area['hub_summary'] ?? '',
                    'lead' => $area['lead'] ?? '',
                    'isotipo_path' => $area['isotipo_path'] ?? null,
                    'page_url' => $area['page_url'] ?? null,
                    'sort_order' => $slug === 'dental' ? 1 : 2,
                    'is_active' => true,
                ]
            );

            foreach ($area['topics'] ?? [] as $i => $topic) {
                SpecialtyTopic::query()->updateOrCreate(
                    [
                        'specialty_area_id' => $model->id,
                        'anchor_id' => $topic['anchor_id'],
                    ],
                    [
                        'title' => $topic['title'],
                        'excerpt' => $topic['excerpt'] ?? null,
                        'body_html' => $topic['body_html'] ?? null,
                        'sort_order' => $i + 1,
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
