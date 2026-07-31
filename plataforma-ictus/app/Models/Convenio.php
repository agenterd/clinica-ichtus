<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Convenio extends Model
{
    protected $fillable = [
        'name', 'logo_path', 'caption', 'show_in_carousel',
        'show_in_grid', 'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'show_in_carousel' => 'boolean',
            'show_in_grid' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
