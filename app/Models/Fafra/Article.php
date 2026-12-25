<?php

namespace App\Models\Fafra;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $table = 'fafra_articles';

    protected $guarded = ['id'];

    protected $casts = ['published_at' => 'datetime'];

    public function scopePublished($query)
    {
        return $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        return str_starts_with($this->image, 'img/') ? asset($this->image) : asset('storage/'.$this->image);
    }
}
