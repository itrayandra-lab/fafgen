<?php

namespace App\Models\Content;

use App\Models\Media;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    protected $fillable = ['label', 'title', 'status', 'position', 'image', 'subtitle', 'link'];

    public function scopeActive($query)
    {
        return $query->where('status', 'active')->orderBy('position');
    }

    public function getImageUrlAttribute(): string
    {
        // First check if image column has a direct path
        if (!empty($this->attributes['image']) && $this->attributes['image'] !== '') {
            $img = $this->attributes['image'];
            // If it's already a full URL
            if (str_starts_with($img, 'http')) {
                return $img;
            }
            return asset('storage/' . $img);
        }

        // Fallback: check media table (Spatie-style)
        $media = Media::where('model_type', 'App\\Models\\Content\\Slider')
            ->where('model_id', $this->id)
            ->where('collection_name', 'slider_images')
            ->first();

        if ($media) {
            return asset('storage/' . $media->id . '/' . $media->file_name);
        }

        return 'https://placehold.co/1920x600/2d3a4b/ffffff?text=' . urlencode($this->label ?? $this->title ?? 'Banner');
    }
}
