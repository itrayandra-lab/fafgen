<?php

namespace App\Models\Fafra;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Tier extends Model
{
    protected $table = 'tiers';

    protected $guarded = ['id'];

    public static function byLevel(): Collection
    {
        return static::orderBy('level')->get()->keyBy('level');
    }

    public function isRank(): bool
    {
        return $this->level >= (int) config('fafra.leader_level');
    }

    /** Syarat peringkat dalam kalimat, dari angka yang tersimpan. */
    public function requirement(Collection $tiers): string
    {
        $n = fn (int $v) => number_format($v, 0, ',', '.');
        $leg = fn (int $count, int $level) => $count.' kaki '.($tiers->firstWhere('level', $level)?->name ?? 'level '.$level);
        $parts = [];
        if ($this->leg2_count) {
            $parts[] = $leg($this->leg2_count, $this->leg2_level);
            if ($this->leg_count > $this->leg2_count) {
                $parts[] = $leg($this->leg_count - $this->leg2_count, $this->leg_level);
            }
        } elseif ($this->leg_count) {
            $parts[] = $leg($this->leg_count, $this->leg_level);
        } elseif ($this->min_points) {
            $parts[] = 'akumulasi '.$n((int) $this->min_points).' TP (pribadi + grup)';
        }

        return $parts ? implode(' + ', $parts) : 'Saat mendaftar';
    }
}
