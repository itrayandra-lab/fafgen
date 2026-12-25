<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AffiliateSettings extends Model
{
    protected $table = 'settings';

    protected $fillable = [
        'key',
        'value',
        'group',
        'type',
        'label',
        'description',
    ];

    public const GROUP_COMMISSION = 'commission';
    public const GROUP_TIER = 'tier';
    public const GROUP_SYSTEM = 'system';

    public static function get($key, $default = null)
    {
        $setting = static::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    public static function set($key, $value, $group = 'general')
    {
        return static::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group]
        );
    }

    public static function allByGroup($group)
    {
        return static::where('group', $group)->get();
    }
}
