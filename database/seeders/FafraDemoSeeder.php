<?php

namespace Database\Seeders;

use App\Models\Affiliate\Affiliate;
use App\Models\Distributor\Distributor;
use App\Models\Dropship\Dropshipper;
use App\Models\Ecommerce\Product;
use App\Models\Fafra\PointReward;
use App\Models\User\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/** Data contoh untuk dicoba di komputer sendiri. Jangan dijalankan di server. */
class FafraDemoSeeder extends Seeder
{
    public const PASSWORD = 'coba-fafra-lokal';

    public function run(): void
    {
        abort_unless(app()->environment('local'), 403);

        $make = function (string $key, string $name, ?Affiliate $sponsor = null, string $role = 'user') {
            $user = User::firstOrNew(['email' => "{$key}@fafra.test"]);
            $user->forceFill(['name' => $name, 'username' => $key, 'password' => self::PASSWORD, 'role' => $role,
                'active_mode' => $role === 'user' ? 'affiliate' : 'customer'])->save();

            return $role === 'user' ? Affiliate::firstOrCreate(['user_id' => $user->id], ['parent_id' => $sponsor?->id, 'tier' => 'affiliate',
                'referral_code' => strtoupper(strlen($key) > 14 ? 'C-'.substr(md5($key), 0, 10) : $key).'-FF', 'status' => 'active']) : null;
        };

        $leader = $make('rina', 'Demo Rina');
        $make('sari', 'Demo Sari', $leader);
        $make('dewi', 'Demo Dewi', $leader);
        $make('admin-demo', 'Demo Admin', role: 'super_admin');
        // Distributor, karyawan, dan dropshipper contoh.
        $make('dina', 'Demo Dina');
        $dina = User::where('username', 'dina')->first();
        $distributor = Distributor::firstOrCreate(['user_id' => $dina->id], ['referral_code' => 'DINA-DS', 'status' => 'active']);
        $dina->affiliate->update(['tier' => 'distributor', 'distributor_id' => $distributor->id]);
        $dina->forceFill(['active_mode' => 'distributor'])->save();

        foreach (['karyawan' => ['Demo Karyawan', 'employee'], 'dropship' => ['Demo Dropship', 'user']] as $key => [$name, $role]) {
            $user = User::firstOrNew(['email' => "{$key}@fafra.test"]);
            $user->forceFill(['name' => $name, 'username' => $key, 'password' => self::PASSWORD, 'role' => $role,
                'erp_employee_id' => $role === 'employee' ? 'FAFGEN-001' : null,
                'active_mode' => $role === 'employee' ? 'employee' : 'dropshipper'])->save();
        }
        Dropshipper::firstOrCreate(['user_id' => User::where('username', 'dropship')->value('id')],
            ['dropshipper_code' => 'DS-DEMO', 'store_name' => 'Toko Demo', 'discount_percent' => 15, 'status' => 'active', 'approved_at' => now()]);
        PointReward::firstOrCreate(['name' => 'Pouch FAFGEN'], ['points' => 100, 'stock' => 20]);

        // Mitra contoh untuk direktori Cari Mitra, tampil setelah persetujuan.
        foreach ([['Jawa Barat', 'Bandung'], ['Jawa Barat', 'Bekasi'], ['Jawa Barat', 'Bogor'], ['DKI Jakarta', 'Jakarta Selatan'], ['DKI Jakarta', 'Jakarta Timur'], ['Banten', 'Tangerang'],
            ['Jawa Tengah', 'Semarang'], ['DI Yogyakarta', 'Yogyakarta'], ['Jawa Timur', 'Surabaya'], ['Jawa Timur', 'Malang'], ['Sumatera Utara', 'Medan'], ['Sumatera Selatan', 'Palembang'],
            ['Kalimantan Timur', 'Balikpapan'], ['Sulawesi Selatan', 'Makassar'], ['Bali', 'Denpasar']] as [$province, $city]) {
            $make('contoh-'.Str::slug($city), "Contoh Mitra {$city}", $leader)->update(['province' => $province, 'city' => $city, 'listed_in_finder' => true]);
        }

        // Harga promo contoh (mengikuti cuplikan toko Shopee Mirani); ubah di Admin > Produk.
        foreach (['mirani-hydra-luminous-night-cream-10-g' => 112770, 'mirani-skin-balancing-essence-toner-100-ml' => 102030, 'mirani-hydrating-milk-cleanser-100-ml' => 115072,
            'mirani-acne-care-uv-sunscreen-15-ml' => 129350, 'mirani-acne-care-series-isi-5' => 539000, 'mirani-luminous-series-isi-4' => 359000, 'pouch-mirani-travel-size' => 39000] as $slug => $promo) {
            Product::where('slug', $slug)->whereNull('discount_price')->update(['discount_price' => $promo]);
        }
    }
}
