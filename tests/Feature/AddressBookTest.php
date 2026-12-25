<?php

namespace Tests\Feature;

use App\Models\User\User;
use App\Models\User\UserAddress;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AddressBookTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Schema::create('users', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('email')->nullable(); $t->string('password')->nullable(); $t->timestamps();
        });
        Schema::create('user_addresses', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id');
            $t->string('label')->nullable();
            $t->string('recipient_name');
            $t->string('phone');
            $t->text('street')->nullable();
            $t->string('address')->nullable();
            $t->string('province_name')->nullable(); $t->string('city_name')->nullable();
            $t->string('district')->nullable(); $t->string('village')->nullable();
            $t->string('postal_code')->nullable(); $t->text('notes')->nullable();
            $t->string('province_code')->nullable(); $t->string('city_code')->nullable(); $t->string('district_code')->nullable(); $t->string('village_code')->nullable();
            $t->boolean('is_default')->default(false);
            $t->timestamps();
        });
    }

    private function user(string $n = 'Bu Sari'): User
    {
        return User::unguarded(fn () => User::create(['name' => $n, 'email' => $n . '@t.id', 'password' => Hash::make('x')]));
    }

    private function payload(array $o = []): array
    {
        return $o + [
            'label' => 'Rumah', 'recipient_name' => 'Bu Sari', 'phone' => '081234567890',
            'street' => 'Jl. Melati No. 5 RT 02/03', 'address' => '',
            'province_name' => 'Jawa Barat', 'city_name' => 'Bandung', 'district_name' => 'Coblong', 'village_name' => 'Dago',
            'district' => '320401', 'village' => '1', 'postal_code' => '40135',
        ];
    }

    public function test_the_first_address_becomes_the_default_and_patokan_is_optional(): void
    {
        $u = $this->user();

        $this->actingAs($u)->post(route('profile.addresses.store'), $this->payload())->assertSessionHasNoErrors();

        $a = UserAddress::first();
        $this->assertTrue($a->is_default);
        $this->assertSame('Jl. Melati No. 5 RT 02/03', $a->street);   // jalan di kolom jalan, bukan kolom patokan
        $this->assertNull($a->address);
    }

    public function test_the_limit_is_five_and_the_message_says_what_to_do(): void
    {
        $u = $this->user();
        foreach (range(1, 5) as $i) {
            $this->actingAs($u)->post(route('profile.addresses.store'), $this->payload(['label' => "A$i"]));
        }
        $this->assertSame(5, $u->addresses()->count());

        $res = $this->actingAs($u)->post(route('profile.addresses.store'), $this->payload(['label' => 'A6']));

        $this->assertSame(5, $u->addresses()->count());
        $this->assertStringContainsString('batas maksimal', session('error'));
    }

    public function test_an_address_can_be_edited_and_only_by_its_owner(): void
    {
        $u = $this->user();
        $this->actingAs($u)->post(route('profile.addresses.store'), $this->payload());
        $a = UserAddress::first();

        $this->actingAs($u)->put(route('profile.addresses.update', $a->id), $this->payload(['street' => 'Jl. Mawar No. 9', 'address' => 'dekat masjid']))
            ->assertSessionHasNoErrors();
        $this->assertSame('Jl. Mawar No. 9', $a->fresh()->street);
        $this->assertSame('dekat masjid', $a->fresh()->address);

        $other = $this->user('Orang Lain');
        $this->actingAs($other)->put(route('profile.addresses.update', $a->id), $this->payload(['street' => 'Dibajak']))->assertNotFound();
        $this->actingAs($other)->delete(route('profile.addresses.delete', $a->id))->assertNotFound();
        $this->assertSame('Jl. Mawar No. 9', $a->fresh()->street);
    }

    public function test_deleting_the_default_promotes_another_and_a_wrong_id_never_clears_the_default(): void
    {
        $u = $this->user();
        $this->actingAs($u)->post(route('profile.addresses.store'), $this->payload(['label' => 'Rumah']));
        $this->actingAs($u)->post(route('profile.addresses.store'), $this->payload(['label' => 'Kantor']));
        $default = UserAddress::where('label', 'Rumah')->first();
        $other = UserAddress::where('label', 'Kantor')->first();
        $this->assertTrue($default->is_default);

        $this->actingAs($u)->post(route('profile.addresses.set-default', 9999))->assertNotFound();
        $this->assertTrue($default->fresh()->is_default);          // dulu semua alamat utama terhapus

        $this->actingAs($u)->delete(route('profile.addresses.delete', $default->id));
        $this->assertTrue($other->fresh()->is_default);            // otomatis menjadi alamat utama
    }

    public function test_old_profile_addresses_are_moved_to_the_street_column(): void
    {
        $u = $this->user();
        DB::table('user_addresses')->insert(['user_id' => $u->id, 'recipient_name' => 'X', 'phone' => '0812', 'address' => 'Jl. Lama No. 1', 'created_at' => now(), 'updated_at' => now()]);

        (require base_path('database/migrations/2026_10_31_010000_backfill_user_address_street.php'))->up();

        $a = UserAddress::first();
        $this->assertSame('Jl. Lama No. 1', $a->street);
        $this->assertNull($a->address);
    }
}
