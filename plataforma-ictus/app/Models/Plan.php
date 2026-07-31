<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = [
        'slug', 'title', 'badge', 'doctor_name', 'price_label', 'price_amount',
        'includes', 'image_path', 'flow_plan_id', 'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'includes' => 'array',
            'is_active' => 'boolean',
        ];
    }
}
