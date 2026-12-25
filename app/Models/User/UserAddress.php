<?php

namespace App\Models\User;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserAddress extends Model
{
    /** Alamat tersimpan maksimal per pengguna. Lebih dari itu: ubah atau hapus yang lama. */
    public const MAX_PER_USER = 5;

    protected $fillable = [
        'user_id', 'label', 'recipient_name', 'phone', 'street', 'address',
        'province_name', 'city_name',
        'district', 'village',
        'postal_code', 'notes',
        'is_default',
        // Legacy fields (nullable for backward compatibility)
        'province_code', 'city_code', 'district_code', 'village_code',
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getFullAddressAttribute(): string
    {
        return implode(', ', array_filter([
            $this->street,
            $this->village,
            $this->district,
            $this->city_name,
            $this->province_name,
            $this->postal_code,
        ]));
    }

    // Helper accessor for backward compatibility
    public function getProvinceAttribute()
    {
        return $this->province_name;
    }

    public function getCityAttribute()
    {
        return $this->city_name;
    }
}
