<?php

namespace Tests\Feature;

use App\Models\User\User;
use App\Services\GoogleAccountService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/** Login/daftar dengan Google: tanpa kode tambahan, aman, dan tidak ada password yang bisa ditebak. */
class GoogleAccountServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('username')->nullable();
            $t->string('email')->nullable();
            $t->timestamp('email_verified_at')->nullable();
            $t->string('google_id')->nullable();
            $t->string('avatar_url')->nullable();
            $t->string('role')->default('user');
            $t->string('password')->nullable();
            $t->boolean('password_is_set')->default(true);
            $t->string('phone')->nullable();
            $t->timestamps();
        });
    }

    private function service(): GoogleAccountService
    {
        return app(GoogleAccountService::class);
    }

    public function test_new_google_user_gets_an_account_and_is_logged_in_without_any_extra_code(): void
    {
        [$user, $isNew] = $this->service()->resolve('g-1', 'Ibu.Sari@Gmail.com', true, 'Ibu Sari', 'https://x/avatar.jpg');

        $this->assertTrue($isNew);
        $this->assertSame('ibu.sari@gmail.com', $user->email);
        $this->assertSame('ibusari', $user->username);
        $this->assertSame('user', $user->role);
        $this->assertSame('g-1', $user->google_id);
        $this->assertNotNull($user->email_verified_at); // Google sudah memverifikasi
        $this->assertFalse((bool) $user->password_is_set);
        $this->assertTrue($user->isGoogleOnly());
    }

    public function test_the_password_of_a_google_account_is_random_and_not_the_old_public_placeholder(): void
    {
        [$a] = $this->service()->resolve('g-1', 'a@gmail.com', true, 'A', null);
        [$b] = $this->service()->resolve('g-2', 'b@gmail.com', true, 'B', null);

        $this->assertFalse(Hash::check(GoogleAccountService::LEGACY_PLACEHOLDER, $a->password));
        $this->assertFalse(Hash::check(GoogleAccountService::LEGACY_PLACEHOLDER, $b->password));
        $this->assertFalse(Hash::check($a->email, $a->password));
        $this->assertNotSame($a->password, $b->password);
    }

    public function test_existing_account_with_the_same_email_is_linked_not_duplicated(): void
    {
        $existing = User::unguarded(fn () => User::create(['name' => 'Bapak Budi', 'email' => 'budi@gmail.com', 'password' => 'rahasia-dia', 'username' => 'budi']));

        [$user, $isNew] = $this->service()->resolve('g-9', 'BUDI@gmail.com', true, 'Budi G', 'https://x/b.jpg');

        $this->assertFalse($isNew);
        $this->assertSame($existing->id, $user->id);
        $this->assertSame('g-9', $user->fresh()->google_id);
        $this->assertSame('Bapak Budi', $user->fresh()->name);               // data lama tidak ditimpa
        $this->assertTrue(Hash::check('rahasia-dia', $user->fresh()->password)); // password lama tetap bisa dipakai
        $this->assertTrue((bool) $user->fresh()->password_is_set);
        $this->assertFalse($user->fresh()->isGoogleOnly());
        $this->assertSame(1, User::count());
    }

    public function test_returning_google_user_is_found_by_google_id_even_if_the_email_changed(): void
    {
        [$first] = $this->service()->resolve('g-1', 'lama@gmail.com', true, 'X', null);

        [$again, $isNew] = $this->service()->resolve('g-1', 'baru@gmail.com', true, 'X', null);

        $this->assertFalse($isNew);
        $this->assertSame($first->id, $again->id);
        $this->assertSame(1, User::count());
    }

    public function test_unverified_google_email_is_refused(): void
    {
        $this->expectException(\DomainException::class);
        $this->expectExceptionMessage('belum terverifikasi');
        $this->service()->resolve('g-1', 'x@gmail.com', false, 'X', null);
    }

    public function test_missing_email_is_refused(): void
    {
        $this->expectException(\DomainException::class);
        $this->service()->resolve('g-1', null, true, 'X', null);
    }

    public function test_an_account_already_tied_to_a_different_google_account_is_not_taken_over(): void
    {
        User::unguarded(fn () => User::create(['name' => 'Pemilik', 'email' => 'p@gmail.com', 'google_id' => 'g-asli', 'password' => 'x', 'username' => 'p']));

        try {
            $this->service()->resolve('g-lain', 'p@gmail.com', true, 'Orang Lain', null);
            $this->fail('Seharusnya ditolak');
        } catch (\DomainException $e) {
            $this->assertStringContainsString('akun Google yang lain', $e->getMessage());
        }
        $this->assertSame('g-asli', User::first()->google_id);
    }

    public function test_username_is_made_unique(): void
    {
        User::unguarded(fn () => User::create(['name' => 'Siti', 'email' => 'siti@x.com', 'username' => 'siti', 'password' => 'x']));

        [$user] = $this->service()->resolve('g-5', 'siti@gmail.com', true, 'Siti Lain', null);

        $this->assertSame('siti1', $user->username);
    }

    // ── Migrasi: password placeholder lama dirotasi ──────────────────

    public function test_migration_rotates_every_account_using_the_old_public_placeholder(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('password_is_set'));

        $placeholder = Hash::make(GoogleAccountService::LEGACY_PLACEHOLDER);
        $googleUser = DB::table('users')->insertGetId(['name' => 'G', 'email' => 'g@x.com', 'google_id' => 'g1', 'password' => $placeholder]);
        // Akun yang dibuat lewat form afiliasi dengan flag lama google_register: tanpa google_id, tapi placeholder yang sama
        $formUser = DB::table('users')->insertGetId(['name' => 'F', 'email' => 'f@x.com', 'password' => $placeholder]);
        $normal = DB::table('users')->insertGetId(['name' => 'N', 'email' => 'n@x.com', 'password' => Hash::make('password-asli')]);
        $noPassword = DB::table('users')->insertGetId(['name' => 'K', 'email' => 'k@x.com', 'password' => null]);

        (include base_path('database/migrations/2026_10_26_010000_add_password_is_set_and_rotate_google_placeholder.php'))->up();

        foreach ([$googleUser, $formUser] as $id) {
            $row = DB::table('users')->find($id);
            $this->assertFalse(Hash::check(GoogleAccountService::LEGACY_PLACEHOLDER, $row->password), "user {$id} masih bisa dimasuki dengan placeholder");
            $this->assertSame(0, (int) $row->password_is_set);
        }
        $this->assertTrue(Hash::check('password-asli', DB::table('users')->find($normal)->password)); // tidak diganggu
        $this->assertSame(1, (int) DB::table('users')->find($normal)->password_is_set);
        $this->assertNull(DB::table('users')->find($noPassword)->password);
    }
}
