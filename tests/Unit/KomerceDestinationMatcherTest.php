<?php

namespace Tests\Unit;

use App\Services\Shipping\KomerceDestinationMatcher;
use PHPUnit\Framework\TestCase;

class KomerceDestinationMatcherTest extends TestCase
{
    /** Hasil nyata pencarian Komerce "40215": kode pos sama dipakai beberapa kecamatan, urutan tidak menurut kecocokan. */
    private function candidates(): array
    {
        return [
            ['id' => 4874, 'subdistrict_name' => 'CIGONDEWAH RAHAYU', 'district_name' => 'BANDUNG KULON', 'city_name' => 'BANDUNG', 'province_name' => 'JAWA BARAT', 'zip_code' => '40215'],
            ['id' => 4876, 'subdistrict_name' => 'GEMPOLSARI', 'district_name' => 'BANDUNG KULON', 'city_name' => 'BANDUNG', 'province_name' => 'JAWA BARAT', 'zip_code' => '40215'],
            ['id' => 5140, 'subdistrict_name' => 'MARGAASIH', 'district_name' => 'MARGAASIH', 'city_name' => 'BANDUNG', 'province_name' => 'JAWA BARAT', 'zip_code' => '40215'],
            ['id' => 5026, 'subdistrict_name' => 'MARGAASIH', 'district_name' => 'CICALENGKA', 'city_name' => 'BANDUNG', 'province_name' => 'JAWA BARAT', 'zip_code' => '40395'],
            ['id' => 5138, 'subdistrict_name' => 'CIGONDEWAH HILIR', 'district_name' => 'MARGAASIH', 'city_name' => 'BANDUNG', 'province_name' => 'JAWA BARAT', 'zip_code' => '40214'],
        ];
    }

    public function test_picks_the_village_in_the_right_district_not_the_first_result(): void
    {
        $best = (new KomerceDestinationMatcher())->pickBest($this->candidates(), [
            'village' => 'MARGAASIH',
            'district' => 'MARGAASIH',
            'city' => 'KABUPATEN BANDUNG',
            'province' => 'JAWA BARAT',
            'zip' => '40215',
        ]);

        $this->assertSame(5140, $best['id']);
    }

    public function test_same_village_name_in_another_district_is_told_apart(): void
    {
        $best = (new KomerceDestinationMatcher())->pickBest($this->candidates(), [
            'village' => 'Margaasih',
            'district' => 'Cicalengka',
            'city' => 'Bandung',
            'zip' => '40395',
        ]);

        $this->assertSame(5026, $best['id']);
    }

    public function test_city_prefix_kota_is_ignored_when_matching(): void
    {
        $best = (new KomerceDestinationMatcher())->pickBest($this->candidates(), [
            'village' => 'GEMPOLSARI',
            'district' => 'BANDUNG KULON',
            'city' => 'KOTA BANDUNG',
            'province' => 'JAWA BARAT',
            'zip' => '40215',
        ]);

        $this->assertSame(4876, $best['id']);
    }

    public function test_without_a_village_any_subdistrict_of_the_district_is_acceptable(): void
    {
        $best = (new KomerceDestinationMatcher())->pickBest($this->candidates(), [
            'district' => 'MARGAASIH',
            'city' => 'KABUPATEN BANDUNG',
        ]);

        $this->assertSame('MARGAASIH', $best['district_name']);
    }

    public function test_returns_null_when_nothing_is_convincing(): void
    {
        $matcher = new KomerceDestinationMatcher();

        // Kecamatan tidak ada di hasil.
        $this->assertNull($matcher->pickBest($this->candidates(), ['village' => 'X', 'district' => 'TIDAK ADA', 'zip' => '99999']));
        // Hanya kota yang sama: tidak cukup.
        $this->assertNull($matcher->pickBest($this->candidates(), ['district' => 'LAIN', 'city' => 'BANDUNG', 'province' => 'JAWA BARAT']));
        $this->assertNull($matcher->pickBest([], ['district' => 'MARGAASIH']));
    }

    public function test_accepts_matching_village_and_zip_even_if_district_spelling_differs(): void
    {
        $best = (new KomerceDestinationMatcher())->pickBest($this->candidates(), [
            'village' => 'MARGAASIH',
            'district' => 'MARGA ASIH',
            'zip' => '40215',
        ]);

        $this->assertSame(5140, $best['id']);
    }
}
