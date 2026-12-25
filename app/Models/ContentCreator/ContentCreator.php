<?php

namespace App\Models\ContentCreator;

use App\Models\User\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContentCreator extends Model
{
    protected $fillable = [
        'user_id', 'instagram_username', 'tiktok_username', 'status', 'joined_at',
    ];

    protected $casts = [
        'joined_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(ContentPost::class)->latest();
    }

    public function sampleRequests(): HasMany
    {
        return $this->hasMany(ContentSampleRequest::class)->latest();
    }

    public function prizeAnnouncements(): HasMany
    {
        return $this->hasMany(ContentPrizeAnnouncement::class);
    }

    /** Link profil siap klik. Data lama yang berisi @username saja ikut diubah menjadi link. */
    public function instagramUrl(): ?string
    {
        return self::profileUrl($this->instagram_username, 'https://instagram.com/');
    }

    public function tiktokUrl(): ?string
    {
        return self::profileUrl($this->tiktok_username, 'https://tiktok.com/@');
    }

    private static function profileUrl(?string $value, string $base): ?string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }

        return preg_match('#^https?://#i', $value) ? $value : $base . ltrim($value, '@');
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}
