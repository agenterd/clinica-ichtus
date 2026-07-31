<?php

namespace Database\Seeders;

use App\Models\Professional;
use App\Models\SpecialtyTopic;
use App\Models\SpecialtyYoutubeVideo;
use Illuminate\Database\Seeder;

class SpecialtyYoutubeVideoSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['anchor' => 'esp-gine-obstetricia', 'pro' => 'paz-silva-bahamondes', 'id' => 'wek1JbvjkIA', 'title' => 'Matrona Paz', 'sort' => 1],
            ['anchor' => 'esp-odonto-general', 'pro' => null, 'id' => 'NkSCqJi761s', 'title' => 'Oxido Nitroso HGS', 'sort' => 2],
            ['anchor' => 'esp-ortodoncia', 'pro' => 'jose-mora-arce', 'id' => 'Hs2y16zGxHY', 'title' => 'Dientes Alineados por Dr Mora', 'sort' => 3],
            ['anchor' => 'esp-estetica-facial', 'pro' => 'catherine-fuentes-caamano', 'id' => 'Q9P3CWoio3s', 'title' => 'Dra Catherine, Diseños de Sonrisa', 'sort' => 4],
            ['anchor' => 'esp-estetica-facial', 'pro' => 'catherine-fuentes-caamano', 'id' => 'gAKYAzVxHwY', 'title' => 'Dra Catherine Fuentes, Diseños de Sonrisa', 'sort' => 5],
            ['anchor' => 'esp-estetica-facial', 'pro' => 'catherine-fuentes-caamano', 'id' => 'BUrUN-dDEFo', 'title' => 'Dra Catherine, Carillas.', 'sort' => 6],
            ['anchor' => 'esp-odonto-general', 'pro' => null, 'id' => 'lGc6w1AR4w4', 'title' => 'Dra Paulina Delgado, Blanqueamiento.', 'sort' => 7],
            ['anchor' => 'esp-cirugia-gastrica', 'pro' => 'ariel-carrera-abreu', 'id' => 'yl0o8JrmTVc', 'title' => 'Dr Ariel Carrera, Cirugía Bariatrica.', 'sort' => 8],
            ['anchor' => 'esp-odonto-general', 'pro' => 'josefina-acevedo-rada', 'id' => 'MrUEthT31yw', 'title' => 'Dra Josefina Acevedo, Odontopediatría', 'sort' => 9],
            ['anchor' => 'esp-examenes', 'pro' => null, 'id' => 'c0O6LOSGb54', 'title' => 'Toma de Examenes', 'sort' => 10],
            ['anchor' => 'esp-ecografias', 'pro' => 'valentina-castro-aguilo', 'id' => 'jZ3m-zmb8ds', 'title' => 'Matrona Valentina Castro, Ecografías.', 'sort' => 11],
            ['anchor' => 'esp-estetica-facial', 'pro' => 'piera-barrera-chapa', 'id' => 'Te_aZOoavHM', 'title' => 'Dra Piera Barrera, Estetica Facial', 'sort' => 12],
            ['anchor' => 'esp-traumatologia', 'pro' => null, 'id' => 'jK0JVp-N-a8', 'title' => 'Dr Antonio Zaragozi, Traumatología.', 'sort' => 13],
            ['anchor' => 'esp-odonto-general', 'pro' => 'catherine-fuentes-caamano', 'id' => 'mkVB7MXCJR4', 'title' => 'Dra Catherine Fuentes, Limpieza con Oxido Nitroso.', 'sort' => 14],
            ['anchor' => 'esp-ortodoncia', 'pro' => 'andrei-morgado-ibar', 'id' => 'W_x_g8Upy-Q', 'title' => 'Dr Andrei Morgado, Ortodoncia.', 'sort' => 15],
            ['anchor' => 'esp-ortodoncia', 'pro' => 'jose-mora-arce', 'id' => 'CS65ldwdoC8', 'title' => 'Dr Jose Mora, Ortodoncia.', 'sort' => 16],
            ['anchor' => 'esp-neurologia', 'pro' => 'lianet-perez-esquivel', 'id' => 'eTzjv9heQbA', 'title' => 'Dra Lianet, Neurologiía.', 'sort' => 17],
            ['anchor' => 'esp-gine-obstetricia', 'pro' => 'fabiola-saez-valdes', 'id' => 'kMH3FoKK4PE', 'title' => 'IFU Intimo Matrona Fabiola', 'sort' => 18],
            ['anchor' => 'esp-gine-obstetricia', 'pro' => 'fabiola-saez-valdes', 'id' => 'Zc_yNS8_FB4', 'title' => 'Fabioa Saez Matrona', 'sort' => 19],
        ];

        foreach ($rows as $row) {
            $topicId = SpecialtyTopic::query()->where('anchor_id', $row['anchor'])->value('id');
            $proId = $row['pro'] ? Professional::query()->where('slug', $row['pro'])->value('id') : null;

            SpecialtyYoutubeVideo::query()->updateOrCreate(
                ['youtube_id' => $row['id']],
                [
                    'specialty_topic_id' => $topicId,
                    'professional_id' => $proId,
                    'title' => $row['title'],
                    'sort_order' => $row['sort'],
                    'is_active' => true,
                ]
            );
        }
    }
}
