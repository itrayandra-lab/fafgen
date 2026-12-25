<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingMethod extends Model
{
    protected $fillable = [
        'code',
        'name',
        'courier',
        'service',
        'description',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    /**
     * Get list of active courier codes (for RajaOngkir API)
     */
    public static function activeCourierCodes(): array
    {
        return static::active()->pluck('courier')->unique()->toArray();
    }

    /**
     * Get all active courier codes grouped
     */
    public static function activeCourierGroups(): array
    {
        return static::active()
            ->orderBy('sort_order')
            ->get()
            ->groupBy('courier')
            ->map(function ($group) {
                return [
                    'courier' => $group->first()->courier,
                    'name' => $group->first()->name,
                    'services' => $group->filter(fn($m) => $m->service)->map(fn($m) => $m->only(['code', 'name', 'service']))->values()->toArray(),
                ];
            })
            ->values()
            ->toArray();
    }
}
