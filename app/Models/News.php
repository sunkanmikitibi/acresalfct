<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category',
        'excerpt',
        'content',
        'image_path',
        'status',
        'published_at',
        'video_url',
        'gallery_images',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'gallery_images' => 'array',
    ];

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function getCategoryNameAttribute()
    {
        return match ($this->category) {
            'fct' => 'FCT News',
            'fpmu' => 'FPMU News',
            'state' => 'State News',
            default => 'News',
        };
    }
}
