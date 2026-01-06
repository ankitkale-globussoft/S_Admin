<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'type',
        'video_file',
        'youtube_link',
        'gallery_category_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function galleryCategory()
    {
        return $this->belongsTo(GalleryCategory::class);
    }
}
