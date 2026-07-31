<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SpecialtyTopic extends Model
{
    protected $fillable = [
        'specialty_area_id', 'title', 'anchor_id', 'excerpt', 'body_html', 'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(SpecialtyArea::class, 'specialty_area_id');
    }

    public function youtubeVideos(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(SpecialtyYoutubeVideo::class, 'specialty_topic_id');
    }
}
