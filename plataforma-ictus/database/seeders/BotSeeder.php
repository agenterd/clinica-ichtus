<?php

namespace Database\Seeders;

use App\Models\Bot;
use Illuminate\Database\Seeder;

class BotSeeder extends Seeder
{
    public function run(): void
    {
        $entries = [
            [
                'question' => '¿Cómo agrego un profesional?',
                'keywords' => 'profesional,profesionales,equipo,doctor,dentista,agregar,nuevo',
                'answer' => "1. En el menú lateral entra a **Profesionales**.\n2. Pulsa **Agregar profesional**.\n3. Completa nombre, cargo y especialidad.\n4. Sube la foto (webp o jpg) y define el orden si quieres que aparezca antes en inicio.\n5. Marca **Activo** y guarda.\n\nEl profesional se verá en la página Profesionales y en el carrusel de inicio si está activo.",
                'sort_order' => 10,
            ],
            [
                'question' => '¿Cómo edito los banners de inicio?',
                'keywords' => 'banner,banners,portada,slider,inicio,carrusel,hero',
                'answer' => "1. Ve a **Inicio → Portada / Banners**.\n2. Ahí puedes crear, editar o eliminar slides.\n3. Sube la imagen recomendada en formato horizontal.\n4. Ajusta texto alterno y orden.\n5. Guarda y revisa el sitio público con **Ver sitio**.",
                'sort_order' => 20,
            ],
            [
                'question' => '¿Cómo agrego un testimonio?',
                'keywords' => 'testimonio,testimonios,paciente,opinion,resena',
                'answer' => "1. Entra a **Testimonios** en el menú.\n2. Clic en **Agregar testimonio**.\n3. Escribe autor, rol y el texto del testimonio.\n4. Sube foto opcional y estrellas (1-5).\n5. Activa **Destacar en inicio** si debe salir en la portada.",
                'sort_order' => 30,
            ],
            [
                'question' => '¿Cómo cambio el menú del sitio?',
                'keywords' => 'menu,navegacion,enlaces,header,barra',
                'answer' => "1. Ve a **Inicio → Menú**.\n2. Puedes reordenar arrastrando o editando cada ítem.\n3. Define etiqueta, URL o página interna y si se muestra.\n4. Guarda los cambios.\n\nLos enlaces se actualizan de inmediato en el sitio público.",
                'sort_order' => 40,
            ],
            [
                'question' => '¿Cómo configuro WhatsApp y datos de contacto?',
                'keywords' => 'whatsapp,telefono,contacto,configuracion,global,email',
                'answer' => "1. Abre **Configuración global**.\n2. Revisa teléfonos, WhatsApp Aconcagua, email y dirección.\n3. Guarda.\n\nEsos datos alimentan la barra superior, footer y botones del sitio.",
                'sort_order' => 50,
            ],
            [
                'question' => '¿Cómo administro la cafetería Coffee Break?',
                'keywords' => 'cafeteria,coffee break,galeria,instagram,aconcagua',
                'answer' => "1. Entra a **Cafetería**.\n2. Edita horarios, textos y enlaces de Instagram.\n3. En galería puedes subir fotos del local.\n4. Guarda y revisa la página pública de cafetería.",
                'sort_order' => 60,
            ],
            [
                'question' => '¿Cómo agrego un convenio?',
                'keywords' => 'convenio,convenios,logo,empresa,alianza',
                'answer' => "1. Ve a **Convenios → Logos**.\n2. Clic en agregar convenio.\n3. Sube el logo, nombre y descripción.\n4. Opcional: en **Banners slider** agrega banners promocionales de convenios.",
                'sort_order' => 70,
            ],
            [
                'question' => '¿Cómo edito una página del sitio?',
                'keywords' => 'pagina,paginas,contenido,texto,seo,meta',
                'answer' => "1. Entra a **Páginas del sitio**.\n2. Elige la página (Inicio, Nosotros, Contacto, etc.).\n3. Edita título, meta descripción y bloques de contenido.\n4. Guarda y usa **Ver sitio** para comprobar.",
                'sort_order' => 80,
            ],
        ];

        foreach ($entries as $entry) {
            Bot::query()->updateOrCreate(
                ['question' => $entry['question']],
                $entry + ['is_active' => true],
            );
        }
    }
}
