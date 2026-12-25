<?php

namespace Tests\Feature;

use App\Models\Affiliate\Affiliate;
use App\Models\User\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

/** Foto KTP/selfie privat, NIK 16 angka tanpa duplikat antar akun, dan admin diberi tahu saat ada kiriman baru. */
class VerificationPrivacyTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        Storage::fake('public');
        config(['services.ai.groq_api_key' => null, 'services.n8n.ocr_url' => null]); // OCR tidak memanggil layanan luar

        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('username')->nullable();
            $t->string('email')->nullable();
            $t->string('role')->default('user');
            $t->string('password')->nullable();
            $t->string('active_mode')->nullable();
            $t->string('phone')->nullable();
            $t->string('phone_verified_number')->nullable();
            $t->timestamp('phone_verified_at')->nullable();
            $t->timestamps();
        });
        Schema::create('notifications', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->string('type');
            $t->morphs('notifiable');
            $t->text('data');
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
        });
        Schema::create('distributors', function (Blueprint $t) {   // dibaca penjaga mode
            $t->id(); $t->unsignedBigInteger('user_id'); $t->string('status')->default('active'); $t->timestamps();
        });
        Schema::create('affiliates', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id')->nullable();
            $t->unsignedBigInteger('parent_id')->nullable();
            $t->string('tier')->default('affiliate');
            $t->string('agent_tier')->nullable();
            $t->string('status')->default('active');
            $t->string('verification_status')->default('pending');
            $t->timestamp('verification_submitted_at')->nullable();
            $t->timestamp('verification_verified_at')->nullable();
            $t->text('rejection_reason')->nullable();
            foreach (['ktp_number', 'bank_account', 'npwp', 'dana_number', 'ovo_number', 'gopay_number'] as $col) {
                $t->text($col)->nullable();
            }
            $t->string('ktp_number_hash', 64)->nullable()->index();
            foreach (['ktp_photo_path', 'selfie_photo_path', 'ktp_nama', 'nickname', 'gender', 'ktp_jenis_kelamin', 'ktp_tempat_lahir',
                'address', 'ktp_alamat', 'city', 'province', 'postal_code', 'bank_name', 'bank_branch', 'account_holder',
                'tiktok_username', 'tiktok_url', 'instagram_username', 'instagram_url', 'youtube_url', 'facebook_url', 'threads_url',
                'other_brand_name'] as $col) {
                $t->string($col)->nullable();
            }
            $t->date('ktp_tanggal_lahir')->nullable();
            $t->date('birth_date')->nullable();
            $t->boolean('has_affiliate_experience')->nullable();
            $t->text('previous_affiliate_platforms')->nullable();
            foreach (['commit_no_spam', 'commit_no_false_claim', 'commit_follow_rules', 'commit_use_official_material', 'commit_accurate_data'] as $col) {
                $t->boolean($col)->default(false);
            }
            $t->decimal('monthly_valid_sales', 14, 2)->default(0);
            $t->timestamps();
        });
    }

    private function user(string $name = 'Ibu Sari', string $role = 'user'): User
    {
        return User::unguarded(fn () => User::create(['name' => $name, 'email' => strtolower(str_replace(' ', '.', $name)) . '@example.test', 'role' => $role]));
    }

    private function affiliateFor(User $u, array $attrs = []): Affiliate
    {
        return Affiliate::create($attrs + ['user_id' => $u->id]);
    }

    private function step0(array $overrides = [], bool $withPhotos = true): array
    {
        $base = [
            'step' => 0,
            'ktp_nama' => 'SARI WULANDARI',
            'ktp_number' => '3204010101900001',
            'gender' => 'Perempuan',
            'ktp_tanggal_lahir' => '1990-01-01',
            'ktp_photo' => $withPhotos ? UploadedFile::fake()->image('ktp.jpg') : null,
            'selfie_photo' => $withPhotos ? UploadedFile::fake()->image('selfie.jpg') : null,
        ];

        return array_merge(array_filter($base, fn ($v) => $v !== null), $overrides);
    }

    // ── Foto privat ──────────────────────────────────────────────────

    public function test_photos_are_stored_on_the_private_disk_and_never_on_the_public_one(): void
    {
        $user = $this->user();
        $a = $this->affiliateFor($user);

        $this->actingAs($user)->postJson(route('affiliate.verification.step'), $this->step0())->assertOk()->assertJson(['success' => true]);

        $a->refresh();
        Storage::disk('local')->assertExists($a->ktp_photo_path);
        Storage::disk('local')->assertExists($a->selfie_photo_path);
        $this->assertSame([], Storage::disk('public')->allFiles()); // tidak ada di public/storage
    }

    public function test_uploading_again_replaces_the_old_file_instead_of_piling_up(): void
    {
        $user = $this->user();
        $a = $this->affiliateFor($user);
        $this->actingAs($user)->postJson(route('affiliate.verification.step'), $this->step0())->assertOk();
        $oldKtp = $a->fresh()->ktp_photo_path;
        $oldSelfie = $a->fresh()->selfie_photo_path;

        $this->actingAs($user)->postJson(route('affiliate.verification.step'), $this->step0())->assertOk();
        $this->actingAs($user)->postJson(route('affiliate.verification.ocr'), ['ktp_photo' => UploadedFile::fake()->image('ktp2.jpg')])->assertOk();

        $a->refresh();
        Storage::disk('local')->assertMissing($oldKtp);
        Storage::disk('local')->assertMissing($oldSelfie === $a->selfie_photo_path ? 'x' : $oldSelfie);
        Storage::disk('local')->assertExists($a->ktp_photo_path);
        $this->assertCount(2, Storage::disk('local')->allFiles()); // satu KTP + satu selfie, bukan tumpukan
    }

    public function test_reading_the_ktp_with_ocr_unavailable_keeps_the_photo_and_asks_for_manual_input(): void
    {
        $user = $this->user();
        $a = $this->affiliateFor($user);

        $this->actingAs($user)->postJson(route('affiliate.verification.ocr'), ['ktp_photo' => UploadedFile::fake()->image('ktp.jpg')])
            ->assertOk()
            ->assertJson(['success' => true, 'ocr' => null]);

        Storage::disk('local')->assertExists($a->fresh()->ktp_photo_path);
    }

    // ── Hanya admin yang melihat foto ────────────────────────────────

    public function test_admin_photo_route_is_admin_only_and_serves_without_caching(): void
    {
        $route = app('router')->getRoutes()->getByName('admin.verification.photo');
        $this->assertContains('admin', $route->gatherMiddleware());
        $this->assertContains('auth', $route->gatherMiddleware());

        $this->withoutMiddleware([\App\Http\Middleware\AdminMiddleware::class, \Illuminate\Auth\Middleware\Authenticate::class]);
        $a = $this->affiliateFor($this->user(), ['ktp_photo_path' => 'verification/ktp/a.jpg', 'selfie_photo_path' => 'verification/selfie/b.jpg']);
        Storage::disk('local')->put('verification/ktp/a.jpg', 'isi-ktp');

        $res = $this->get(route('admin.verification.photo', [$a, 'ktp']))->assertOk();
        $this->assertStringContainsString('no-store', $res->headers->get('Cache-Control'));
        $this->assertStringContainsString('private', $res->headers->get('Cache-Control'));

        $this->get(route('admin.verification.photo', [$a, 'selfie']))->assertNotFound();      // file belum ada
        $this->get('/admin/verification/' . $a->id . '/foto/lain')->assertNotFound();         // jenis tidak dikenal
    }

    public function test_a_normal_user_cannot_open_the_admin_photo_route(): void
    {
        $owner = $this->user('Pemilik');
        $a = $this->affiliateFor($owner, ['ktp_photo_path' => 'verification/ktp/a.jpg']);
        Storage::disk('local')->put('verification/ktp/a.jpg', 'isi-ktp');

        $this->actingAs($owner)->get(route('admin.verification.photo', [$a, 'ktp']))->assertForbidden(); // pemilik sendiri pun tidak
        $this->actingAs($this->user('Admin', 'admin'))->get(route('admin.verification.photo', [$a, 'ktp']))->assertOk();
        $this->assertSame('isi-ktp', file_get_contents(Storage::disk('local')->path('verification/ktp/a.jpg')));
    }

    public function test_the_n8n_link_is_signed_and_expires(): void
    {
        $a = $this->affiliateFor($this->user(), ['ktp_photo_path' => 'verification/ktp/a.jpg']);
        Storage::disk('local')->put('verification/ktp/a.jpg', 'isi-ktp');

        $this->get(route('affiliate.verification.ocr-image', $a))->assertForbidden(); // tanpa tanda tangan

        $signed = URL::temporarySignedRoute('affiliate.verification.ocr-image', now()->addMinutes(5), ['affiliate' => $a->id]);
        $this->get($signed)->assertOk();

        $expired = URL::temporarySignedRoute('affiliate.verification.ocr-image', now()->subMinute(), ['affiliate' => $a->id]);
        $this->get($expired)->assertForbidden();
    }

    // ── NIK ──────────────────────────────────────────────────────────

    public function test_nik_must_be_16_digits_and_is_stored_without_spaces(): void
    {
        $user = $this->user();
        $a = $this->affiliateFor($user, ['selfie_photo_path' => 'verification/selfie/x.jpg', 'ktp_photo_path' => 'verification/ktp/x.jpg']);

        $this->actingAs($user)->postJson(route('affiliate.verification.step'), $this->step0(['ktp_number' => '32040101019000'], false))
            ->assertStatus(422)->assertJson(['success' => false]);
        $this->assertNull($a->fresh()->ktp_number);

        $this->actingAs($user)->postJson(route('affiliate.verification.step'), $this->step0(['ktp_number' => '3204 0101 0190 0001'], false))
            ->assertOk();
        $this->assertSame('3204010101900001', $a->fresh()->ktp_number);
        $this->assertSame(Affiliate::hashKtp('3204010101900001'), $a->fresh()->ktp_number_hash);
    }

    public function test_the_same_ktp_cannot_be_used_on_two_accounts_but_the_owner_can_resave_it(): void
    {
        $first = $this->user('Pertama');
        $second = $this->user('Kedua');
        $a1 = $this->affiliateFor($first, ['selfie_photo_path' => 'verification/selfie/x.jpg', 'ktp_photo_path' => 'verification/ktp/x.jpg']);
        $a2 = $this->affiliateFor($second, ['selfie_photo_path' => 'verification/selfie/y.jpg', 'ktp_photo_path' => 'verification/ktp/y.jpg']);

        $this->actingAs($first)->postJson(route('affiliate.verification.step'), $this->step0([], false))->assertOk();
        $this->actingAs($first)->postJson(route('affiliate.verification.step'), $this->step0([], false))->assertOk(); // simpan ulang oleh pemilik

        $this->actingAs($second)->postJson(route('affiliate.verification.step'), $this->step0([], false))
            ->assertStatus(422)
            ->assertJsonPath('message', fn ($m) => str_contains($m, 'sudah terdaftar di akun lain'));
        $this->assertNull($a2->fresh()->ktp_number);
        $this->assertNotNull($a1->fresh()->ktp_number);
    }

    public function test_ktp_fingerprint_ignores_formatting_and_differs_per_number(): void
    {
        $this->assertSame(Affiliate::hashKtp('3204010101900001'), Affiliate::hashKtp('3204.0101.0190.0001'));
        $this->assertNotSame(Affiliate::hashKtp('3204010101900001'), Affiliate::hashKtp('3204010101900002'));
        $this->assertMatchesRegularExpression('/^[a-f0-9]{64}$/', Affiliate::hashKtp('3204010101900001'));
    }

    // ── Admin diberi tahu ────────────────────────────────────────────

    private function completeProfile(Affiliate $a): void
    {
        $a->update([
            'ktp_nama' => 'SARI WULANDARI', 'ktp_number' => '3204010101900001', 'gender' => 'Perempuan', 'ktp_tanggal_lahir' => '1990-01-01',
            'ktp_photo_path' => 'verification/ktp/a.jpg', 'selfie_photo_path' => 'verification/selfie/b.jpg',
            'bank_name' => 'BCA', 'bank_account' => '1234567890', 'account_holder' => 'SARI WULANDARI',
            'instagram_username' => 'sari.shop',
            'commit_no_spam' => true, 'commit_no_false_claim' => true, 'commit_follow_rules' => true,
            'commit_use_official_material' => true, 'commit_accurate_data' => true,
        ]);
    }

    public function test_submitting_notifies_every_admin_and_clears_an_old_rejection(): void
    {
        $admin1 = $this->user('Admin Satu', 'admin');
        $admin2 = $this->user('Admin Dua', 'super_admin');
        $customer = $this->user('Pembeli Biasa');
        $user = $this->user('Ibu Sari');
        $a = $this->affiliateFor($user, ['verification_status' => 'rejected', 'rejection_reason' => 'Foto KTP buram sekali']);
        $this->completeProfile($a);

        // Tanpa nomor WhatsApp terverifikasi, pengiriman ditolak
        $this->actingAs($user)->postJson(route('affiliate.verification.submit'))
            ->assertStatus(422)->assertSee('Verifikasi nomor WhatsApp');

        $user->forceFill(['phone' => '081234567890', 'phone_verified_number' => '6281234567890', 'phone_verified_at' => now()])->save();
        $this->actingAs($user->fresh())->postJson(route('affiliate.verification.submit'))->assertOk()->assertJson(['success' => true]);

        $a->refresh();
        $this->assertSame('submitted', $a->verification_status);
        $this->assertNull($a->rejection_reason);

        foreach ([$admin1, $admin2] as $admin) {
            $notif = $admin->notifications()->first();
            $this->assertNotNull($notif, "{$admin->name} harus mendapat notifikasi");
            $this->assertSame('Ada verifikasi baru yang perlu diperiksa', $notif->data['title']);
            $this->assertStringContainsString('Ibu Sari', $notif->data['message']);
            $this->assertSame(route('admin.verification.show', $a), $notif->data['url']);
        }
        $this->assertSame(0, $customer->notifications()->count());
        $this->assertSame(1, $user->notifications()->count()); // pengguna sendiri juga diberi tahu datanya terkirim
    }

    // ── Langkah-langkah verifikasi ───────────────────────────────────

    private function step(User $u, array $data)
    {
        return $this->actingAs($u)->postJson(route('affiliate.verification.step'), $data);
    }

    private function bank(array $over = []): array
    {
        return array_merge(['step' => 1, 'bank_name' => 'BCA', 'bank_account' => '123 456-7890', 'account_holder' => 'Sari  Wulandari'], $over);
    }

    public function test_identity_step_cannot_be_passed_with_only_a_name(): void
    {
        $user = $this->user();
        $a = $this->affiliateFor($user, ['selfie_photo_path' => 'verification/selfie/x.jpg']);

        $this->step($user, ['step' => 0, 'ktp_nama' => 'SARI WULANDARI'])
            ->assertStatus(422)
            ->assertJsonPath('missing', fn ($m) => in_array('NIK', $m) && in_array('Foto KTP', $m) && in_array('Tanggal lahir', $m));
        $this->assertSame('SARI WULANDARI', $a->fresh()->ktp_nama); // yang sudah diisi tetap tersimpan

        $this->step($user, $this->step0(['selfie_photo' => null]))->assertOk()->assertJson(['step' => 1]);
    }

    public function test_identity_requires_age_17_and_a_name_without_digits(): void
    {
        $user = $this->user();
        $this->affiliateFor($user);

        $this->step($user, $this->step0(['ktp_tanggal_lahir' => now()->subYears(16)->toDateString()]))
            ->assertStatus(422)->assertJsonValidationErrors('ktp_tanggal_lahir');
        $this->step($user, $this->step0(['ktp_nama' => 'SARI 123']))
            ->assertStatus(422)->assertJsonValidationErrors('ktp_nama');
    }

    public function test_payment_step_validates_and_cleans_bank_data(): void
    {
        $user = $this->user();
        $a = $this->affiliateFor($user);

        $this->step($user, $this->bank(['bank_account' => '12ab34']))->assertStatus(422)->assertJsonValidationErrors('bank_account');
        $this->step($user, $this->bank(['bank_name' => 'Bank Ngawur']))->assertStatus(422)->assertJsonValidationErrors('bank_name');
        $this->step($user, $this->bank(['bank_name' => 'Lainnya']))->assertStatus(422)->assertJsonValidationErrors('bank_other');
        $this->step($user, $this->bank(['ovo_number' => '12345']))->assertStatus(422)->assertJsonValidationErrors('ovo_number');
        $this->step($user, $this->bank(['npwp' => '1234']))->assertStatus(422)->assertJsonValidationErrors('npwp');

        $this->step($user, $this->bank(['bank_name' => 'Lainnya', 'bank_other' => 'Bank Jatim', 'npwp' => '3204010101900001', 'dana_number' => '0812-3456-7890']))->assertOk();
        $a->refresh();
        $this->assertSame('Bank Jatim', $a->bank_name);
        $this->assertSame('1234567890', $a->bank_account);
        $this->assertSame('Sari Wulandari', $a->account_holder);
        $this->assertSame('3204010101900001', $a->npwp);
        $this->assertSame('081234567890', $a->dana_number);

        // Kolom opsional yang dikosongkan benar-benar terhapus
        $this->step($user, $this->bank())->assertOk();
        $this->assertNull($a->fresh()->dana_number);
    }

    public function test_info_step_takes_just_usernames_and_builds_the_profile_links(): void
    {
        $user = $this->user();
        $a = $this->affiliateFor($user);

        $this->step($user, ['step' => 2, 'threads_username' => 'sari'])->assertStatus(422); // Threads saja tidak cukup
        $this->step($user, ['step' => 2, 'instagram_username' => 'sari shop!'])->assertStatus(422)->assertJsonValidationErrors('instagram_username');
        $this->step($user, ['step' => 2, 'instagram_username' => 'https://instagram.com/p/Cxyz123/'])->assertStatus(422); // link postingan, bukan profil
        $this->step($user, ['step' => 2, 'tiktok_username' => 'sari', 'previous_affiliate_platforms' => ['brand_lain']])->assertStatus(422);

        $this->step($user, [
            'step' => 2,
            'tiktok_username'    => '@sari.shop',
            'instagram_username' => 'https://www.instagram.com/sari_shop/?hl=id',
            'youtube_username'   => 'sarivlog',
            'facebook_username'  => '',
        ])->assertOk();

        $a->refresh();
        $this->assertSame('sari.shop', $a->tiktok_username);
        $this->assertSame('https://www.tiktok.com/@sari.shop', $a->tiktok_url);
        $this->assertSame('sari_shop', $a->instagram_username);
        $this->assertSame('https://www.instagram.com/sari_shop', $a->instagram_url);
        $this->assertSame('https://www.youtube.com/@sarivlog', $a->youtube_url);
        $this->assertNull($a->facebook_url);
    }

    public function test_terms_are_only_recorded_when_every_box_is_ticked(): void
    {
        $user = $this->user();
        $a = $this->affiliateFor($user);

        $this->step($user, ['step' => 3, 'term_no_spam' => 'on'])->assertStatus(422);
        $this->assertFalse((bool) $a->fresh()->commit_no_spam);

        $all = ['step' => 3, 'term_no_spam' => 'on', 'term_no_false_claim' => 'on', 'term_follow_rules' => 'on', 'term_use_official' => 'on', 'term_accurate_data' => 'on'];
        $this->step($user, $all)->assertOk();
        $this->assertTrue((bool) $a->fresh()->commit_accurate_data);
    }

    public function test_a_rejected_affiliate_lands_on_the_terms_step_to_resubmit(): void
    {
        $user = $this->user();
        $a = $this->affiliateFor($user, ['verification_status' => 'rejected', 'rejection_reason' => 'Foto KTP buram sekali']);
        $this->completeProfile($a);

        $this->actingAs($user)->get(route('affiliate.verification'))
            ->assertOk()
            ->assertViewHas('step', 3)
            ->assertSee('Foto KTP buram sekali');
    }

    public function test_incomplete_submission_is_refused_with_a_clear_list(): void
    {
        $user = $this->user();
        $a = $this->affiliateFor($user);

        $this->actingAs($user)->postJson(route('affiliate.verification.submit'))
            ->assertStatus(422)
            ->assertJsonPath('error', fn ($m) => str_contains($m, 'Foto KTP') && str_contains($m, 'Nomor rekening'));
        $this->assertSame('pending', $a->fresh()->verification_status);
    }
}
