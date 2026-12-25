<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Affiliate\Affiliate;

class LinktreePage extends Model
{
    protected $fillable = [
        'affiliate_id', 'slug', 'display_name', 'tagline', 'avatar',
        'template', 'font', 'accent_color', 'bg_color', 'social_links', 'is_active',
    ];

    protected $casts = [
        'social_links' => 'array',
        'is_active' => 'boolean',
    ];

    public const TEMPLATES = [
        'dark' => 'Dark Elegant',
        'light' => 'Light Clean',
    ];

    public const FONTS = [
        'default' => 'System Default',
        'poppins' => 'Poppins',
        'playfair' => 'Playfair Display',
        'inter' => 'Inter',
    ];

    public function affiliate()
    {
        return $this->belongsTo(Affiliate::class);
    }

    public function links()
    {
        return $this->hasMany(LinktreeLink::class)->orderBy('position');
    }

    public function activeLinks()
    {
        return $this->hasMany(LinktreeLink::class)->where('is_active', true)->orderBy('position');
    }

    public function getPublicUrlAttribute(): string
    {
        return url('/l/' . $this->slug);
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->display_name) . '&background=c8956c&color=fff&size=120';
    }
}
