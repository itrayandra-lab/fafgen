<?php

namespace App\Models\ContentCreator;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContentPost extends Model
{
    protected $table = 'content_creator_posts';

    protected $fillable = [
        'content_creator_id', 'platform', 'video_url', 'caption',
    ];

    public function contentCreator(): BelongsTo
    {
        return $this->belongsTo(ContentCreator::class);
    }
}
