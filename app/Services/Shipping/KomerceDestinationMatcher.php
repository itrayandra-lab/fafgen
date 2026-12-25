<?php

namespace App\Services\Shipping;

/**
 * Memilih tujuan Komerce yang benar dari hasil pencarian.
 *
 * Hasil `domestic-destination?search=` tidak berurutan menurut kecocokan (mis. kode pos 40215 mengembalikan
 * Cigondewah Rahayu lebih dulu daripada Margaasih), jadi hasil pertama tidak boleh dipakai begitu saja.
 * Kandidat dinilai dari nama kelurahan, kecamatan, kota, provinsi, dan kode pos.
 */
class KomerceDestinationMatcher
{
    private const W_VILLAGE = 4;
    private const W_DISTRICT = 4;
    private const W_ZIP = 2;
    private const W_CITY = 2;
    private const W_PROVINCE = 1;

    /**
     * @param array<int, array<string, mixed>> $candidates hasil Komerce: id, subdistrict_name, district_name, city_name, province_name, zip_code
     * @param array{village?: ?string, district?: ?string, city?: ?string, province?: ?string, zip?: ?string} $target
     * @return array<string, mixed>|null kandidat terbaik, atau null bila tidak ada yang meyakinkan
     */
    public function pickBest(array $candidates, array $target): ?array
    {
        $village = $this->name($target['village'] ?? null);
        $district = $this->name($target['district'] ?? null);
        $city = $this->city($target['city'] ?? null);
        $province = $this->name($target['province'] ?? null);
        $zip = $this->digits($target['zip'] ?? null);

        $best = null;
        $bestScore = 0;

        foreach ($candidates as $candidate) {
            if (!isset($candidate['id'])) {
                continue;
            }

            $villageMatch = $village !== '' && $this->name($candidate['subdistrict_name'] ?? null) === $village;
            $districtMatch = $district !== '' && $this->name($candidate['district_name'] ?? null) === $district;
            $zipMatch = $zip !== '' && $this->digits($candidate['zip_code'] ?? null) === $zip;

            // Syarat minimum: kecamatan cocok, atau kelurahan dan kode pos sama-sama cocok.
            if (!$districtMatch && !($villageMatch && $zipMatch)) {
                continue;
            }

            $score = 0;
            $score += $villageMatch ? self::W_VILLAGE : 0;
            $score += $districtMatch ? self::W_DISTRICT : 0;
            $score += $zipMatch ? self::W_ZIP : 0;
            $score += ($city !== '' && $this->city($candidate['city_name'] ?? null) === $city) ? self::W_CITY : 0;
            $score += ($province !== '' && $this->name($candidate['province_name'] ?? null) === $province) ? self::W_PROVINCE : 0;

            if ($score > $bestScore) {
                $best = $candidate;
                $bestScore = $score;
            }
        }

        return $best;
    }

    private function name(?string $value): string
    {
        $value = strtoupper(trim((string) $value));
        $value = preg_replace('/[^A-Z0-9 ]+/', ' ', $value);

        return trim(preg_replace('/\s+/', ' ', $value));
    }

    /** Nama kota tanpa awalan KOTA / KABUPATEN / KAB (Komerce menulis "BANDUNG" untuk keduanya). */
    private function city(?string $value): string
    {
        $value = $this->name($value);

        return trim(preg_replace('/^(KOTA ADM|KOTA|KABUPATEN|KAB)\s+/', '', $value));
    }

    private function digits(mixed $value): string
    {
        return preg_replace('/\D+/', '', (string) $value);
    }
}
