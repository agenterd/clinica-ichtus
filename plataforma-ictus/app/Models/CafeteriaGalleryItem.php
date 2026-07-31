<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CafeteriaGalleryItem extends Model
{
    protected $table = 'cafeteria_gallery';

    protected $fillable = [
        'image_path',
        'caption',
        'link_url',
        'is_reel',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_reel' => 'boolean',
        ];
    }
}
