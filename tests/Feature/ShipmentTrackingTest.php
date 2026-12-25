<?php

namespace Tests\Feature;

use App\Models\Ecommerce\Order;
use App\Models\User\User;
use App\Services\Shipping\ShipmentTracker;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ShipmentTrackingTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        config(['rajaongkir.api_key' => 'kunci-uji', 'rajaongkir.base_url' => 'https://komerce.test/api/v1']);

        Schema::create('users', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('email')->nullable(); $t->string('role')->default('user'); $t->string('password')->nullable(); $t->timestamps();
        });
        Schema::create('orders', function (Blueprint $t) {
            $t->id(); $t->string('order_number')->nullable(); $t->unsignedBigInteger('user_id')->nullable();
            $t->string('status')->default('pending_payment'); $t->string('payment_status')->default('unpaid');
            $t->string('shipping_courier')->nullable(); $t->string('shipping_service')->nullable(); $t->string('shipping_awb')->nullable();
            $t->string('phone')->nullable(); $t->timestamp('shipped_at')->nullable(); $t->timestamp('delivered_at')->nullable(); $t->timestamps();
        });
    }

    private function shipped(array $o = []): Order
    {
        $u = User::unguarded(fn () => User::create(['name' => 'Bu Sari', 'email' => 's@s.id', 'password' => Hash::make('x')]));

        return Order::unguarded(fn () => Order::create($o + [
            'order_number' => 'RL-T1', 'user_id' => $u->id, 'status' => 'shipped', 'payment_status' => 'paid', 'shipping_courier' => 'jne',
            'shipping_service' => 'REG', 'shipping_awb' => 'CGK123', 'phone' => '081234567890', 'shipped_at' => now(), 'created_at' => now()->subDays(5),
        ]));
    }

    private function body(bool $delivered, array $manifest): array
    {
        return ['meta' => ['code' => 200, 'status' => 'success'], 'data' => [
            'delivered' => $delivered,
            'summary' => ['status' => $delivered ? 'DELIVERED' : 'ON PROCESS'],
            'delivery_status' => ['status' => $delivered ? 'DELIVERED' : 'ON PROCESS', 'pod_receiver' => $delivered ? 'SUAMI' : null],
            'manifest' => $manifest,
        ]];
    }

    public function test_an_in_transit_package_shows_events_newest_first_and_sends_the_phone_digits_for_jne(): void
    {
        $sent = null;
        Http::fake(function ($request) use (&$sent) {
            $sent = $request;
            return Http::response($this->body(false, [
                ['manifest_description' => 'Paket diterima di gudang Jakarta', 'manifest_date' => now()->subDays(4)->toDateString(), 'manifest_time' => '09:10', 'city_name' => 'Jakarta'],
                ['manifest_description' => 'Paket dibawa kurir ke Bandung', 'manifest_date' => now()->subDays(3)->toDateString(), 'manifest_time' => '14:00', 'city_name' => 'Bandung'],
            ]));
        });

        $r = (new ShipmentTracker())->track($this->shipped());

        $this->assertTrue($r['ok']);
        $this->assertFalse($r['delivered']);
        $this->assertSame('Sedang dalam perjalanan', $r['status']);
        $this->assertSame('Paket dibawa kurir ke Bandung', $r['events'][0]['description']);     // terbaru di atas
        $this->assertSame('kunci-uji', $sent->header('key')[0]);
        $this->assertStringContainsString('awb=CGK123', $sent->url());
        $this->assertStringContainsString('courier=jne', $sent->url());
        $this->assertStringContainsString('last_phone_number=67890', $sent->body());             // 5 digit terakhir HP penerima
    }

    public function test_a_delivered_package_marks_the_order_finished_automatically(): void
    {
        Http::fake(['komerce.test/*' => Http::response($this->body(true, [
            ['manifest_description' => 'Diterima oleh SUAMI', 'manifest_date' => now()->subDay()->toDateString(), 'manifest_time' => '10:00', 'city_name' => 'Bandung'],
        ]))]);
        $o = $this->shipped();

        $r = (new ShipmentTracker())->syncOrder($o);

        $this->assertTrue($r['delivered']);
        $this->assertSame('Paket sudah diterima', $r['status']);
        $this->assertSame('SUAMI', $r['receiver']);
        $this->assertSame('delivered', $o->fresh()->status);
        $this->assertNotNull($o->fresh()->delivered_at);
    }

    public function test_a_journey_older_than_the_order_is_treated_as_a_wrong_resi_and_never_completes_the_order(): void
    {
        Http::fake(['komerce.test/*' => Http::response($this->body(true, [
            ['manifest_description' => 'Diterima oleh ULFI', 'manifest_date' => '2026-08-20', 'manifest_time' => '14:37', 'city_name' => 'Soreang'],
            ['manifest_description' => 'Paket dijemput', 'manifest_date' => '2026-08-19', 'manifest_time' => '20:50', 'city_name' => 'Balaraja'],
        ]))]);
        $o = $this->shipped();

        $r = (new ShipmentTracker())->syncOrder($o);

        $this->assertFalse($r['ok']);
        $this->assertTrue($r['invalid']);
        $this->assertSame([], $r['events']);
        $this->assertStringContainsString('nomor resinya kemungkinan salah', $r['message']);
        $this->assertSame('shipped', $o->fresh()->status);
    }

    public function test_an_unknown_awb_gives_a_friendly_message_not_an_error(): void
    {
        Http::fake(['komerce.test/*' => Http::response(['meta' => ['code' => 404], 'data' => null], 404)]);

        $r = (new ShipmentTracker())->track($this->shipped());

        $this->assertFalse($r['ok']);
        $this->assertStringContainsString('belum dikenali kurir', $r['message']);
    }

    public function test_when_the_api_is_down_the_last_known_status_is_still_shown(): void
    {
        $o = $this->shipped();
        Http::fake(['komerce.test/*' => Http::response($this->body(false, [
            ['manifest_description' => 'Paket di gudang', 'manifest_date' => now()->subDays(4)->toDateString(), 'manifest_time' => '09:10', 'city_name' => 'Jakarta'],
        ]))]);
        (new ShipmentTracker())->track($o);                          // tersimpan

        Cache::forget("track:{$o->id}:CGK123");                      // cache segar habis
        Http::fake(['komerce.test/*' => Http::response('error', 500)]);

        $r = (new ShipmentTracker())->track($o);

        $this->assertTrue($r['ok']);
        $this->assertSame('Paket di gudang', $r['events'][0]['description']);
    }

    public function test_orders_without_a_resi_or_with_an_unsupported_courier_do_not_call_the_api(): void
    {
        Http::fake();

        $none = (new ShipmentTracker())->track($this->shipped(['shipping_awb' => null, 'order_number' => 'A']));
        $weird = (new ShipmentTracker())->track($this->shipped(['shipping_courier' => 'kurirlokal', 'order_number' => 'B']));

        $this->assertFalse($none['ok']);
        $this->assertFalse($weird['ok']);
        Http::assertNothingSent();
    }

    public function test_a_customer_can_only_track_their_own_order(): void
    {
        Http::fake(['komerce.test/*' => Http::response($this->body(false, []))]);
        $o = $this->shipped();
        $other = User::unguarded(fn () => User::create(['name' => 'Orang Lain', 'email' => 'x@x.id', 'password' => Hash::make('x')]));

        $this->actingAs($other)->getJson(route('orders.track', $o->order_number))->assertNotFound();
        $this->actingAs(User::find($o->user_id))->getJson(route('orders.track', $o->order_number))->assertOk()->assertJsonPath('ok', true);
    }
}
