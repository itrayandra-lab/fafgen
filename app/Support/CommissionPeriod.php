<?php

namespace App\Support;

use Carbon\Carbon;
use Carbon\CarbonInterface;

/**
 * Periode komisi affiliate: tanggal 26 (00:00) sampai tanggal 25 bulan berikutnya (23:59:59).
 * Periode diberi kunci "YYYY-MM" menurut bulan tempat periode itu BERAKHIR.
 * Contoh: periode "2026-10" = 26 Sep 2026 00:00 s/d 25 Okt 2026 23:59:59, ditutup 26 Okt.
 */
final class CommissionPeriod
{
    public const CUTOFF_DAY = 25;

    private function __construct(
        public readonly Carbon $start,
        public readonly Carbon $end,
    ) {
    }

    /** Periode yang berakhir pada tanggal 25 bulan $month tahun $year. */
    public static function endingIn(int $year, int $month): self
    {
        $tz = config('app.timezone');
        $end = Carbon::create($year, $month, self::CUTOFF_DAY, 23, 59, 59, $tz);
        $start = Carbon::create($year, $month, 1, 0, 0, 0, $tz)
            ->subMonthNoOverflow()
            ->day(self::CUTOFF_DAY + 1)
            ->startOfDay();

        return new self($start, $end);
    }

    /** Periode yang memuat tanggal tertentu. */
    public static function containing(CarbonInterface $date): self
    {
        $d = Carbon::parse($date->toDateTimeString(), config('app.timezone'));
        $closing = $d->day > self::CUTOFF_DAY
            ? $d->copy()->startOfMonth()->addMonthNoOverflow()
            : $d->copy()->startOfMonth();

        return self::endingIn($closing->year, $closing->month);
    }

    /** Periode yang sedang berjalan. */
    public static function current(): self
    {
        return self::containing(now());
    }

    /** Periode terakhir yang sudah selesai: dipakai sebagai bawaan saat tutup buku. */
    public static function lastEnded(?CarbonInterface $now = null): self
    {
        $n = $now ? Carbon::parse($now->toDateTimeString(), config('app.timezone')) : now();
        $ref = $n->day > self::CUTOFF_DAY
            ? $n->copy()->startOfMonth()
            : $n->copy()->startOfMonth()->subMonthNoOverflow();

        return self::endingIn($ref->year, $ref->month);
    }

    public function key(): string
    {
        return $this->end->format('Y-m');
    }

    public function isClosed(?CarbonInterface $now = null): bool
    {
        return ($now ?? now())->greaterThan($this->end);
    }

    /** Contoh: "26 Sep – 25 Okt 2026" */
    public function label(): string
    {
        return $this->start->copy()->locale('id')->translatedFormat('j M')
            . ' – '
            . $this->end->copy()->locale('id')->translatedFormat('j M Y');
    }
}
