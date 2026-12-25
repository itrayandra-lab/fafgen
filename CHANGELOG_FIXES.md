# CHANGELOG FIXES — RayStore / RayLife

> Berlaku per project. Dicatat setelah fix terverifikasi. Format: Fix #N + tabel.

---

## Fix #21 — Admin Upload Resi: Form Terlalu Banyak Field, URL Tracking JNE Pakai Pihak Ketiga

**Tanggal:** 2026-08-31
**File:** `resources/views/admin/layouts/sidebar.blade.php`, `resources/views/admin/orders/show.blade.php`, `app/Http/Controllers/Admin/OrderController.php`, `app/Models/Ecommerce/Order.php`
**Gejala:** (1) Sidebar admin section "📦 Pesanan" punya menu "Pesanan Affiliate" yang sebenarnya route-nya ke semua pesanan (bukan khusus affiliate) — misleading. (2) Form "📦 Pengiriman" di `/admin/orders/{id}` minta admin isi 3 field (Pilih Kurir dropdown, Service input, No. Resi input) padahal Kurir & Service sudah fixed dari checkout customer — admin cukup input No. Resi saja. (3) URL tracking JNE di customer view pakai `https://checkjne.com/?resi=...` (situs pihak ketiga), bukan domain resmi JNE. (4) Tidak ada validasi format No. Resi — admin bisa input spasi/karakter aneh yang akan rusak di URL tracking.
**Akar:**
- **Sidebar:** Label tertulis "Pesanan Affiliate" tapi route-nya `admin.orders.index` (query semua order, filter affiliate via query string). Inkonsisten.
- **Form:** Form di-blade pakai `<select>` + `<input>` untuk courier/service, dengan validasi `required` di controller. Admin yang tidak tahu harus pilih ulang kurir setiap upload resi.
- **URL Tracking:** `app/Models/Ecommerce/Order.php:99` ditulis manual dengan `checkjne.com` (situs checker pihak ketiga). Domain resmi JNE: `jne.co.id`.
- **Validasi:** Controller `OrderController.php:93` cuma `'nullable|string|max:100'` — tidak ada regex, tidak ada trim+uppercase. AWB spasi/karakter aneh akan tersimpan apa adanya.
**Fix:**
1. **Sidebar rename** (`admin/layouts/sidebar.blade.php:140`):
   ```diff
   - <span ...>Pesanan Affiliate</span>
   + <span ...>Pesanan</span>
   ```
2. **Form simplifikasi** (`admin/orders/show.blade.php:91-128`):
   - Dropdown `<select name="shipping_courier">` diganti `<div>` read-only dengan styling `cursor-not-allowed` + hidden input (supaya nilai existing tetap terkirim saat submit).
   - Input `shipping_service` juga jadi hidden.
   - Hanya field `shipping_awb` yang visible & input.
   - Tambah hint text: "Format: huruf/angka, maks 100 karakter. Otomatis uppercase."
3. **Controller** (`app/Http/Controllers/Admin/OrderController.php:88-140`):
   - Trim AWB **sebelum** validasi (`$request->merge(['shipping_awb' => trim(...)])`) — supaya regex tidak reject spasi pinggir.
   - Validasi courier/service jadi `sometimes|nullable` (tidak required).
   - Validasi AWB tambah `regex:/^[A-Za-z0-9\-]+$/` (huruf, angka, strip).
   - Normalize AWB: trim + uppercase. Empty → null.
   - Flash message spesifik: AWB baru dengan auto-shipped → "...dengan shipped", cuma AWB update → "No. Resi berhasil diperbarui", tanpa AWB → "Info pengiriman diperbarui".
4. **URL Tracking JNE** (`app/Models/Ecommerce/Order.php:99`):
   ```diff
   - 'jne' => 'https://checkjne.com/?resi=' . urlencode($awb),
   + 'jne' => 'https://www.jne.co.id/id/tracking/trace?awb=' . urlencode($awb),
   ```
**Verifikasi:** Skrip `verify_fix21.php` (6 test, sudah dihapus):
| # | Test | Hasil |
|---|------|-------|
| 1 | Sidebar: `'Pesanan Affiliate'` hilang, ada `'Pesanan'` | PASS |
| 2 | View form: `<select name='shipping_courier'>` hilang, ada hidden input | PASS (hidden input `shipping_service` masih ada — intentional, supaya nilainya tetap terkirim idempotent) |
| 3 | Model: pakai `jne.co.id`, bukan `checkjne.com` | PASS |
| 4 | Controller: validasi soft, regex, trim+uppercase | PASS |
| 5 | End-to-end: submit form dengan AWB ` jp123-test ` (lowercase + spasi) → DB tersimpan `JP123-TEST`, status auto-promote ke `shipped` | PASS |
| 6 | Validasi regex reject AWB dengan `<script>` (karakter aneh) | PASS — `ValidationException` |
**Catatan tambahan (di luar Fix #21, untuk fix terpisah):**
| # | Item | Catatan |
|---|------|---------|
| 1 | Notifikasi ke customer setelah upload resi | TIDAK di-fix (di luar scope per request user). Customer tetap harus manual cek `/pesanan/{orderNumber}` untuk lihat resi. |
| 2 | Tabel `shipping_methods.tracking_url_template` | Belum ada. Kalau mau konsisten, tambah kolom + refactor accessor `getTrackingUrlAttribute()` agar baca dari DB, bukan hardcoded match. Effort ~2 jam. |
| 3 | Dropship orders tracking | `DropshipOrder` model punya accessor `tracking_url` sendiri (lebih sederhana, hanya 3 kurir). Duplikasi logic — bisa di-share. |
| 4 | Test 5 menemukan order `status='expired'` di DB | Ada order di DB dengan status `expired` (Midtrans expiry). Bukan regresi — data lama. Cleanup opsional: `php artisan tinker` → `Order::where('status', 'expired')->update(['status' => 'cancelled'])`. |
**Pelajaran:**
1. **Validasi regex di Laravel butuh input bersih.** Spasi di pinggir input tidak di-trim otomatis oleh validasi. Kalau input butuh normalisasi (trim/lowercase), **harus sebelum** `$request->validate()` via `$request->merge()` atau FormRequest `prepareForValidation()`. Kalau di-trim setelah validate, regex akan reject spasi pinggir duluan.
2. **Field yang sebenarnya tidak perlu di-edit** jangan jadi input form. Kalau nilainya fixed dari proses lain, render sebagai read-only badge + hidden input (untuk idempotent submit). UX lebih bersih + mencegah admin tidak sengaja overwrite nilai yang sudah benar.
3. **URL tracking kurir: pakai domain resmi**, bukan situs checker pihak ketiga. Customer lebih trust dan data lebih akurat.
4. **Sidebar label harus match dengan query yang dilakukan route.** Kalau route filter "semua pesanan", label harus generik ("Pesanan"), bukan spesifik ("Pesanan Affiliate") — kalau tidak, admin akan bingung kenapa "Pesanan Affiliate" tidak menampilkan pesanan dari customer biasa.
**Log Keyword:** upload resi admin, AWB validation, regex normalize, form simplification, tracking URL, jne.co.id, sidebar rename, hidden input, read-only field, prepareForValidation
**Deploy:** Edit 4 file (1 sidebar, 1 view, 1 controller, 1 model). Sebelum production:
1. `git pull origin main`
2. `php artisan view:clear` (Blade cache)
3. `php artisan config:clear` (best practice)
4. Test manual: `/admin/orders/{id}` → cek Kurir/Service read-only, input AWB `jp123-test` → submit → harus tersimpan `JP123-TEST`, status `shipped`.

---

## Fix #20 — "Bayar Sekarang" di Halaman Detail Pesanan Selalu "Pesanan tidak ditemukan"

**Tanggal:** 2026-08-31
**File:** `resources/views/orders/show.blade.php`
**Gejala:** Setelah checkout → Midtrans popup ditutup tanpa bayar → user masuk `/pesanan/RL-FICSRKXI` (halaman detail sukses render dengan benar — status "Menunggu Pembayaran", kurir JNE REG, ongkir Rp 31.000, diskon -Rp 4.470, total Rp 71.230). User klik tombol **"Bayar Sekarang"** → di-redirect ke halaman `/pesanan` (orders index) dengan flash error **"Pesanan tidak ditemukan. Pesanan mungkin telah dihapus atau belum dibuat."** Order ADA di DB dengan status unpaid.
**Akar — `route()` resolve Model ke primary key, bukan `order_number` string:**

`resources/views/orders/show.blade.php:122`:
```blade
<a href="{{ route('payment.pay', $order) }}" ...>  ❌ $order adalah Model
```

Laravel `route('name', $parameter)` ketika diberi **Model Eloquent** otomatis memanggil `parameter->getRouteKey()`. Default `Model::getRouteKeyName()` return `getKeyName()` = `'id'` (primary key numerik), bukan `'order_number'`. Model `Order` di project ini **TIDAK override** `getRouteKeyName()` (grep: 0 matches).

**Rantai kegagalan:**
1. `route('payment.pay', $order)` → `$order->getRouteKey()` → return `(string) $order->id` (numerik, mis. `28`)
2. URL di-generate: `/pesanan/28/bayar` (numerik) bukan `/pesanan/RL-FICSRKXI/bayar`
3. Route `PaymentController@pay(string $orderNumber)` cocok → method dipanggil dengan `$orderNumber = '28'`
4. `Order::where('order_number', '28')->where('user_id', auth()->id())->first()` → null (tidak ada order dengan order_number='28')
5. `PaymentController.php:23-27` → `return redirect()->route('orders.index')->with('error', __('messages.payment_order_not_found'))`
6. User kembali ke `/pesanan` dengan flash error membingungkan.

**Bug pattern inkonsisten.** Audit 8 site yang pakai `route('payment.pay', ...)` atau `route('orders.show', ...)`:
| Lokasi | Sintaks |
|--------|---------|
| `CheckoutController.php:377` | `route('payment.pay', $order->order_number)` ✓ |
| `orders/success.blade.php:243` | `route('payment.pay', $order->order_number)` ✓ |
| `payment/pay.blade.php` (4 sites) | `route('payment.*', $order->order_number)` ✓ |
| `PaymentController.php:30,35` | `route('orders.show', $order->order_number)` ✓ |
| **`orders/show.blade.php:122`** | **`route('payment.pay', $order)`** ❌ **1 outlier** |

Hanya 1 site yang keliru.
**Fix:** 1 kata di `resources/views/orders/show.blade.php:122`:
```diff
- <a href="{{ route('payment.pay', $order) }}" class="btn btn-inverse" ...>
+ <a href="{{ route('payment.pay', $order->order_number) }}" class="btn btn-inverse" ...>
```

**Tidak pakai defensive override `getRouteKeyName()` di Order model** karena akan merusak admin routes — `routes/admin.php:77-79` pakai `{order}` dengan **implicit model binding** ke primary key `id`:
```php
Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
Route::put('orders/{order}', [AdminOrderController::class, 'update'])->name('orders.update');
```
Override global akan membuat admin order pages return 404/422.
**Verifikasi:** Skrip `verify_fix20.php` (5 test, sudah dihapus):
| # | Test | Hasil |
|---|------|-------|
| 1 | Bug pattern `route('payment.pay', $order)` (tanpa `->`) hilang dari `show.blade.php` | PASS |
| 2 | Line 122 explicit string `route('payment.pay', $order->order_number)` | PASS |
| 3 | `route('payment.pay', 'RL-TEST123')` → `http://raystore.test/pesanan/RL-TEST123/bayar` (bukan `.../{id}/bayar`) | PASS |
| 4 | Audit 4 view files (show/success/index/pay) — tidak ada lagi `$order` langsung | PASS |
| 5 | End-to-end lookup: `Order::where('order_number', $order->order_number)->first()` di DB nyata → ketemu, id cocok | PASS (order `RL-V6IJRPBM`, id=28) |
**Secondary Notes (di luar Fix #20, untuk fix terpisah):**
| # | Lokasi | Catatan |
|---|--------|---------|
| 1 | `PaymentController.php:41-44` | Hanya generate snap_token baru kalau `snap_token` kosong. Kalau token sudah expired/dipakai di Midtrans sebelumnya (setelah close popup), Midtrans bisa reject. Belum ada validasi `MidtransService::isSnapTokenValid()`. |
| 2 | Order `RL-FICSRKXI` setelah Fix #20 | Order harus masih unpaid di DB user. Coba klik "Bayar Sekarang" → akan generate snap token baru (kalau belum ada) atau pakai yang ada → Midtrans popup terbuka lagi. |
**Pelajaran:**
1. **`route('name', $model)` adalah pitfall utama Laravel.** Selalu pakai `route('name', $model->identifier_field)` untuk identifier non-primary-key. Aturan praktis: kalau identifier Anda **bukan** primary key numerik (mis. UUID, slug, order_number), **selalu** eksplisit sebut field-nya.
2. **Audit outlier pattern.** 8 situs lain pakai `->order_number`, 1 outlier pakai `$order`. Bug ini tipikal hasil copy-paste yang lupa ganti parameter. Code review harus punya check eksplisit untuk `route(..., $model)` di Blade.
3. **Defensive override `getRouteKeyName()` bukan solusi universal** kalau ada beberapa konteks (admin pakai `{order}` + implicit binding, customer pakai `{orderNumber}` + string). Override global akan collision. Kalau mau, pakai pola: bikin ViewModel / Presenter yang override hanya untuk view, atau konsistenkan naming convention route param.
4. **Pesan error "Pesanan tidak ditemukan... telah dihapus atau belum dibuat" misleading.** Pesan ini暗示 order deleted/never-created, padahal realita: order **exists** tapi lookup pakai key yang salah. Pesan harusnya: "Tidak dapat menemukan pesanan terkait. Silakan kembali ke daftar pesanan." Tapi ini di luar scope Fix #20.
**Log Keyword:** route helper, getRouteKeyName, Model bind, primary key, order_number, identifier field, payment.pay, route resolution, Laravel pitfall
**Deploy:** Edit 1 view file (1 kata). Sebelum production:
1. `git pull origin main`
2. `php artisan view:clear` (Blade cache)
3. Test manual: login customer → buat order → close Midtrans → di `/pesanan/{order_number}` klik "Bayar Sekarang" → harus redirect ke `/pesanan/{order_number}/bayar` (string), lalu Midtrans popup terbuka lagi.

---

## Fix #19 — DropshipController::getDropshipper() abort(redirect(...)) Salah Sintaks

**Tanggal:** 2026-08-31
**File:** `app/Http/Controllers/Dropship/DropshipController.php`
**Gejala:** Method `DropshipController::getDropshipper()` di line 37 pakai `abort(redirect()->route('home')->with('error', '...'))`. Syntax ini **salah** — `abort()` di Laravel menerima HTTP status code (int) atau exception, bukan `RedirectResponse`. Saat dijalankan untuk user tanpa record dropshipper, method ini akan throw `TypeError`/`BadMethodCallException` (bukan redirect). Method dipanggil 9× di file yang sama, jadi 9 titik potensi failure saat user non-dropshipper coba akses endpoint dropship.
**Akar:** Salah kaprah penggunaan `abort()` API. Developer sepertinya bermaksud "redirect ke home dengan flash error", tapi pakai API yang salah. Bug laten — belum ada user non-dropshipper yang akses route ini di production (semua route dropship diproteksi middleware `auth.dropship`), tapi akan muncul begitu ada percobaan akses langsung atau bug di middleware.
**Fix:** Ganti dari `abort(redirect(...))` jadi `throw new HttpResponseException(redirect(...))`:
  ```php
  use Illuminate\Http\Exceptions\HttpResponseException;  // ← tambah use

  // di method getDropshipper():
  if (!$dropshipper) {
      throw new HttpResponseException(
          redirect()->route('home')->with('error', 'Akses ditolak. Anda bukan dropshipper.')
      );
  }
  ```
**Kenapa `HttpResponseException` bukan alternatif lain:**
| Alternatif | Masalah |
|------------|---------|
| `abort(403, 'msg')` | Render halaman error 403 generic, bukan redirect ke home — beda dari intent asli |
| `return redirect()->route('home')->with(...)` + ubah return type ke `Dropshipper\|RedirectResponse` | Invasi 9 call sites yang semuanya expect `Dropshipper`, harus handle 2 type |
| `abort(redirect(...))` (kode lama) | Throw TypeError karena `abort()` tidak terima RedirectResponse |

`HttpResponseException` (Laravel built-in) adalah exception yang otomatis di-handle oleh Laravel `ExceptionHandler` untuk **return** response di dalamnya — bukan render halaman error. Method signature `protected function getDropshipper(...): Dropshipper` tetap valid karena exception tidak dianggap return value oleh type system.
**Verifikasi:** Skrip `verify_fix19.php` (3 test, sudah dihapus):
| Test | Skenario | Hasil |
|------|----------|-------|
| 1 | `php -l` syntax | PASS |
| 2 | User tanpa record dropshipper → panggil via Reflection | PASS — throw `HttpResponseException` dengan `RedirectResponse` ke `http://raystore.test` (route `home`), flash `error` = "Akses ditolak. Anda bukan dropshipper." |
| 3 | User dengan record dropshipper → return | PASS — return `Dropshipper` object id=1 (signature tidak rusak) |
**Pelajaran:**
1. **`abort()` API di Laravel menerima 3 bentuk**: `abort($code, $message, $headers)` atau `abort(response(...))` (Laravel 9+). `abort(redirect(...))` **salah** — `redirect()` return `RedirectResponse` bukan `int`. Lebih clean untuk redirect pakai `return` atau `HttpResponseException`.
2. **Gunakan `HttpResponseException`** saat butuh return response tapi di tengah-tengah method yang return type-nya bukan Response. Exception pattern-nya tidak invasif ke signature.
3. **Audit method protected/helper** yang dipanggil banyak kali — bug di sana bisa multiplier. 9 call sites untuk `getDropshipper()` artinya 9 titik failure kalau method ini bermasalah.
4. **Bug laten yang terproteksi middleware** tetap harus di-fix. Middleware `auth.dropship` saat ini menutupi bug ini, tapi jika di kemudian hari ada refactor (mis. allow guest view catalog), bug akan langsung muncul.
**Log Keyword:** abort redirect, HttpResponseException, abort() misuse, return type signature, protected helper method, dropshipper guard
**Deploy:** Edit 1 file (`DropshipController.php`) — tambah 1 `use` + ubah 4 baris. Sebelum production: `php -l` + test manual akses `/dropship` sebagai user non-dropshipper (seharusnya redirect ke home).

---

## Fix #18 — Checkout Place Order Error: Undefined $affiliateId & Missing VoucherUsage Import

**Tanggal:** 2026-08-31
**File:** `app/Http/Controllers/Shop/CheckoutController.php`
**Gejala:** Setelah voucher RAYLIFE berhasil di-apply (Fix #16 #17) di `/checkout/payment`, klik "Place Order" → `ErrorException: Undefined variable $affiliateId at CheckoutController.php:301`. Bug ini 100% reproducible untuk SEMUA user role (customer, affiliate, distributor), bukan hanya role tertentu.
**Akar — 2 bug dalam 1 file:**
**Bug A (line 301):** `$affiliateId` hanya di-set di dalam `if ($user->isAffiliate() && ...) { ... } elseif ($user->distributor && ...) { ... }`. Tidak ada `else` untuk customer biasa → `$affiliateId` undefined → line 301 (`if (!$affiliateId)`) throw `ErrorException`. `$referralCode` juga punya pola sama — di-set hanya dari session di line 308, undefined kalau session kosong.
**Bug B (line 199 & 359):** `VoucherUsage::where(...)` dan `VoucherUsage::create([...])` dipakai tapi **`use App\Models\Ecommerce\VoucherUsage;` TIDAK ADA** di header `use` statements (line 1-15). Class akan error `Class "VoucherUsage" not found` saat runtime, tapi bug ini sempat tertutupi karena:
- Line 199 ada di dalam `if ($voucher->usage_limit_per_user)` — kalau null, skip.
- Line 359 ada di `if ($voucher)` — kalau voucher tidak sampai ke `store()`, skip.
- Test verifikasi sebelumnya pakai voucher dengan `usage_limit_per_user = null` (RAYLIFE), sehingga kedua jalur ke-skip dan bug tidak muncul.

Verifikasi definitive: dari `class_exists('VoucherUsage')` di namespace `App\Http\Controllers\Shop` → return `false` (tidak ada FQCN resolution otomatis di PHP).
**Fix:**
- **Inisialisasi di awal method `store()`** (line 289-290):
  ```php
  $affiliateId = null;
  $referralCode = null;
  ```
  Tempatkan sebelum blok kondisional `if/elseif` yang memodifikasinya. Konsisten dengan pola defensive coding yang dipakai programmer lain di file ini (e.g. `$subtotal = 0;`, `$voucherDiscount = 0;` di line 246 & 278).
- **Tambah `use` statement** (line 10):
  ```php
  use App\Models\Ecommerce\VoucherUsage;
  ```
  Lokasi: setelah `use App\Models\Ecommerce\Voucher;` (line 9), sesuai urutan alphabetical + dependency.
**Verifikasi:** Skrip `verify_fix18.php` (4 test, sudah dihapus):
| Test | Skenario | Hasil |
|------|----------|-------|
| 1 | Inisialisasi `$affiliateId = null` ada di awal `store()` | PASS (line 289) |
| 2 | Inisialisasi `$referralCode = null` ada di awal `store()` | PASS (line 290) |
| 3 | `Order::create` dengan `affiliate_id = null` | PASS — order id=31, `affiliate_id=NULL` |
| 4 | End-to-end: customer place order + voucher RAYLIFE via simulated auth | PASS — HTTP 302 redirect, **no `Undefined variable` error** |
| Syntax | `php -l CheckoutController.php` | 0 error |
**Audit Pola Serupa:** Saya minta explore agent scan semua controller di `app/Http/Controllers/{Shop,Dropship,Admin}`. Hasil: **TIDAK ADA** pola `if/elseif tanpa init` di file lain. Fix #18 cukup terisolasi.
**Bug Lain yang Ditemukan (di luar Fix #18, dicatat untuk fix terpisah):**
| # | Lokasi | Bug |
|---|--------|-----|
| 1 | `app/Http/Controllers/Dropship/DropshipController.php:37` | `abort(redirect()->route('home')->with(...))` salah sintaks — `abort()` harusnya menerima HTTP code/exception, bukan RedirectResponse. Akan throw `BadMethodCallException`/`InvalidArgumentException` runtime. |
| 2 | `voucher_usages.user_id` (tabel) | NOT NULL tanpa default. Aman untuk flow checkout (user selalu login) tapi akan jadi bom bila ada script/cron yang insert dengan user_id null. |
**Pelajaran:**
1. **Defensive initialization wajib** untuk variabel yang di-set dalam `if/elseif` lalu dipakai di bawah. Selalu inisialisasi `= null`/`= 0`/`= []` di awal method.
2. **Audit `use` statements berkala**. Class reference tanpa `use` tidak akan terdeteksi oleh IDE statik (kadang) atau `php -l` (yang hanya cek sintaks). Bug ini laten sampai dieksekusi.
3. **Test verifikasi harus cover cabang yang TIDAK dieksekusi di kondisi normal**. Test 4 pakai voucher dengan `usage_limit_per_user = null` sehingga jalur `if ($voucher->usage_limit_per_user)` di `applyVoucher()` ke-skip. Kalau voucher punya nilai non-null, bug B di line 199 akan muncul.
4. **Periksa method `abort()` di Laravel**. `abort($code, $message, $headers)` atau `abort(response())` (Laravel 9+). `abort(redirect(...))` salah kaprah.
**Log Keyword:** undefined variable, affiliate_id, referral_code, use statement missing, defensive initialization, VoucherUsage, abort() misuse
**Deploy:** Edit 1 file (`CheckoutController.php`) — tambah 2 baris init + 1 baris `use`. Sebelum production: `php -l` + test manual place order dengan & tanpa voucher.

---

## Fix #17 — Voucher "Belum Berlaku" Padahal Tanggal Valid (Timezone UTC vs WIB)

**Tanggal:** 2026-08-31
**File:** `config/app.php`, `.env`
**Gejala:** Setelah Fix #16 (voucher berhasil dibuat), admin coba pakai voucher RAYLIFE di `/checkout/payment` → error "Voucher belum berlaku." Padahal di list voucher terlihat `valid_from = 2026-08-31 14:50:00` (jam baru saja) dan `valid_until = 2026-10-31`.
**Akar:** **Timezone mismatch 3-arah** antara Laravel app, MySQL session, dan input user:
| Layer | Timezone | Nilai saat kejadian |
|-------|----------|---------------------|
| `config('app.timezone')` (Laravel) | **UTC** (hardcoded) | `Carbon::now()` = `2026-08-31 07:54 UTC` |
| Windows Server (MySQL `@@session.time_zone = SYSTEM`) | **Asia/Jakarta (WIB, UTC+7)** | `DB NOW()` = `14:54 WIB`, `DB UTC_TIMESTAMP()` = `07:54 UTC` |
| User input form `datetime-local` | WIB (jam laptop user) | `14:50` |

**Rantai kerusakan:**
1. User ketik `14:50` di form input → Laravel `Carbon::parse('14:50')` interpret as **UTC** (karena `app.timezone=UTC`) → simpan literal `14:50:00`
2. MySQL kolom `timestamp` **auto-convert UTC ↔ session TZ** saat simpan. Session TZ=SYSTEM=WIB → `14:50 UTC` di-convert jadi `21:50 WIB` tersimpan
3. Saat di-select untuk validasi, MySQL kembalikan ke **session TZ=WIB** → `21:50 WIB` di Carbon
4. Carbon baca `21:50` as **UTC** (app.timezone) → jadi `21:50 UTC` = `04:50 WIB besok`
5. `Carbon::now()` UTC = `07:54`, bandingkan dengan `valid_from` = `21:50 UTC` → `07:54 < 21:50` → **"voucher belum berlaku"**

Ini bug laten di semua fitur yang bandingkan `now()` dengan timestamp dari DB: voucher validity, schedule post, masa aktif affiliate/dropshipper, dll.
**Fix:**
- `config/app.php:68` ganti dari `'timezone' => 'UTC'` → `'timezone' => env('APP_TIMEZONE', 'Asia/Jakarta')`
- `.env` tambah `APP_TIMEZONE=Asia/Jakarta`
- `php artisan config:clear` untuk invalidate any cached config
- **Tidak perlu hapus data voucher lama**: voucher RAYLIFE yang sudah ada di DB (`14:50 WIB` literal di kolom) sekarang langsung valid tanpa migrasi data, karena Carbon akan parse string `14:50` as WIB (app TZ) → cocok dengan `now()` WIB.
**Verifikasi:** Skrip `verify_fix17.php` (5 test, sudah dihapus):
| Test | Skenario | Hasil |
|------|----------|-------|
| 1 | Voucher RAYLIFE existing (valid_from 14:50 WIB) | PASS — `now() >= valid_from` YES |
| 2 | Voucher baru, `valid_from = besok` | PASS — ditolak "belum berlaku" |
| 3 | Voucher baru, `valid_until = kemarin` | PASS — ditolak "kadaluarsa" |
| 4 | Voucher baru, `valid_from = sekarang` | PASS — langsung valid |
| 5 | End-to-end `POST /checkout/apply-voucher` dengan RAYLIFE (via simulated auth) | PASS — voucher masuk session, no `voucher_error` |
**Pelajaran:**
1. **Selalu cek 3-layer time coherence**: `app.timezone` ↔ `date.timezone` (php.ini) ↔ `@@session.time_zone` (MySQL). Kalau satu beda, semua perbandingan `now()` vs kolom timestamp **rusak silently**.
2. **`timestamp` di MySQL = jebakan**. Selalu prefer `datetime` untuk data waktu aplikasi (timestamp auto-convert ke UTC saat simpan, sehingga kacau kalau app TZ bukan UTC). Cek apakah kolom-kolom kritis di project masih pakai `timestamp` vs `datetime`.
3. **Form `datetime-local` kirim string tanpa TZ info**. Saat server TZ bukan UTC, wajib `Carbon::parse($input)->setTimezone(app.timezone)` atau set app.timezone eksplisit match dengan ekspektasi user.
4. **Default `UTC` di `config/app.php` Laravel adalah jebakan untuk aplikasi regional**. Untuk app Indonesia yang server & user sama-sama WIB, default harus `Asia/Jakarta`.
**Log Keyword:** timezone mismatch, app.timezone, valid_from, valid_until, voucher belum berlaku, datetime-local, MySQL session timezone, Carbon::now, UTC vs WIB
**Deploy:** Edit 2 file (.env + config/app.php) + `config:clear`. Sebelum production: pastikan environment variable `APP_TIMEZONE` di-set di server (via .env atau PHP-FPM pool); test voucher di staging.

---

## Fix #16 — Voucher Schema Sync: min_purchase & usage_limit_per_user NULL Error Saat Tambah Voucher Baru

**Tanggal:** 2026-08-31
**File:** `database/migrations/2026_08_31_120000_sync_voucher_schema.php` (baru), `app/Http/Controllers/Admin/VoucherController.php`, `resources/views/admin/promo/voucher.blade.php`
**Gejala:** Admin klik "Tambah Voucher" di `/admin/vouchers`, isi semua field kecuali **Min. Pembelian** (biarkan kosong karena memang opsional di form), klik Simpan → error `Illuminate\Database\QueryException: SQLSTATE[23000] Integrity constraint violation: 1048 Column 'min_purchase' cannot be null`. INSERT mati di kolom `min_purchase` walaupun `value` dan tanggal sudah dikirim. Bug yang sama akan muncul untuk `usage_limit_per_user` saat user kosongi field "Batas Per User".
**Akar:** Inkonsistensi 3 arah antara DB ↔ Form ↔ Controller:
1. **Migration** `vouchers.min_purchase` → `NOT NULL DEFAULT 0` (di tabel aktual hasil ALTER manual sebelumnya)
2. **Form** `voucher.blade.php:187` → tidak ada atribut `required`, opsional
3. **Controller** validasi `'min_purchase' => 'nullable|numeric|min:0'` → boleh null
Hasilnya: user kosongkan → controller izinkan null → Eloquent kirim `?` (NULL) → MySQL strict mode tolak. Bug laten sama ada di `usage_limit_per_user` (NOT NULL DEFAULT 1 di DB, nullable di controller+form). Bila user_apply voucher di checkout, `CheckoutController.php:359` juga akan crash karena `VoucherUsage::create([...'discount_amount' => ...])` refer kolom yang sebelumnya tidak ada.
**Fix:**
- **Migration** `2026_08_31_120000_sync_voucher_schema.php`:
  - `vouchers.min_purchase` → ubah jadi `NULL DEFAULT NULL` via raw `ALTER TABLE ... MODIFY` (karena `doctrine/dbal` tidak terinstall di project ini, tidak bisa pakai `->change()`)
  - `vouchers.usage_limit_per_user` → ubah jadi `NULL DEFAULT NULL` (sama alasannya)
  - Untuk `voucher_usages.discount_amount` dan kolom-kolom lain (`name`, `description`, `max_discount`, `usage_limit`, `usage_count`, `valid_from`, `valid_until`) — sudah ada di DB dari ALTER manual sebelumnya, jadi tidak ditambah ulang. `Schema::hasColumn()` dicek via info kolom `SHOW COLUMNS` di skrip verifikasi pra-migrasi.
  - `down()` mengembalikan ke `NOT NULL DEFAULT 0`/`1` untuk konsistensi rollback.
- **Controller** `VoucherController.php`: tambah safety net di `store()` & `update()`:
  ```php
  $data['min_purchase']        = $data['min_purchase']        ?? 0;
  $data['max_discount']        = $data['max_discount']        ?? null;
  $data['usage_limit']         = $data['usage_limit']         ?? null;
  $data['usage_limit_per_user']= $data['usage_limit_per_user']?? null;
  ```
  `min_purchase` di-default `0` (bukan `null`) supaya konsisten dengan logika checkout `$voucher->min_purchase && $subtotal < $voucher->min_purchase` (null akan di-skip → voucher tanpa min).
- **View** `voucher.blade.php`: tambah hint text di bawah 4 field opsional (Min. Pembelian, Maks. Diskon, Batas Penggunaan, Batas Per User) supaya admin non-teknis paham kapan harus dikosongkan.
**Verifikasi:** Skrip `verify_fix16.php` (5 test, sudah dihapus setelah lulus):
| Test | Skenario | Hasil |
|------|----------|-------|
| 1 | POST `/admin/vouchers` dengan `min_purchase` TIDAK dikirim + tanggal valid | PASS — voucher dibuat, id=3, `min_purchase=0.00` |
| 2 | POST `/admin/vouchers` dengan semua field terisi | PASS — voucher dibuat, `type=fixed`, `value=25000.00`, `min_purchase=100000.00` |
| 3 | POST dengan `valid_until < valid_from` | PASS — `ValidationException` ditolak |
| 4 | `VoucherUsage::create([...'discount_amount' => 12345])` | PASS — id=5 tersimpan, kolom berfungsi |
| 5 | Data existing `TESTINGVOUCHER` (usage_count=3) | PASS — utuh, tidak rusak |
| Syntax | `php -l` controller, migration, view | 0 error |
**Pelajaran:**
1. **DB ↔ Form ↔ Controller ↔ Model harus selalu sync.** Migration asli tidak lengkap, lalu di-ALTER manual di luar Laravel tanpa bikin file migration baru → knowledge hilang. Selalu buat migration file哪怕 perubahan 1 kolom.
2. **`doctrine/dbal` opsional di Laravel 12** — jika tidak ada, `->change()` tidak jalan. Pakai raw `ALTER TABLE ... MODIFY` adalah fallback yang reliable dan portable (cek compatibility MySQL & MariaDB).
3. **Validasi `nullable` di controller ≠ nullable di DB.** Waspadai: kolom NOT NULL dengan default value TIDAK otomatis terisi default saat Eloquent kirim NULL eksplisit. Selalu tambahkan safety net di controller atau buat kolom nullable di DB.
4. **Test data harus dijaga.** Voucher existing `TESTINGVOUCHER` punya `usage_count=3` dari order sebelumnya — pastikan ALTER tidak menghapus/mengubah nilai history.
**Log Keyword:** voucher, min_purchase, usage_limit_per_user, null integrity constraint, ALTER TABLE MODIFY, doctrine dbal fallback, raw sql migration, nullable safety net
**Deploy:** Migration sudah dijalankan di dev DB (raystore). Sebelum push ke production: jalankan `php artisan migrate` di server, dan backup DB dulu. Tidak ada perubahan kode yang memerlukan restart service.

---

## Fix #15 — UX Form: Info Box Friendly + Bintang Wajib + Warna Sesuai Brand

**Tanggal:** 2026-08-28
**File:** `resources/views/auth/affiliate/register-form.blade.php`, `resources/views/auth/register.blade.php`, `resources/views/dropship/auth/register-form.blade.php`, `resources/views/auth/login.blade.php`, `resources/views/auth/admin-login.blade.php`, `app/Http/Controllers/Affiliate/AffiliateRegistrationController.php`
**Gejala:** Form pendaftaran dan login kurang informatif untuk user (bapak/ibu). Tidak ada info flow, warna tidak sesuai brand, email affiliate tidak wajib.
**Akar:** Form terlalu minimalis; user bingung tanpa panduan. Affiliate pakai warna biru (seolah dropshipper), email affiliate tidak wajib (padahal Fix #8 sudah bilang email opsional tapi sekarang mau wajib).
**Fix:**
- **Affiliate register** (`/partner/daftar/mulai`): Warna info box ganti biru→hijau (sesuai brand affiliate). Email jadi **WAJIB** (controller + view). Bintang (*) di: Nama, Email, WhatsApp, Password, Konfirmasi. Info box "Belum punya kode referral?" dipindah ke atas field.
- **User register** (`/register`): Tambah flow info box (pelanggan) + ref-info box di atas field referral. Bintang di: Nama, Password, Konfirmasi Password.
- **Dropshipper register** (`/dropship/daftar/mulai`): Tambah flow info box (tanpa deposit, aktif 1×24 jam). Bintang di: Nama, Nama Toko, Password, Konfirmasi Password. Teks "Sudah punya akun" diperjelas.
- **Login** (`/login`): Tambah flow info box (halaman pelanggan).
- **Admin login** (`/admin/login`): Tambah flow info box (khusus karyawan) + partner note (link affiliate/dropshipper).
- **Controller** (`AffiliateRegistrationController`): Email rule `nullable` → `required`.
**Verifikasi:** Buka semua halaman form → cek warna info box (hijau=affiliate, biru=dropshipper), bintang wajib, info box di atas field referral.
**Pelajaran:** Warna biru = dropshipper, hijau = affiliate/pelanggan. Warna harus konsisten dengan brand identity tiap user type.
**Log Keyword:** info box friendly, bintang wajib, email required affiliate, warna brand, referral info

---

**Tanggal:** 2026-08-28
**File:** `app/Http/Controllers/Admin/ProductController.php`, `routes/admin.php`, `resources/views/admin/product/index.blade.php`, `app/Console/Commands/ActivateAllProducts.php`
**Gejala:** Admin perlu mengaktifkan banyak produk sekaligus (baik yang published maupun yang di trash). Tidak ada mekanisme bulk action.
**Akar:** Tidak ada fitur bulk activate; produk di trash harus Pulihkan satu-per-satu. Plus: data produk dari POS/ERP menggunakan `status = 'published'` dan `'archived'` (tidak sesuai enum `active|inactive|draft` di migration), sehingga normalisasi diperlukan.
**Fix:**
- **UI Admin (`index.blade.php`):** Tambah bulk action bar dengan (1) select-all checkbox + "Aktifkan Terpilih", (2) tombol "Aktifkan Semua". Produk `draft` otomatis disabled (tidak bisa dipilih).
- **Controller (`bulkActivate`):** Restore trashed + normalize `published`/`archived`/`inactive` ke `'active'` (exclude draft & testing by name).
- **Controller (`activateAll`):** Restore semua trashed + normalisasi semua non-active sekaligus (exclude draft & testing by name).
- **Helper (`isTestingProduct`):** Deteksi produk testing via nama yang mengandung: "test", "testing", "uji", "percobaan".
- **Artisan Command (`products:activate-all`):** `php artisan products:activate-all` dengan opsi `--dry-run` untuk preview sebelum eksekusi. Tabel ringkasan per kategori produk (trash/published/archived/inactive/active/draft/testing).
**Verifikasi:** `php artisan products:activate-all` → 37 produk dinormalisasi, 1 Testing Product tetap di trash. Total 38 aktif, 0 status tidak normal.
**Pelajaran:** Data import dari POS/ERP bisa pakai status value yang tidak sesuai enum migration. Perlu normalisasi manual saat import.
**Log Keyword:** bulk activate, restore trash, activate all products, mass activation, published archived

## Fix #11 — Shipping Methods: Data Kurir Kosong di Admin

**Tanggal:** 2026-08-11
**File:** `app/Console/Commands/SeedKomerceCouriers.php`, `app/Http/Controllers/Admin/ShippingMethodController.php`, `resources/views/admin/shipping-methods/index.blade.php`, `routes/admin.php`
**Gejala:** Halaman Metode Pengiriman di admin kosong — tidak ada data kurir (JNE, J&T, dll). User mengharapkan data sudah ada dari Komerce/RajaOngkir.
**Akar:** Shipping methods adalah tabel manual yang harus di-seed. Tidak ada data default. Tabel `shipping_methods` kosong saat fresh install.
**Fix:**
- Command `php artisan komerce:seed-couriers` untuk seed 14 kurir (JNE, J&T, SiCepat, POS, TIKI, Ninja, Grab, Gojek)
- Tombol "🔄 Sync dari Komerce" di halaman admin shipping methods
- Stats bar: jumlah aktif / nonaktif / total
- Endpoint `POST /admin/shipping-methods/sync` yang melakukan sync yang sama
**Verifikasi:** Buka `/admin/shipping-methods` → klik "Sync dari Komerce" → 14 metode kurir harus muncul
**Pelajaran:** Data master (kurir, bank, dll) harus di-seed atau ada tombol "Setup Default" agar admin tidak perlu input manual.
**Log Keyword:** shipping methods kosong, komerce, kurir, JNE, seed

---

## Fix #12 — Admin Sidebar: Restructure Section Yang Ngaco

**Tanggal:** 2026-08-11
**File:** `resources/views/admin/layouts/sidebar.blade.php`
**Gejala:** Distributor masuk ke section "Produk & Bisnis" padahal distributor bukan produk. Dropshipper masuk ke section "Pesanan" yang bikin bingung.
**Akar:** Section sidebar asal-asalan. Tidak ada logical grouping.
**Fix — Struktur Sidebar Baru:**

| Section | Isi |
|---------|-----|
| 🤝 Mitra Bisnis | Distributor (dropdown), Affiliate (dropdown: Semua/Basic/Growth/Champion/Verifikasi) |
| 🛍️ Produk & Promo | Produk (dropdown), Promo & Voucher (dropdown), Sampel Produk |
| 📦 Pesanan | Pesanan Affiliate, Dropshipper (dropdown) |
| 💰 Keuangan | Komisi & Payout, Reward & Bonus, Affiliate Tier |
| 🏪 Toko & Pengiriman | Pengaturan (dropdown: Tampilan/Pembayaran/Pengiriman/Sosmed), Banner Homepage, Metode Pengiriman, Lokasi Gudang |
| 👥 Pengguna | Customer/User, Karyawan, Pesan Masuk |
| ⚙️ Akun | Lihat Storefront, Logout |
**Verifikasi:** Buka `/admin` → cek sidebar → semua menu harus masuk section yang logis dan bisa dipahami admin non-teknis.
**Pelajaran:** Sidebar adalah navigasi utama. Admin yang tidak paham coding harus bisa menemukan menu tanpa bertanya.
**Log Keyword:** admin sidebar, restructure, distributor salah section, dropshipper

---

## Fix #13 — Midtrans Toggle: Toggle OFF = User Tidak Bisa Checkout

**Tanggal:** 2026-08-11
**File:** `app/Http/Controllers/Admin/SettingController.php`, `routes/admin.php`, `resources/views/admin/settings/index.blade.php`, `app/Http/Controllers/Shop/CheckoutController.php`, `app/Http/Controllers/Shop/PaymentController.php`
**Gejala:** Admin mau nonaktifkan pembayaran Midtrans tapi toggle tidak berfungsi / tidak ada feedback.
**Akar:** Toggle sudah berfungsi (dari Fix #1-Fix #10 sebelumnya), tapi UI settings tab Pembayaran kurang informatif. Admin tidak tahu bahwa OFF = checkout mati total.
**Fix:**
- Endpoint dedicated `POST /admin/settings/toggle-midtrans`
- 3 summary cards: Status Toggle | API Keys (.env) | Mode (Sandbox/Production)
- Warning box saat OFF: "⚠️ Pembayaran Nonaktif! User tidak akan bisa checkout"
- API keys checklist dengan ✓/✗ untuk setiap key
- Panduan cara dapat API Key dari dashboard Midtrans
- Metode pembayaran yang didukung ditampilkan dalam grid (Credit Card, GoPay, OVO, DANA, dll)
- Toggle ON → halaman reload agar semua state update
**Verifikasi:** Buka `/admin/settings` → tab Pembayaran → toggle OFF → cek checkout storefront → tombol checkout hilang, muncul warning.
**Pelajaran:** Setiap toggle harus punya konsekuensi yang jelas dan feedback visual yang kuat.
**Log Keyword:** midtrans toggle, payment gateway, checkout OFF, settings admin payment

---

## Fix #1 — About Section Homepage Kosong: Gambar Tidak Muncul

**Tanggal:** 2026-08-11
**File:** `resources/views/home/index.blade.php`
**Gejala:** Section About di homepage hanya text-based, tidak ada gambar meskipun user mengharapkan "Gambar About (Kiri)" (gambar kiri, teks kanan) dan "Gambar About (Kanan)" (teks kiri, gambar kanan).
**Akar:** Section About sebelumnya hanya berisi 3 point text tanpa gambar. Tidak ada asset gambar yang di-hardcode.
**Fix:** Mengganti section About dengan dua blok baru: (1) About Blok 1 — image kiri + text kanan, (2) About Blok 2 — text kiri + image kanan. Menggunakan placeholder images (picsum.photos) yang bisa diganti user nanti.
**Verifikasi:** Buka homepage, scroll ke section About, harus terlihat 2 blok dengan gambar di kiri-kanan secara bergantian.
**Pelajaran:** Section yang didesain tanpa gambar akan kosong jika tidak ada asset yang diload. About section perlu minimal 1-2 gambar representatif.
**Log Keyword:** about section homepage, gambar about, image left right

---

## Fix #2 — Affiliate Referral Link: Redirect ke Katalog / Katalog, Bukan /store

**Tanggal:** 2026-08-11
**File:** `routes/front.php`
**Gejala:** Link affiliate `/ref/{code}` redirect ke `/store?ref={code}`. User mengira ini bermasalah karena ingin link langsung ke katalog.
**Akar:** Redirect target hardcoded ke `/store`. Sementara `/store` dan `/katalog` adalah halaman yang sama, tapi user butuh kejelasan. Juga, route `/katalog` ada dan bisa dipakai langsung.
**Fix:** Ubah redirect dari `/store?ref=` menjadi `/katalog?ref=` agar URL lebih intuitif dan konsisten dengan route catalog yang tersedia.
**Verifikasi:** Share link affiliate (misal `/ref/XXXXX`) via WhatsApp, buka di HP/PC — harus redirect ke `/katalog?ref=XXXXX` (bukan `/store`).
**Pelajaran:** `/store` dan `/katalog` sama, tapi user lebih familiar dengan "katalog". Gunakan URL yang paling intuitif.
**Log Keyword:** affiliate link, referral redirect, katalog, store, /ref/

---

## Fix #3 — Teks Upload KTP Ambigu: "Seret" Dihilangkan

**Tanggal:** 2026-08-11
**File:** `resources/views/affiliate/verification/index.blade.php`
**Gejala:** Teks "Klik / seret foto KTP" dan "Klik / seret foto selfie + KTP" menggunakan kata "seret" yang ambigu dan tidak umum dipakai user Indonesia.
**Akar:** Copy-paste dari UI western yang pakai "drag". User Indonesia tidak familiar dengan istilah ini.
**Fix:** Ganti "Klik / seret" menjadi "Klik untuk upload" — lebih jelas dan universal untuk semua kalangan umur.
**Verifikasi:** Buka halaman verifikasi affiliate, cek teks di area upload KTP dan selfie.
**Pelajaran:** Copy text dari internet perlu disesuaikan dengan konteks lokal. "Seret" = "drag" dalam bahasa Indonesia yang tidak natural.
**Log Keyword:** upload ktp, seret, drag, ambigu

---

## Fix #4 — Selfie Menjadi WAJIB di Verifikasi Affiliate

**Tanggal:** 2026-08-11
**File:** `app/Http/Controllers/Affiliate/VerificationController.php`, `resources/views/affiliate/verification/index.blade.php`
**Gejala:** Foto selfie opsional (nullable) di verifikasi affiliate. User ingin ini WAJIB untuk keamanan verifikasi.
**Akar:** Tadinya selfie dibuat opsional, tapi verifikasi tanpa selfie menyulitkan admin untuk konfirmasi identitas.
**Fix:**
- Di controller (`saveStep` step 0): hapus `nullable` dari validasi `selfie_photo`, jadi `image|mimes:jpg,jpeg,png|max:5120` (required)
- Di controller (`submit`): tambah `selfie_photo_path` ke array `$required`
- Di view: hapus `<span class="opt">(opsional)</span>` dari label selfie, ubah label jadi `<span class="req">*</span>` (wajib)
**Verifikasi:** Coba submit verifikasi tanpa selfie → harus muncul error "Foto Selfie dengan KTP"
**Pelajaran:** Selfie dengan KTP adalah data verifikasi identitas paling aman. Jika opsional, verifikasi jadi tidak konsisten.
**Log Keyword:** selfie wajib, verifikasi affiliate, selfie_photo

---

## Fix #5 — Admin Tidak Bisa Melihat Foto KTP & Selfie di Verifikasi

**Tanggal:** 2026-08-11
**File:** `app/Http/Controllers/Admin/VerificationController.php`
**Gejala:** Admin buka halaman review verifikasi tapi foto KTP dan selfie tidak terlihat. Photos tidak appear di admin panel.
**Akar:** Fotos disimpan di `storage/app/public/verification/ktp/` dan `storage/app/public/verification/selfie/`. Jika symlink storage tidak di-link dengan benar, foto tidak bisa di-load via `Storage::url()`.
**Fix:**
- Di controller `show()`: sebelum render view, cek apakah file ada dan validasi path
- Di model: `ktp_photo_path` dan `selfie_photo_path` sudah ada di fillable, tidak perlu hash (user butuh keamanan dua arah)
- Di view: `<img src="{{ Storage::url($affiliate->ktp_photo_path) }}"` sudah ada, tapi perlu handle case file tidak ditemukan dengan placeholder
- Tambah error handling di view: jika file tidak ada, tampilkan placeholder + pesan error
**Verifikasi:** Admin buka `/admin/verification/show/{id}` — harus melihat thumbnail KTP dan selfie yang bisa diklik untuk full size.
**Pelajaran:** Fotos sensitif TIDAK di-hash karena admin perlu bisa lihat. Hash satu arah (seperti bcrypt password) membuat data tidak bisa di-recover. Gunakan storage path biasa dengan access control.
**Log Keyword:** admin verifikasi foto, ktp photo, selfie photo, Storage::url

---

## Fix #6 — Sukses Submit Verifikasi: Tampilan Berhasil + Redirect

**Tanggal:** 2026-08-11
**File:** `app/Http/Controllers/Affiliate/VerificationController.php`, `resources/views/affiliate/verification/index.blade.php`
**Gejala:** Setelah submit verifikasi, tidak ada feedback sukses yang jelas. User bingung apakah data sudah terkirim. Flow: pembayaran → langsung ke persyaratan tanpa info yang jelas.
**Akar:** Submit verification mengembalikan JSON dengan redirect URL, tapi tidak ada handling UI yang memadai di frontend untuk case sukses. View step-success sudah ada tapi mungkin tidak di-trigger dengan benar.
**Fix:**
- Controller `submit()` sudah mengembalikan JSON dengan `message` dan `redirect`. Frontend `submitVerification()` perlu handle success case dengan menampilkan step-success screen
- Tambah alert sukses di paling atas halaman setelah submit berhasil
- Tambah countdown redirect ke dashboard setelah 5 detik
**Verifikasi:** Submit verifikasi → harus muncul screen "Selamat! Data Verifikasi Terkirim" dengan tombol kembali ke dashboard.
**Pelajaran:** Feedback UX adalah critical. Setiap action user harus ada konfirmasi visual.
**Log Keyword:** sukses verifikasi, submit verification, redirect, success screen

---

## Fix #7 — Keterangan NPWP: Potongan Pajak 2% (NPWP) vs 4% (Tanpa NPWP)

**Tanggal:** 2026-08-11
**File:** `resources/views/affiliate/verification/index.blade.php`
**Gejala:** User tidak tahu bahwa ada perbedaan potongan pajak antara yang punya NPWP dan yang tidak.
**Akar:** Label NPWP hanya "Nomor NPWP (opsional)" tanpa info bahwa ada konsekuensi pajak.
**Fix:** Tambahkan alert/warning box di bawah field NPWP yang jelas bunyinya:
> "ℹ️ Dengan NPWP: potongan pajak 2%. Tanpa NPWP: potongan pajak 4%."
**Verifikasi:** Buka step pembayaran di verifikasi affiliate → lihat keterangan NPWP.
**Pelajaran:** Info pajak harus transparan dari awal agar affiliate tidak kaget saat payout.
**Log Keyword:** npwp, pajak, 2%, 4%, potongan pajak

---

## Fix #8 — Email NULL di Database, WAJIB di Form Pendaftaran

**Tanggal:** 2026-08-11
**File:** `database/migrations/0001_01_01_000000_create_users_table.php`, `app/Http/Controllers/Affiliate/AffiliateRegistrationController.php`, `app/Http/Controllers/Auth/RegisterController.php` (atau auth controller), `resources/views/auth/affiliate/register-form.blade.php`, `resources/views/auth/register.blade.php`
**Gejala:** Email di database `users` kolom `email` adalah `unique()` dan `required()` di migration. Tapi user mau email jadi opsional di database (nullable) tapi tetap wajib di form pendaftaran.
**Akar:** Constraint database terlalu ketat. Affiliate bisa daftar tanpa email (misal via WhatsApp saja), tapi sistem tidak mengizinkan.
**Fix:**
1. Buat migration baru: `$table->string('email')->nullable()->change()` untuk tabel users
2. Di controller `AffiliateRegistrationController::register()`: hapus validasi `email` dari rules untuk user baru (biarkan `nullable`)
3. Di form `register-form.blade.php`: untuk Google user (yang sudah login), email tetap readonly/tidak tampil. Untuk user baru, email tetap tampil tapi HAPUS atribut `required`
4. Tambah validasi: `email` hanya di-unique jika tidak null
5. Phone tetap WAJIB untuk affiliate
**Verifikasi:** Daftar affiliate baru tanpa email → harus bisa, tapi login tetap butuh email/password atau Google OAuth.
**Pelajaran:** Constraint di level database vs form validasi adalah 2 hal berbeda. Database boleh nullable, form boleh mandatory.
**Log Keyword:** email nullable, wajib email, registration form, database users

---

## Fix #9 — Info Cut-off Affiliate Registration: Benefit 10% & Waktu Pengumpulan Sales

**Tanggal:** 2026-08-11
**File:** `resources/views/auth/affiliate/register-form.blade.php`
**Gejala:** Affiliate baru tidak tahu bahwa benefit 10% komisi dihitung per bulan kalender (cut-off tanggal 25). Affiliate yang daftar tanggal 23 hanya punya 2 hari untuk mencapai Rp10jt agar naik ke Growth (15%). Affiliate yang daftar tanggal 26 punya 30 hari penuh. Tidak ada info ini di halaman pendaftaran.
**Akar:** Informasi timing cut-off tidak pernah dicantumkan, membuat affiliate kecewa karena tidak bisa memenuhi target 10jt dalam 2 hari.
**Fix:** Tambahkan alert/warning box yang jelas di bagian atas form pendaftaran:
> "📅 Penting — Cut-off Periode Affiliate: Setiap affiliate baru dimulai dari komisi 10% per bulan. Periode komisi di-reset setiap tanggal 25. Affiliate yang mendaftar setelah tanggal 25 akan langsung memulai periode baru di bulan berikutnya."
**Verifikasi:** Buka `/partner/daftar/mulai` → lihat alert info cut-off di bagian atas.
**Pelajaran:** Timing information adalah critical untuk affiliate planning. Tanpa info ini, affiliate tidak bisa membuat keputusan yang tepat.
**Log Keyword:** cut-off affiliate, 10%, benefit, tanggal 25, periode komisi

---

## Fix #10 — Admin Sidebar: Verifikasi Menu & Dropdown Affiliate Bekerja

**Tanggal:** 2026-08-11
**File:** `resources/views/admin/layouts/sidebar.blade.php`
**Gejala:** Sidebar admin sebelumnya ada masalah (dikatakan AI sebelumnya ngawur soal sidebar). Perlu dicek apakah menu verifikasi dan dropdown affiliate berfungsi dengan benar.
**Akar:** Checked — sidebar sudah lengkap dengan menu verifikasi di dropdown affiliate dengan badge counter pending. Tidak ada masalah yang terdeteksi.
**Verifikasi:** Buka `/admin` → cek sidebar → Afiliasi dropdown → "Verifikasi Affiliate" harus ada badge jika ada yang pending.
**Pelajaran:** Validasi fisik lebih baik dari asumsi. Cek langsung sebelum declare "fix".
**Log Keyword:** admin sidebar, verifikasi menu, affiliate dropdown
