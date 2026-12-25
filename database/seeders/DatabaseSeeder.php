<?php

namespace Database\Seeders;

use App\Models\User\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Data awal yang dibutuhkan toko supaya bisa jalan: admin pertama, gudang, distributor internal RayLife,
 * aturan hadiah, dan kategori kebutuhan. Aman dijalankan berulang.
 *
 * Admin pertama dibuat HANYA bila belum ada admin. Atur lewat SEED_ADMIN_EMAIL dan SEED_ADMIN_PASSWORD di .env;
 * tanpa password, dibuatkan password acak yang ditampilkan sekali di layar.
 */
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->seedFirstAdmin();

        $this->call([
            SiteIdentitySeeder::class,
            RaylifeDistributorSeeder::class,
            RewardRuleSeeder::class,
            NeedSeeder::class,
            FafraRankSeeder::class,
            MiraniCatalogSeeder::class,
            BrandCatalogSeeder::class,
            FafraContentSeeder::class,
        ]);
    }

    private function seedFirstAdmin(): void
    {
        if (User::whereIn('role', ['admin', 'super_admin'])->exists()) {
            return;
        }

        $email = env('SEED_ADMIN_EMAIL', 'admin@beautylatory.local');
        $password = env('SEED_ADMIN_PASSWORD') ?: Str::password(16, symbols: false);

        // Email itu sudah punya akun: naikkan perannya saja, password dan datanya dibiarkan
        $existing = User::where('email', $email)->first();
        if ($existing) {
            $existing->forceFill(['role' => 'super_admin'])->save();
            $this->command?->info("Akun {$email} dijadikan admin (password tidak diubah).");

            return;
        }

        $username = 'admin';
        while (User::where('username', $username)->exists()) {
            $username = 'admin'.random_int(10, 999);
        }

        User::unguarded(fn () => User::create([
            'name' => 'Super Admin',
            'username' => $username,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'super_admin',
            'email_verified_at' => now(),
        ]));

        $this->command?->info("Admin dibuat: {$email}".(env('SEED_ADMIN_PASSWORD') ? '' : " / password: {$password} (simpan sekarang, tidak ditampilkan lagi)"));
    }
}
