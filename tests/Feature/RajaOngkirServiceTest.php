<?php

namespace Tests\Feature;

use App\Models\SiteIdentity;
use App\Services\RajaOngkirService;
use App\Services\Shipping\ShippingException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Memakai SQLite in-memory dengan tabel minimal (migrasi proyek berisi ALTER khusus MySQL,
 * jadi RefreshDatabase tidak dipakai). Semua panggilan Komerce di-fake: tidak memakai kuota API.
 */
class RajaOngkirServiceTest extends TestCase
{
    private const COST_URL = '*/calculate/domestic-cost';
    private const SEARCH_URL = '*/destination/domestic-destination*';

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
        config([
            'rajaongkir.api_key' => 'test-key',
            'rajaongkir.base_url' => 'https://rajaongkir.komerce.id/api/v1',
            'rajaongkir.origin_destination_id' => 5140,
            'rajaongkir.rate_ttl' => 1800,
            'rajaongkir.stale_ttl' => 604800,
        ]);

        $this->createTables();

        foreach ([['jne', 'REG', 1], ['sicepat', 'BEST', 1], ['jnt', 'EZ', 1], ['pos', 'REG', 0]] as [$courier, $service, $active]) {
            DB::table('shipping_methods')->insert([
                'code' => "{$courier}_" . strtolower($service), 'name' => strtoupper($courier), 'courier' => $courier,
                'service' => $service, 'is_active' => $active, 'sort_order' => 0,
            ]);
        }
    }

    private function createTables(): void
    {
        Schema::create('shipping_methods', function (Blueprint $t) {
            $t->id();
            $t->string('code');
            $t->string('name');
            $t->string('courier');
            $t->string('service')->nullable();
            $t->string('description')->nullable();
            $t->boolean('is_active')->default(true);
            $t->integer('sort_order')->default(0);
            $t->timestamps();
        });
        Schema::create('site_identities', function (Blueprint $t) {
            $t->id();
            $t->string('name')->nullable();
            $t->unsignedBigInteger('komerce_destination_id')->nullable();
            $t->boolean('is_default')->default(false);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('komerce_destinations', function (Blueprint $t) {
            $t->id();
            $t->string('village_code', 20)->unique();
            $t->unsignedBigInteger('komerce_id');
            $t->string('label')->nullable();
            $t->timestamps();
        });
        Schema::create('indonesia_provinces', function (Blueprint $t) {
            $t->id();
            $t->string('code');
            $t->string('name');
        });
        Schema::create('indonesia_cities', function (Blueprint $t) {
            $t->id();
            $t->string('code');
            $t->string('province_code');
            $t->string('name');
        });
        Schema::create('indonesia_districts', function (Blueprint $t) {
            $t->id();
            $t->string('code');
            $t->string('city_code');
            $t->string('name');
        });
        Schema::create('indonesia_villages', function (Blueprint $t) {
            $t->id();
            $t->string('code');
            $t->string('district_code');
            $t->string('name');
            $t->text('meta')->nullable();
        });
    }

    private function service(): RajaOngkirService
    {
        return app(RajaOngkirService::class);
    }

    private function costResponse(): array
    {
        return ['meta' => ['code' => 200, 'status' => 'success'], 'data' => [
            ['name' => 'SiCepat Express', 'code' => 'sicepat', 'service' => 'BEST', 'description' => 'Besok Sampai Tujuan', 'cost' => 13000, 'etd' => '1 day'],
            ['name' => 'SiCepat Express', 'code' => 'sicepat', 'service' => 'HALU', 'description' => 'Harga Mulai Lima Ribu', 'cost' => 7500, 'etd' => '2-4 day'],
            ['name' => 'SiCepat Express', 'code' => 'sicepat', 'service' => 'GOKIL', 'description' => 'Cargo Per Kg (Minimal 10kg)', 'cost' => 183000, 'etd' => '2-4 day'],
            ['name' => 'J&T Express', 'code' => 'jnt', 'service' => 'EZ', 'description' => 'Reguler', 'cost' => 8000, 'etd' => ''],
            ['name' => 'Jalur Nugraha Ekakurir (JNE)', 'code' => 'jne', 'service' => 'CTC', 'description' => 'JNE City Courier', 'cost' => 9000, 'etd' => '1 day'],
            ['name' => 'Jalur Nugraha Ekakurir (JNE)', 'code' => 'jne', 'service' => 'JTR', 'description' => 'JNE Trucking', 'cost' => 40000, 'etd' => '3 day'],
            ['name' => 'Jalur Nugraha Ekakurir (JNE)', 'code' => 'jne', 'service' => 'FREE', 'description' => 'Gratis', 'cost' => 0, 'etd' => '1 day'],
        ]];
    }

    // ── tarif ────────────────────────────────────────────────────────

    public function test_rates_use_one_api_call_for_all_active_couriers_and_filter_non_retail(): void
    {
        Http::fake([self::COST_URL => Http::response($this->costResponse())]);

        $rates = $this->service()->rates(4874, 1000);
        $again = $this->service()->rates(4874, 1000); // dari cache

        $this->assertSame($rates, $again);
        Http::assertSentCount(1);
        Http::assertSent(fn (Request $r) => $r['courier'] === 'jne:jnt:sicepat' // pos nonaktif tidak ikut
            && (int) $r['origin'] === 5140
            && (int) $r['destination'] === 4874
            && (int) $r['weight'] === 1000
            && $r->hasHeader('key', 'test-key'));

        $services = array_map(fn ($r) => $r['code'] . ':' . $r['service'], $rates);
        sort($services);
        $this->assertSame(['jne:CTC', 'jnt:EZ', 'sicepat:BEST', 'sicepat:HALU'], $services);

        $byService = array_column($rates, null, 'service');
        $this->assertSame('1', $byService['CTC']['etd']);       // "1 day" -> "1"
        $this->assertSame('2-4', $byService['HALU']['etd']);    // "2-4 day" -> "2-4"
        $this->assertNull($byService['EZ']['etd']);             // kosong -> null
    }

    public function test_api_failure_without_a_saved_copy_is_reported_not_faked(): void
    {
        Http::fake([self::COST_URL => Http::response(['meta' => ['message' => 'boom']], 500)]);

        try {
            $this->service()->rates(4874, 1000);
            $this->fail('Seharusnya melempar ShippingException');
        } catch (ShippingException $e) {
            $this->assertSame('unavailable', $e->reason);
            $this->assertSame(503, $e->httpStatus());
        }
    }

    public function test_quota_exhausted_gives_a_friendly_message(): void
    {
        Http::fake([self::COST_URL => Http::response(['meta' => ['message' => 'Too Many Requests']], 429)]);

        $this->expectException(ShippingException::class);
        $this->expectExceptionMessage('sibuk');
        $this->service()->rates(4874, 1000);
    }

    public function test_saved_copy_is_used_only_when_the_api_fails(): void
    {
        // TTL segar 0 = salinan segar tidak disimpan, salinan lama (7 hari) tetap tersimpan.
        config(['rajaongkir.rate_ttl' => 0]);
        Http::fake([self::COST_URL => Http::sequence()
            ->push($this->costResponse())
            ->push(['meta' => ['message' => 'down']], 500)]);

        $first = $this->service()->rates(4874, 1000);
        $second = $this->service()->rates(4874, 1000); // API gagal -> pakai salinan lama

        $this->assertSame($first, $second);
        Http::assertSentCount(2);
    }

    public function test_failed_result_is_never_cached(): void
    {
        Http::fake([self::COST_URL => Http::sequence()
            ->push(['meta' => ['message' => 'down']], 500)
            ->push($this->costResponse())]);

        try {
            $this->service()->rates(4874, 1000);
            $this->fail('Panggilan pertama harus gagal');
        } catch (ShippingException) {
        }

        $this->assertNotEmpty($this->service()->rates(4874, 1000)); // panggilan kedua mencoba lagi
    }

    // ── verifikasi di server ─────────────────────────────────────────

    public function test_verify_rate_accepts_the_real_price_and_normalizes_the_choice(): void
    {
        Http::fake([self::COST_URL => Http::response($this->costResponse())]);

        $verified = $this->service()->verifyRate(4874, 1000, 'SICEPAT', 'best', 13000);

        $this->assertSame(['destination_id' => 4874, 'courier' => 'SICEPAT', 'service' => 'BEST', 'cost' => 13000, 'etd' => '1'], $verified);
    }

    public function test_verify_rate_rejects_a_tampered_price(): void
    {
        Http::fake([self::COST_URL => Http::response($this->costResponse())]);

        try {
            $this->service()->verifyRate(4874, 1000, 'sicepat', 'BEST', 0); // pembeli mengubah ongkir jadi 0
            $this->fail('Ongkir palsu harus ditolak');
        } catch (ShippingException $e) {
            $this->assertSame('changed', $e->reason);
            $this->assertStringContainsString('Rp 13.000', $e->getMessage());
        }
    }

    public function test_verify_rate_rejects_unknown_inactive_or_non_retail_choices(): void
    {
        Http::fake([self::COST_URL => Http::response($this->costResponse())]);
        $service = $this->service();

        foreach ([['sicepat', 'NGAWUR'], ['pos', 'REG'], ['jne', 'JTR'], ['grab', 'INSTANT'], ['jne', 'FREE']] as [$courier, $svc]) {
            try {
                $service->verifyRate(4874, 1000, $courier, $svc, 9000);
                $this->fail("{$courier} {$svc} seharusnya ditolak");
            } catch (ShippingException $e) {
                $this->assertSame('invalid', $e->reason, "{$courier} {$svc}");
            }
        }
    }

    public function test_service_switched_off_by_admin_is_rejected(): void
    {
        Http::fake([self::COST_URL => Http::response($this->costResponse())]);
        DB::table('shipping_methods')->insert([
            'code' => 'sicepat_halu', 'name' => 'SiCepat HALU', 'courier' => 'sicepat', 'service' => 'HALU', 'is_active' => 0, 'sort_order' => 0,
        ]);

        $this->expectException(ShippingException::class);
        $this->service()->verifyRate(4874, 1000, 'sicepat', 'HALU', 7500);
    }

    // ── quote (bentuk untuk halaman checkout) ────────────────────────

    public function test_quote_returns_the_checkout_shape_sorted_by_price(): void
    {
        Http::fake([self::COST_URL => Http::response($this->costResponse())]);
        DB::table('komerce_destinations')->insert(['village_code' => '3204102001', 'komerce_id' => 4874]);

        $quote = $this->service()->quote(['village_code' => '3204102001', 'district_code' => '320410'], 1000, 'sicepat');

        $this->assertCount(1, $quote);
        $this->assertSame('sicepat', $quote[0]['code']);
        $this->assertSame(4874, $quote[0]['destination_id']);
        $this->assertSame(['HALU', 'BEST'], array_column($quote[0]['costs'], 'service'));
        $this->assertSame(7500, $quote[0]['costs'][0]['cost'][0]['value']);
    }

    public function test_quote_rejects_a_courier_the_admin_has_not_enabled(): void
    {
        $this->expectException(ShippingException::class);
        $this->service()->quote(['village_code' => '1', 'district_code' => '1'], 1000, 'pos');
    }

    // ── tujuan & asal ────────────────────────────────────────────────

    public function test_destination_is_matched_once_and_remembered(): void
    {
        Http::fake([self::SEARCH_URL => Http::response(['data' => [
            ['id' => 4874, 'label' => 'CIGONDEWAH RAHAYU, BANDUNG KULON, BANDUNG, JAWA BARAT, 40215', 'subdistrict_name' => 'CIGONDEWAH RAHAYU', 'district_name' => 'BANDUNG KULON', 'city_name' => 'BANDUNG', 'province_name' => 'JAWA BARAT', 'zip_code' => '40215'],
            ['id' => 5140, 'label' => 'MARGAASIH, MARGAASIH, BANDUNG, JAWA BARAT, 40215', 'subdistrict_name' => 'MARGAASIH', 'district_name' => 'MARGAASIH', 'city_name' => 'BANDUNG', 'province_name' => 'JAWA BARAT', 'zip_code' => '40215'],
        ]])]);

        $loc = ['village_code' => '3204102001', 'village' => 'MARGAASIH', 'district_code' => '320410', 'district' => 'MARGAASIH', 'city' => 'KABUPATEN BANDUNG', 'province' => 'JAWA BARAT', 'zip' => '40215'];

        $this->assertSame(5140, $this->service()->resolveDestinationId($loc));
        $this->assertSame(5140, $this->service()->resolveDestinationId($loc));

        Http::assertSentCount(1); // pemetaan kedua dibaca dari database
        $this->assertSame(5140, (int) DB::table('komerce_destinations')->where('village_code', '3204102001')->value('komerce_id'));
    }

    public function test_unmatched_destination_is_invalid_and_not_saved(): void
    {
        Http::fake([self::SEARCH_URL => Http::response(['data' => [
            ['id' => 1, 'subdistrict_name' => 'LAIN', 'district_name' => 'LAIN', 'city_name' => 'X', 'province_name' => 'Y', 'zip_code' => '11111'],
        ]])]);

        try {
            $this->service()->resolveDestinationId(['village_code' => '9', 'village' => 'NAMA', 'district_code' => '9', 'district' => 'KECAMATAN', 'zip' => '40215']);
            $this->fail('Seharusnya tidak dikenali');
        } catch (ShippingException $e) {
            $this->assertSame('invalid', $e->reason);
        }

        Http::assertSentCount(2); // pencarian nama, lalu cadangan lewat kode pos
        $this->assertSame(0, DB::table('komerce_destinations')->count());
    }

    public function test_destination_names_come_from_the_local_database(): void
    {
        DB::table('indonesia_provinces')->insert(['code' => '32', 'name' => 'JAWA BARAT']);
        DB::table('indonesia_cities')->insert(['code' => '3204', 'province_code' => '32', 'name' => 'KABUPATEN BANDUNG']);
        DB::table('indonesia_districts')->insert(['code' => '320410', 'city_code' => '3204', 'name' => 'MARGAASIH']);
        DB::table('indonesia_villages')->insert(['code' => '3204102001', 'district_code' => '320410', 'name' => 'MARGAASIH', 'meta' => '{"pos":"40215"}']);

        $loc = $this->service()->destinationFromLocal('1', null);
        $this->assertSame(['3204102001', 'MARGAASIH', '320410', 'MARGAASIH', 'KABUPATEN BANDUNG', 'JAWA BARAT', '40215'], [
            $loc['village_code'], $loc['village'], $loc['district_code'], $loc['district'], $loc['city'], $loc['province'], $loc['zip'],
        ]);

        $districtOnly = $this->service()->destinationFromLocal(null, '320410');
        $this->assertNull($districtOnly['village']);
        $this->assertSame('MARGAASIH', $districtOnly['district']);

        $this->expectException(ShippingException::class);
        $this->service()->destinationFromLocal(null, null);
    }

    public function test_origin_prefers_the_warehouse_row_over_config_and_never_guesses(): void
    {
        $this->assertSame(5140, $this->service()->originId()); // dari config

        SiteIdentity::create(['name' => 'Gudang', 'komerce_destination_id' => 5138, 'is_default' => true, 'is_active' => true]);
        $this->assertSame(5138, $this->service()->originId());

        SiteIdentity::query()->delete();
        config(['rajaongkir.origin_destination_id' => null]);

        $this->expectException(ShippingException::class);
        $this->service()->originId();
    }
}
