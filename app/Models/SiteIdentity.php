<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class SiteIdentity extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'city_id',
        'city_name',
        'komerce_destination_id',
        'province_name',
        'address',
        'phone',
        'contact_person',
        'is_default',
        'is_active',
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Scope untuk lokasi yang aktif
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope untuk lokasi default
     */
    public function scopeDefault(Builder $query): Builder
    {
        return $query->where('is_default', true);
    }

    /**
     * Get lokasi default (singleton pattern)
     */
    public static function getDefault(): ?self
    {
        return static::where('is_default', true)
            ->where('is_active', true)
            ->first();
    }

    /**
     * Get city ID untuk shipping calculation
     */
    public function getShippingCityIdAttribute(): int
    {
        return (int) $this->city_id;
    }

    /**
     * Get full address untuk display
     */
    public function getFullAddressAttribute(): string
    {
        $parts = array_filter([
            $this->address,
            $this->city_name,
            $this->province_name,
        ]);

        return implode(', ', $parts);
    }

    /**
     * Set sebagai default dan unset default lainnya
     */
    public function setAsDefault(): void
    {
        // Unset semua default lain
        static::where('is_default', true)->update(['is_default' => false]);

        $this->update(['is_default' => true]);
    }
}
