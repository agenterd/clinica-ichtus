<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConvenioBanner extends Model
{
    protected $fillable = [
        'title', 'image_path', 'image_path_2x', 'alt', 'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
