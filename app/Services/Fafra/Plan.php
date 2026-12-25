<?php

namespace App\Services\Fafra;

/** Pengaturan skema bonus: nilai dari panel admin, dengan config/fafra.php sebagai bawaan. */
class Plan
{
    public static function enabled(): bool
    {
        return (bool) config('fafra.enabled');
    }

    public static function value(string $key): mixed
    {
        return setting('plan_'.$key, config('fafra.plan.'.$key));
    }

    public static function int(string $key): int
    {
        return (int) self::value($key);
    }

    public static function isMargin(): bool
    {
        return self::value('mode') !== 'tiered';
    }
}
