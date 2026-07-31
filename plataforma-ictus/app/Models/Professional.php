<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Professional extends Model
{
    protected $fillable = [
        'area', 'name', 'role', 'specialty', 'rut', 'slug',
        'photo_path', 'sort_order', 'show_on_home', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'show_on_home' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
