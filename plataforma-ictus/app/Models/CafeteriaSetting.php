<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CafeteriaSetting extends Model
{
    protected $fillable = [
        'title',
        'intro',
        'top_bar_kicker',
        'location_note',
        'logo_path',
        'instagram_url',
        'featured_instagram_url',
        'instagram_feed_embed_html',
        'cta_label',
        'cta_url',
        'footer_banner_title',
        'footer_banner_text',
        'footer_banner_button_label',
        'footer_banner_button_url',
        'footer_banner_enabled',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'footer_banner_enabled' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public static function singleton(): self
    {
        return static::query()->firstOrCreate([], [
            'title' => 'Coffee Break Ichtus',
            'intro' => 'Un rincón acogedor en nuestra sucursal Aconcagua para tomar un café mientras esperas tu atención o simplemente disfrutar un momento de pausa.',
            'top_bar_kicker' => 'Cafetería en Clínica Ichtus',
            'location_note' => 'Coffee Break · 2° piso, local 6',
            'logo_path' => 'assets/img/cafeteria/logo.png',
            'instagram_url' => 'https://www.instagram.com/coffebreak.ichtus',
            'featured_instagram_url' => 'https://www.instagram.com/p/C85KpuSh-25/',
            'cta_label' => 'Síguenos en Instagram',
            'cta_url' => 'https://www.instagram.com/coffebreak.ichtus',
            'footer_banner_title' => '¿Te apetece un café?',
            'footer_banner_text' => 'Visita Coffee Break Ichtus en Av. Aconcagua 291. Te esperamos con buen café y ambiente acogedor.',
            'footer_banner_button_label' => 'Conocer la cafetería',
            'footer_banner_button_url' => 'cafeteria.php',
            'footer_banner_enabled' => true,
            'is_active' => true,
        ]);
    }
}
