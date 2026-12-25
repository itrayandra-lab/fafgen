<?php

namespace App\Http\Controllers\Affiliate;

use App\Models\Affiliate\Affiliate;
use App\Notifications\AffiliateVerificationNeedsReview;
use App\Notifications\AffiliateVerificationSubmitted;
use App\Support\SocialHandle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class VerificationController extends \App\Http\Controllers\Controller
{
    /** Foto KTP dan selfie hanya di disk privat; tidak ada URL publik. Admin melihatnya lewat route khusus. */
    private const DISK = 'local';

    /** Kolom komitmen di database => nama checkbox di formulir langkah Syarat. */
    private const TERMS = [
        'commit_no_spam'               => 'term_no_spam',
        'commit_no_false_claim'        => 'term_no_false_claim',
        'commit_follow_rules'          => 'term_follow_rules',
        'commit_use_official_material' => 'term_use_official',
        'commit_accurate_data'         => 'term_accurate_data',
    ];

    // ─── Show verification page ───
    public function index()
    {
        $affiliate = auth()->user()->affiliate;

        if (!$affiliate) {
            return redirect()->route('affiliate.dashboard')
                ->with('error', 'Affiliate tidak ditemukan.');
        }

        if ($affiliate->is_verified) {
            return redirect()->route('affiliate.dashboard')
                ->with('success', 'Akun kamu sudah terverifikasi. ✓');
        }

        if ($affiliate->is_awaiting_review) {
            return redirect()->route('affiliate.dashboard')
                ->with('info', 'Data verifikasi sudah dikirim dan sedang menunggu review admin (1-3 hari kerja).');
        }

        // Data lengkap tapi belum terkirim (mis. setelah ditolak admin): buka langkah Syarat agar bisa dikirim ulang
        $step = min($this->determineStep($affiliate), 3);

        return view('affiliate.verification.index', compact('affiliate', 'step'));
    }

    // ─── Save verification data per step ───
    public function saveStep(Request $request)
    {
        $affiliate = auth()->user()->affiliate;

        if (!$affiliate) {
            return response()->json(['success' => false, 'message' => 'Affiliate tidak ditemukan.']);
        }

        if ($affiliate->is_awaiting_review || $affiliate->is_verified) {
            return response()->json(['success' => false, 'message' => 'Data sudah terkunci, tidak bisa diubah.']);
        }

        $step = (int) $request->input('step');
        $data = [];

        if ($step === 0) {
            // ── Step 1: Identitas — semua field OPSIONAL ──
            $request->validate([
                'ktp_nama'           => ['nullable', 'string', 'max:255', 'regex:/^[\pL\s.,\'\-]+$/u'],
                'ktp_number'         => 'nullable|string|max:20',
                'gender'             => 'nullable|in:Laki-laki,Perempuan',
                'ktp_tanggal_lahir'  => 'nullable|date|after:1900-01-01|before_or_equal:' . now()->subYears(17)->toDateString(),
                'ktp_tempat_lahir'   => 'nullable|string|max:100',
                'address'            => 'nullable|string|max:500',
                'city'               => 'nullable|string|max:100',
                'province'           => 'nullable|string|max:100',
                'postal_code'        => 'nullable|string|max:10',
                'ktp_photo'          => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
                'selfie_photo'       => ($affiliate->selfie_photo_path ? 'nullable' : 'required') . '|image|mimes:jpg,jpeg,png|max:5120',
            ], [
                'selfie_photo.required' => 'Foto selfie sambil memegang KTP wajib diunggah.',
                'selfie_photo.image'    => 'Foto selfie harus berupa gambar (JPG atau PNG).',
                'selfie_photo.mimes'    => 'Foto selfie harus berformat JPG atau PNG.',
                'selfie_photo.max'      => 'Ukuran foto selfie terlalu besar (maksimal 5 MB).',
                'ktp_photo.image'       => 'Foto KTP harus berupa gambar (JPG atau PNG).',
                'ktp_photo.mimes'       => 'Foto KTP harus berformat JPG atau PNG.',
                'ktp_photo.max'         => 'Ukuran foto KTP terlalu besar (maksimal 5 MB).',
                'ktp_tanggal_lahir.date' => 'Tanggal lahir tidak valid.',
                'ktp_tanggal_lahir.after' => 'Tanggal lahir tidak valid.',
                'ktp_tanggal_lahir.before_or_equal' => 'Umur minimal 17 tahun (sudah punya KTP).',
                'ktp_nama.regex'        => 'Nama hanya boleh berisi huruf, sesuai KTP.',
            ]);

            $data = [
                'ktp_nama'          => $request->ktp_nama,
                'nickname'          => $request->ktp_nama, // sync: nickname = ktp_nama
                'gender'            => $request->gender,
                'ktp_jenis_kelamin' => $request->gender, // sync: ktp_jenis_kelamin = gender
                'ktp_tanggal_lahir' => $request->ktp_tanggal_lahir,
                'birth_date'        => $request->ktp_tanggal_lahir, // sync: birth_date = ktp_tanggal_lahir
                'ktp_tempat_lahir'  => $request->ktp_tempat_lahir,
                'address'           => $request->address,
                'ktp_alamat'        => $request->address ?: null, // sync: ktp_alamat = address (domisili)
                'city'              => $request->city,
                'province'          => $request->province,
                'postal_code'       => $request->postal_code, // baru ditambah
            ];

            // NIK: 16 angka, disimpan terenkripsi. Sidik jarinya (hash) dipakai mencegah satu KTP
            // dipakai di dua akun, tanpa perlu membuka NIK yang terenkripsi.
            if ($request->filled('ktp_number')) {
                $nik = preg_replace('/\D+/', '', (string) $request->ktp_number);
                if (strlen($nik) !== 16) {
                    return response()->json(['success' => false, 'message' => 'NIK harus 16 angka. Periksa lagi sesuai KTP kamu.'], 422);
                }

                $hash = Affiliate::hashKtp($nik);
                if (Affiliate::where('ktp_number_hash', $hash)->where('id', '!=', $affiliate->id)->exists()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'NIK ini sudah terdaftar di akun lain. Satu KTP hanya bisa dipakai untuk satu akun. Jika ini keliru, hubungi admin FAFGEN.',
                    ], 422);
                }

                if (\Illuminate\Support\Facades\Schema::hasTable('blocked_identities')
                    && \Illuminate\Support\Facades\DB::table('blocked_identities')->where('ktp_number_hash', $hash)->exists()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'KTP ini tidak dapat dipakai untuk mendaftar. Hubungi admin FAFGEN jika ini keliru.',
                    ], 422);
                }

                $data['ktp_number'] = $nik;
                $data['ktp_number_hash'] = $hash;
            }

            // Handle photo upload
            if ($request->hasFile('ktp_photo')) {
                if ($affiliate->ktp_photo_path) {
                    Storage::disk(self::DISK)->delete($affiliate->ktp_photo_path);
                }
                $data['ktp_photo_path'] = $request->file('ktp_photo')->store('verification/ktp', self::DISK);
            }

            // Handle selfie photo upload
            if ($request->hasFile('selfie_photo')) {
                if ($affiliate->selfie_photo_path) {
                    Storage::disk(self::DISK)->delete($affiliate->selfie_photo_path);
                }
                $selfiePath = $request->file('selfie_photo')->store('verification/selfie', self::DISK);
                $data['selfie_photo_path'] = $selfiePath;
            }

        } elseif ($step === 1) {
            // ── Step 2: Pembayaran ──
            // Nomor rekening, NPWP, dan e-wallet dibersihkan dulu dari spasi, titik, dan tanda hubung
            $digits = fn ($v) => $v === null ? null : preg_replace('/\D+/', '', (string) $v);
            $request->merge([
                'bank_account' => $digits($request->bank_account),
                'npwp'         => $digits($request->npwp),
                'dana_number'  => $digits($request->dana_number),
                'ovo_number'   => $digits($request->ovo_number),
                'gopay_number' => $digits($request->gopay_number),
            ]);

            $ewallet = ['nullable', 'regex:/^08\d{8,11}$/'];
            $request->validate([
                'bank_name'      => ['required', \Illuminate\Validation\Rule::in(Affiliate::BANKS)],
                'bank_other'     => 'required_if:bank_name,Lainnya|nullable|string|max:100',
                'bank_account'   => 'required|digits_between:6,20',
                'account_holder' => ['required', 'string', 'max:100', 'regex:/^[\pL\s.,\'\-]+$/u'],
                'bank_branch'    => 'nullable|string|max:100',
                'npwp'           => ['nullable', 'regex:/^(\d{15}|\d{16})$/'],
                'dana_number'    => $ewallet,
                'ovo_number'     => $ewallet,
                'gopay_number'   => $ewallet,
            ], [
                'bank_name.required'          => 'Pilih nama bank.',
                'bank_name.in'                => 'Pilih nama bank dari daftar.',
                'bank_other.required_if'      => 'Tulis nama bank kamu.',
                'bank_account.required'       => 'Nomor rekening wajib diisi.',
                'bank_account.digits_between' => 'Nomor rekening harus berupa angka (6 sampai 20 digit).',
                'account_holder.required'     => 'Nama pemilik rekening wajib diisi.',
                'account_holder.regex'        => 'Nama pemilik rekening hanya boleh berisi huruf.',
                'npwp.regex'                  => 'NPWP harus 15 digit, atau 16 digit untuk NPWP baru (sama dengan NIK).',
                'dana_number.regex'           => 'Nomor DANA harus diawali 08 (10 sampai 13 digit).',
                'ovo_number.regex'            => 'Nomor OVO harus diawali 08 (10 sampai 13 digit).',
                'gopay_number.regex'          => 'Nomor GoPay/ShopeePay harus diawali 08 (10 sampai 13 digit).',
            ]);

            $data = [
                'bank_name'      => $request->bank_name === 'Lainnya' ? trim($request->bank_other) : $request->bank_name,
                'bank_branch'    => $request->bank_branch,
                'bank_account'   => $request->bank_account,
                'account_holder' => trim(preg_replace('/\s+/', ' ', $request->account_holder)),
                'npwp'           => $request->npwp,
                'dana_number'    => $request->dana_number,
                'ovo_number'     => $request->ovo_number,
                'gopay_number'   => $request->gopay_number,
            ];

        } elseif ($step === 2) {
            // ── Step 3: Info Tambahan (Sosmed + Pengalaman) ──
            // Cukup username (boleh dengan @ atau menempel link profil); link profil dibuat otomatis
            $handles = [];
            $errors = [];
            foreach (array_keys(SocialHandle::PLATFORMS) as $p) {
                $u = SocialHandle::clean($p, $request->input("{$p}_username"));
                if ($u !== null && !SocialHandle::isValid($p, $u)) {
                    [$label, , , , $example] = SocialHandle::PLATFORMS[$p];
                    $errors["{$p}_username"] = ["Username {$label} \"{$u}\" tidak sah. Tulis username saja, tanpa spasi ({$example})."];
                }
                $handles[$p] = $u;
            }
            if ($errors) {
                throw \Illuminate\Validation\ValidationException::withMessages($errors);
            }

            $request->validate([
                'has_affiliate_experience'       => 'nullable|in:0,1',
                'previous_affiliate_platforms'   => 'nullable|array',
                'previous_affiliate_platforms.*' => 'in:shopee,tiktok_shop,tokopedia,lazada,brand_lain',
                'other_brand_name'   => 'nullable|string|max:100',
            ]);

            $platforms = (array) $request->input('previous_affiliate_platforms', []);
            if (in_array('brand_lain', $platforms, true) && !$request->filled('other_brand_name')) {
                return response()->json(['success' => false, 'message' => 'Tulis nama brand lain yang pernah kamu ikuti.'], 422);
            }

            $link = fn ($p) => $handles[$p] ? SocialHandle::url($p, $handles[$p]) : null;
            $data = [
                'tiktok_username'    => $handles['tiktok'],
                'tiktok_url'         => $link('tiktok'),
                'instagram_username' => $handles['instagram'],
                'instagram_url'      => $link('instagram'),
                'youtube_url'        => $link('youtube'),
                'facebook_url'       => $link('facebook'),
                'threads_url'        => $link('threads'),
                'has_affiliate_experience'     => $request->has_affiliate_experience === null ? null : (bool) $request->has_affiliate_experience,
                'previous_affiliate_platforms' => $platforms,
                'other_brand_name'   => in_array('brand_lain', $platforms, true) ? $request->other_brand_name : null,
            ];

        } elseif ($step === 3) {
            // ── Step 4: Syarat — setiap checkbox harus benar-benar dicentang ──
            $request->validate(
                array_fill_keys(array_values(self::TERMS), 'accepted'),
                array_fill_keys(array_map(fn ($t) => "{$t}.accepted", array_values(self::TERMS)), 'Centang semua syarat dan ketentuan terlebih dahulu.')
            );

            $data = array_fill_keys(array_keys(self::TERMS), true);

        } else {
            return response()->json(['success' => false, 'message' => 'Step tidak valid.']);
        }

        // Langkah Identitas boleh dikirim sebagian (foto bisa menyusul), jadi kolom kosong tidak menghapus data lama.
        // Langkah lain mengirim formulir utuh, jadi kolom yang dikosongkan memang ingin dihapus.
        if ($step === 0) {
            $data = array_filter($data, fn ($v) => $v !== null && $v !== '');
        }

        if (!empty($data)) {
            $affiliate->fill($data);
            $affiliate->save();
        }

        $affiliate->refresh();

        // Langkah ini belum lengkap: data sudah tersimpan, tapi pengguna tetap di langkah ini dan diberi tahu apa yang kurang
        $missing = $this->missingSteps($affiliate)[$step] ?? [];
        if ($missing) {
            return response()->json([
                'success' => false,
                'message' => 'Data tersimpan, tapi masih ada yang perlu dilengkapi: ' . implode(', ', $missing) . '.',
                'missing' => $missing,
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data tersimpan.',
            'step'    => $this->determineStep($affiliate),
        ]);
    }

    // ─── Upload foto KTP + baca datanya (OCR) saat itu juga ───
    public function ocrKtp(Request $request)
    {
        $affiliate = auth()->user()->affiliate;

        if (!$affiliate) {
            return response()->json(['success' => false, 'message' => 'Affiliate tidak ditemukan.'], 404);
        }

        if ($affiliate->is_awaiting_review || $affiliate->is_verified) {
            return response()->json(['success' => false, 'message' => 'Data sudah terkunci, tidak bisa diubah.'], 403);
        }

        $request->validate([
            'ktp_photo' => 'required|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        if ($affiliate->ktp_photo_path) {
            Storage::disk(self::DISK)->delete($affiliate->ktp_photo_path);
        }

        $path = $request->file('ktp_photo')->store('verification/ktp', self::DISK);
        $affiliate->ktp_photo_path = $path;
        $affiliate->save();

        $result = $this->attemptKtpOcr($path, $affiliate);

        if (empty($result)) {
            return response()->json([
                'success' => true,
                'ocr'     => null,
                'message' => 'Foto KTP tersimpan, tapi datanya belum bisa dibaca otomatis. Silakan isi data manual.',
            ]);
        }

        return response()->json(['success' => true, 'ocr' => $result]);
    }

    // ─── Submit verification for review ───
    // ─── Nomor WhatsApp: kode 6 digit ───
    public function sendPhoneCode(Request $request)
    {
        $request->validate(['phone' => 'required|string|max:20']);
        $res = \App\Services\PhoneVerificationService::send(auth()->user(), $request->input('phone'));

        return response()->json(['success' => $res['ok'], 'message' => $res['message']], $res['ok'] ? 200 : 422);
    }

    public function checkPhoneCode(Request $request)
    {
        $request->validate(['code' => 'required|string|max:10']);
        $res = \App\Services\PhoneVerificationService::verify(auth()->user(), $request->input('code'));

        return response()->json(['success' => $res['ok'], 'message' => $res['message']], $res['ok'] ? 200 : 422);
    }

    public function submit(Request $request)
    {
        $affiliate = auth()->user()->affiliate;

        if (!$affiliate) {
            return response()->json(['success' => false, 'error' => 'Affiliate tidak ditemukan.'], 404);
        }

        if ($affiliate->is_awaiting_review || $affiliate->is_verified) {
            return response()->json(['success' => false, 'error' => 'Verifikasi sudah submitted atau terverifikasi.'], 400);
        }

        $missing = array_merge(...array_values($this->missingSteps($affiliate)));

        if (!\App\Services\PhoneVerificationService::isVerified(auth()->user())) {
            $missing[] = 'Verifikasi nomor WhatsApp';
        }

        if (!empty($missing)) {
            return response()->json([
                'success' => false,
                'error' => 'Lengkapi data terlebih dahulu: ' . implode(', ', $missing),
                'missing' => $missing
            ], 422);
        }

        $affiliate->verification_status = Affiliate::VERIFICATION_SUBMITTED;
        $affiliate->verification_submitted_at = now();
        $affiliate->rejection_reason = null; // pengajuan ulang setelah ditolak: alasan lama tidak relevan lagi
        $affiliate->save();

        // Notifikasi untuk pengguna (data terkirim) dan untuk semua admin (ada yang perlu diperiksa)
        $affiliate->user->notify(new AffiliateVerificationSubmitted());
        \Illuminate\Support\Facades\Notification::send(
            \App\Models\User\User::whereIn('role', ['admin', 'super_admin'])->get(),
            new AffiliateVerificationNeedsReview($affiliate)
        );

        return response()->json([
            'success' => true,
            'message' => 'Data verifikasi berhasil dikirim! Tim FAFGEN akan memverifikasi dalam 1-3 hari kerja.',
            'redirect' => route('affiliate.dashboard')
        ]);
    }

    /**
     * Foto KTP untuk OCR cadangan (n8n) lewat URL bertanda tangan 5 menit. Bukan untuk dilihat pengguna.
     */
    public function ocrImage(Affiliate $affiliate)
    {
        $path = $affiliate->ktp_photo_path;
        abort_unless($path && Storage::disk(self::DISK)->exists($path), 404);

        return Storage::disk(self::DISK)->response($path, null, [
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Robots-Tag' => 'noindex',
        ]);
    }

    // ─── Helpers ───

    /** Langkah pertama yang belum lengkap (0 Identitas, 1 Pembayaran, 2 Info Lain, 3 Syarat), atau 4 bila semua lengkap. */
    private function determineStep(Affiliate $affiliate): int
    {
        foreach ($this->missingSteps($affiliate) as $step => $missing) {
            if ($missing) {
                return $step;
            }
        }

        return 4;
    }

    /**
     * Yang wajib di setiap langkah: satu sumber untuk penentuan langkah, simpan per langkah, dan kirim verifikasi.
     *
     * @return array<int, string[]>  nomor langkah => daftar yang belum diisi
     */
    private function missingSteps(Affiliate $affiliate): array
    {
        $blank = fn (array $fields) => array_values(array_filter(
            $fields,
            fn ($label, $field) => blank($affiliate->$field),
            ARRAY_FILTER_USE_BOTH
        ));

        $hasSosmed = $affiliate->tiktok_username || $affiliate->tiktok_url
            || $affiliate->instagram_username || $affiliate->instagram_url
            || $affiliate->youtube_url || $affiliate->facebook_url;

        $termsAccepted = collect(array_keys(self::TERMS))->every(fn ($c) => (bool) $affiliate->$c);

        return [
            0 => $blank([
                'ktp_nama'          => 'Nama sesuai KTP',
                'ktp_number'        => 'NIK',
                'gender'            => 'Jenis kelamin',
                'ktp_tanggal_lahir' => 'Tanggal lahir',
                'ktp_photo_path'    => 'Foto KTP',
                'selfie_photo_path' => 'Foto selfie dengan KTP',
            ]),
            1 => $blank([
                'bank_name'      => 'Nama bank',
                'bank_account'   => 'Nomor rekening',
                'account_holder' => 'Nama pemilik rekening',
            ]),
            2 => $hasSosmed ? [] : ['Minimal 1 sosial media (TikTok, Instagram, YouTube, atau Facebook)'],
            3 => $termsAccepted ? [] : ['Persetujuan syarat dan ketentuan'],
        ];
    }

    /**
     * Baca KTP: utama lewat model vision Groq, cadangan lewat webhook n8n (kalau diset).
     */
    private function attemptKtpOcr(string $photoPath, ?Affiliate $affiliate = null): ?array
    {
        return $this->ocrWithGroqVision($photoPath) ?? $this->ocrWithN8n($photoPath, $affiliate);
    }

    /**
     * Kecilkan gambar (maks 1280px, JPEG q80) sebelum dikirim ke AI agar token & bandwidth hemat.
     * Teks KTP tetap terbaca jelas di ukuran ini.
     */
    private function imageToDataUrl(string $binary, string $mime): string
    {
        if (function_exists('imagecreatefromstring') && ($img = @imagecreatefromstring($binary))) {
            $w = imagesx($img);
            $h = imagesy($img);
            $scale = min(1, 1280 / max($w, $h));

            if ($scale < 1) {
                $resized = imagescale($img, (int) round($w * $scale), (int) round($h * $scale));
                if ($resized) {
                    $img = $resized;
                }
            }

            ob_start();
            imagejpeg($img, null, 80);
            $jpeg = ob_get_clean();

            if ($jpeg !== false && $jpeg !== '') {
                return 'data:image/jpeg;base64,' . base64_encode($jpeg);
            }
        }

        return 'data:' . $mime . ';base64,' . base64_encode($binary);
    }

    private function ocrWithGroqVision(string $photoPath): ?array
    {
        $apiKey = config('services.ai.groq_api_key');
        if (!$apiKey) {
            return null;
        }

        $disk = Storage::disk(self::DISK);
        if (!$disk->exists($photoPath)) {
            return null;
        }

        $dataUrl = $this->imageToDataUrl($disk->get($photoPath), $disk->mimeType($photoPath) ?: 'image/jpeg');
        $baseUrl = rtrim(config('services.ai.groq_base_url', 'https://api.groq.com/openai/v1'), '/');

        $prompt = 'Ini foto KTP Indonesia. Baca teksnya dan balas HANYA JSON dengan kunci: '
            . 'nik (16 digit angka), nama, tempat_lahir, tanggal_lahir (format YYYY-MM-DD), '
            . 'jenis_kelamin ("Laki-laki" atau "Perempuan"), alamat, provinsi, kota. '
            . 'Isi null untuk data yang tidak terbaca jelas. Jangan menebak. Kalau gambar bukan KTP, semua nilai null.';

        try {
            $response = Http::withToken($apiKey)->timeout(60)->post("{$baseUrl}/chat/completions", [
                'model'           => config('services.ai.groq_vision_model', 'qwen/qwen3.8-27b'),
                'temperature'     => 0,
                'max_tokens'      => 500,
                'reasoning_effort' => 'none',
                'response_format' => ['type' => 'json_object'],
                'messages'        => [[
                    'role'    => 'user',
                    'content' => [
                        ['type' => 'text', 'text' => $prompt],
                        ['type' => 'image_url', 'image_url' => ['url' => $dataUrl]],
                    ],
                ]],
            ]);

            if (!$response->successful()) {
                \Log::warning('OCR Groq vision gagal', ['status' => $response->status(), 'body' => mb_substr($response->body(), 0, 300)]);
                return null;
            }

            \Log::info('OCR Groq vision usage', (array) $response->json('usage'));

            $json = json_decode((string) $response->json('choices.0.message.content'), true);
            if (!is_array($json)) {
                \Log::warning('OCR Groq vision: balasan bukan JSON');
                return null;
            }

            $result = [];

            $nik = preg_replace('/\D/', '', (string) ($json['nik'] ?? ''));
            if (strlen($nik) === 16) {
                $result['ktp_number'] = $nik;
            }
            if (!empty($json['nama'])) {
                $result['ktp_nama'] = mb_strtoupper(trim((string) $json['nama']));
            }
            if (!empty($json['tempat_lahir'])) {
                $result['ktp_tempat_lahir'] = mb_convert_case(mb_strtolower(trim((string) $json['tempat_lahir'])), MB_CASE_TITLE);
            }
            if (!empty($json['tanggal_lahir']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $json['tanggal_lahir'])) {
                $result['ktp_tanggal_lahir'] = $json['tanggal_lahir'];
            }
            if (!empty($json['jenis_kelamin'])) {
                $result['ktp_jenis_kelamin'] = preg_match('/laki|pria/i', (string) $json['jenis_kelamin']) ? 'Laki-laki' : 'Perempuan';
            }
            foreach (['alamat' => 'ktp_alamat', 'provinsi' => 'province', 'kota' => 'city'] as $from => $to) {
                if (!empty($json[$from])) {
                    $result[$to] = mb_convert_case(mb_strtolower(trim((string) $json[$from])), MB_CASE_TITLE);
                }
            }

            \Log::info('OCR Groq vision hasil', ['fields' => array_keys($result)]);

            return $result ?: null;
        } catch (\Throwable $e) {
            \Log::error('OCR Groq vision error', ['message' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Kirim foto KTP ke webhook n8n OCR lalu parse hasilnya.
     */
    private function ocrWithN8n(string $photoPath, ?Affiliate $affiliate = null): ?array
    {
        $webhookUrl = config('services.n8n.ocr_url');
        if (!$webhookUrl) {
            \Log::warning('OCR skipped: N8N_OCR_WEBHOOK_URL belum diset di .env');
            return null;
        }

        $baseUrl = config('app.url');

        $isLocal = str_starts_with($baseUrl, 'http://localhost')
            || str_starts_with($baseUrl, 'http://127.')
            || str_contains($baseUrl, '.test')
            || str_contains($baseUrl, '.local')
            || str_contains($baseUrl, '.homestead');

        if ($isLocal) {
            \Log::info('OCR skipped: environment lokal, n8n tidak bisa mengakses gambar', ['url' => $baseUrl]);
            return null;
        }

        // Foto KTP tidak punya URL publik. n8n diberi tautan bertanda tangan yang hanya berlaku 5 menit.
        if (!$affiliate) {
            return null;
        }
        $publicUrl = \Illuminate\Support\Facades\URL::temporarySignedRoute(
            'affiliate.verification.ocr-image', now()->addMinutes(5), ['affiliate' => $affiliate->id]
        );

        try {
            $response = Http::timeout(45)->retry(2, 1000)->post($webhookUrl, [
                'text' => $publicUrl,
            ]);

            if (!$response->successful()) {
                \Log::warning('OCR gagal: respons n8n tidak sukses', ['status' => $response->status(), 'affiliate' => $affiliate->id]);
                return null;
            }

            $extractedText = $this->extractOcrText($response->json(), $response->body());

            if (!$extractedText) {
                \Log::warning('OCR: tidak ada teks di respons n8n', ['body' => mb_substr($response->body(), 0, 500)]);
                return null;
            }

            $parsed = $this->parseKtpText($extractedText);
            \Log::info('OCR hasil parse', ['fields' => array_keys($parsed)]);

            return $parsed ?: null;
        } catch (\Throwable $e) {
            \Log::error('n8n OCR error', ['message' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Ambil teks mentah dari berbagai kemungkinan format respons n8n.
     */
    private function extractOcrText($body, string $rawBody): ?string
    {
        if (is_array($body)) {
            // Respons n8n sering dibungkus array: [ { "text": "..." } ]
            if (array_is_list($body) && isset($body[0])) {
                $body = $body[0];
            }

            if (is_array($body)) {
                foreach (['results.0.text', 'text', 'data.text', 'output', 'result', 'ParsedResults.0.ParsedText', 'responses.0.fullTextAnnotation.text'] as $key) {
                    $value = data_get($body, $key);
                    if (is_string($value) && trim($value) !== '') {
                        return $value;
                    }
                }
            }
        }

        $raw = trim($rawBody);
        if ($raw !== '' && !str_starts_with($raw, '{') && !str_starts_with($raw, '[')) {
            return $raw;
        }

        return null;
    }

    /**
     * Parse teks hasil OCR KTP menjadi field-field terstruktur.
     * Parser berbasis label sehingga tetap jalan walau teks OCR jadi satu baris.
     */
    private function parseKtpText(string $text): array
    {
        $result = [];

        $text = str_replace(["\r\n", "\r"], "\n", $text);
        $text = preg_replace('/[ \t]+/', ' ', $text);

        $labels = 'NIK|Nama|Tempat\s*\/?\s*Tgl\.?\s*Lahir|Tempat\s*Lahir|Tgl\.?\s*Lahir|Jenis\s*Kelamin|Gol\.?\s*Darah|Alamat|RT\s*\/?\s*RW|Kel\s*\/?\s*Desa|Kecamatan|Agama|Status\s*Perkawinan|Pekerjaan|Kewarganegaraan|Berlaku\s*Hingga';

        $field = function (string $label) use ($text, $labels): ?string {
            $pattern = '/(?:' . $label . ')\s*[:;.\-]?\s*(.+?)(?=\s+(?:' . $labels . ')\b|\n|$)/iu';
            if (preg_match($pattern, $text, $m)) {
                $value = trim($m[1], " \t:;.-");
                return $value !== '' ? $value : null;
            }
            return null;
        };

        // NIK — 16 digit; toleransi huruf yang sering salah baca (O→0, I/l→1, B→8, S→5)
        if (preg_match('/NIK\s*[:;.\-]?\s*([0-9OoIlBSsDZ]{16})/u', $text, $m)) {
            $result['ktp_number'] = strtr($m[1], ['O' => '0', 'o' => '0', 'I' => '1', 'l' => '1', 'B' => '8', 'S' => '5', 's' => '5', 'D' => '0', 'Z' => '2']);
        } elseif (preg_match('/\b(\d{16})\b/', $text, $m)) {
            $result['ktp_number'] = $m[1];
        }

        // Nama
        if ($nama = $field('Nama')) {
            $nama = trim(preg_replace('/[^A-Za-z\s\.\,\'\-]/u', '', $nama));
            if (mb_strlen($nama) >= 3) {
                $result['ktp_nama'] = mb_strtoupper($nama);
            }
        }

        // Tempat / Tanggal Lahir
        $ttl = $field('Tempat\s*\/?\s*Tgl\.?\s*Lahir') ?? $field('Tempat\s*Lahir');
        if ($ttl) {
            if (preg_match('/(\d{1,2})[\s\-\/.](\d{1,2})[\s\-\/.](\d{4})/', $ttl, $d)) {
                try {
                    $result['ktp_tanggal_lahir'] = \Carbon\Carbon::createFromFormat('d-m-Y', sprintf('%02d-%02d-%04d', $d[1], $d[2], $d[3]))->format('Y-m-d');
                } catch (\Throwable $e) {
                }
            }
            $tempat = trim(preg_replace('/[\s,]*\d{1,2}[\s\-\/.]\d{1,2}[\s\-\/.]\d{4}.*$/', '', $ttl), " ,.-");
            $tempat = trim(preg_replace('/[^A-Za-z\s\.\'\-]/u', '', $tempat));
            if ($tempat !== '') {
                $result['ktp_tempat_lahir'] = mb_convert_case(mb_strtolower($tempat), MB_CASE_TITLE);
            }
        }

        // Jenis Kelamin
        if (preg_match('/Jenis\s*Kelamin\s*[:;.\-]?\s*(LAKI|PEREMPUAN|WANITA|PRIA)/iu', $text, $m)
            || preg_match('/\b(LAKI\s*-?\s*LAKI|PEREMPUAN)\b/iu', $text, $m)) {
            $result['ktp_jenis_kelamin'] = preg_match('/LAKI|PRIA/i', $m[1]) ? 'Laki-laki' : 'Perempuan';
        }

        // Alamat (+ RT/RW kalau terbaca)
        if ($alamat = $field('Alamat')) {
            $alamat = trim(preg_replace('/[^A-Za-z0-9\s\.\,\/\-]/u', '', $alamat));
            if (mb_strlen($alamat) >= 5) {
                $result['ktp_alamat'] = mb_convert_case(mb_strtolower($alamat), MB_CASE_TITLE);
            }
        }

        // Provinsi & Kota/Kabupaten (header KTP)
        if (preg_match('/PROVINSI\s+([A-Za-z\s]+?)(?=\s+(?:KOTA|KABUPATEN|NIK)\b|\n|$)/iu', $text, $m)) {
            $result['province'] = mb_convert_case(mb_strtolower(trim($m[1])), MB_CASE_TITLE);
        }
        if (preg_match('/((?:KOTA|KABUPATEN)\s+[A-Za-z\s]+?)(?=\s+NIK\b|\n|$)/iu', $text, $m)) {
            $result['city'] = mb_convert_case(mb_strtolower(trim($m[1])), MB_CASE_TITLE);
        }

        return $result;
    }
}
