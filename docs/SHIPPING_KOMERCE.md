# Dokumentasi Shipping — Komerce Raja Ongkir API

## Overview

Raystore menggunakan **Komerce Raja Ongkir API** untuk menghitung ongkos kirim domestic Indonesia. Dokumentasi ini menjelaskan implementasi, endpoint yang digunakan, cara kerja, dan troubleshooting.

---

## Sumber Resmi

- **Dashboard Komerce**: https://collaborator.komerce.id/subscriptions
- **API Base URL (Live)**: `https://rajaongkir.komerce.id/api/v1/`
- **API Key**: disimpan di `.env` sebagai `RAJAONGKIR_API_KEY`

---

## Paket Berlangganan

| Paket | Harga | Limit | Fitur |
|-------|-------|-------|-------|
| **Starter (Free)** | Gratis | 100 request/hari | Shipping Cost API, Payment API, 17 kurir domestic |
| **Berbayar** | Mulai Rp 50.000/bulan | Lebih tinggi | Semua fitur |

> ⚠️ **Penting**: Pastikan akun Komerce dalam **Live Mode** (bukan Sandbox) untuk mendapatkan rate asli.

---

## Arsitektur Dropdown Alamat

Komerce naming berbeda dari standar administrative Indonesia. Berikut mapping-nya:

```
Standar Indonesia:           Komerce API Endpoint:
─────────────────────────────────────────────────
Province (Provinsi)         GET /destination/province
City (Kota/Kabupaten)       GET /destination/city/{province_id}   ← NAMUN...
District (Kecamatan)        GET /destination/district/{city_id}   ← ...DI SINI
Subdistrict (Kelurahan)     GET /destination/sub-district/{district_id}
Village (Desa)              (embedded di subdistrict)
```

**Catatan Penting**: Komerce naming tidak standar:
- `GET /destination/city/{province_id}` mengembalikan **DISTRICT (Kecamatan)**, bukan kota
- `GET /destination/district/{city_id}` mengembalikan **SUBDISTRICT (Kelurahan)**, bukan kecamatan
- `GET /destination/sub-district/{district_id}` mengembalikan **Village (Desa)**

---

## Endpoint yang Digunakan

### 1. Province List
```
GET https://rajaongkir.komerce.id/api/v1/destination/province
Header: key: API_KEY
```

**Response:**
```json
{
  "meta": { "code": 200, "status": "success" },
  "data": [
    { "id": 6, "name": "JAWA BARAT" },
    { "id": 9, "name": "DKI JAKARTA" }
  ]
}
```

**Implementasi**: Local DB (`indonesia_provinces`) karena data jarang berubah. Cached 24 jam.

---

### 2. Districts by Province (Bukan Cities!)
```
GET https://rajaongkir.komerce.id/api/v1/destination/city/{province_id}
Header: key: API_KEY
```

**Parameter**: `province_id` = ID dari province list

**Response:**
```json
{
  "meta": { "code": 200, "status": "success" },
  "data": [
    { "id": 1360, "name": "JAKARTA SELATAN", "zip_code": "0" },
    { "id": 1361, "name": "JAGAKARSA", "zip_code": "12630" }
  ]
}
```

> ⚠️ **WARNING**: Endpoint ini mengembalikan **Kecamatan** meskipun namanya "city". Data `id` yang dikembalikan adalah **Kecamatan ID** yang digunakan untuk endpoint cost calculation.

**Implementasi**: Di-cache 24 jam per province. Dipanggil saat user memilih province di dropdown.

---

### 3. Subdistricts by District (Bukan Districts!)
```
GET https://rajaongkir.komerce.id/api/v1/destination/district/{city_id}
Header: key: API_KEY
```

**Parameter**: `city_id` = ID kecamatan dari step sebelumnya

**Response:**
```json
{
  "meta": { "code": 200, "status": "success" },
  "data": [
    { "id": 68513, "name": "BALERAKSA", "zip_code": "53355" },
    { "id": 68514, "name": "GRANTUNG", "zip_code": "53355" }
  ]
}
```

> ⚠️ **WARNING**: Endpoint ini mengembalikan **Kelurahan/Desa** meskipun namanya "district". Data `id` yang dikembalikan adalah **Subdistrict ID** yang digunakan untuk cost calculation.

**Implementasi**: Di-cache 24 jam per city_id.

---

### 4. Villages by Subdistrict (Optional)
```
GET https://rajaongkir.komerce.id/api/v1/destination/sub-district/{district_id}
Header: key: API_KEY
```

**Parameter**: `district_id` = ID subdistrict dari step sebelumnya

**Response:**
```json
{
  "meta": { "code": 200, "status": "success" },
  "data": [
    { "id": 12345, "name": "NANJUNG", "zip_code": "40217" }
  ]
}
```

**Implementasi**: Optional. Village level tidak diperlukan untuk cost calculation, tapi berguna untuk alamat lengkap.

---

### 5. Cost Calculation by District (ENDPOINT UTAMA)
```
POST https://rajaongkir.komerce.id/api/v1/calculate/district/domestic-cost
Header: key: API_KEY
Content-Type: application/x-www-form-urlencoded
```

**Parameter (form-urlencoded):**

| Parameter | Tipe | Wajib | Deskripsi |
|-----------|------|-------|-----------|
| `origin` | string | Ya | District code asal (string, contoh: "320410") |
| `destination` | string | Ya | District code tujuan (string, contoh: "68513") |
| `weight` | int | Ya | Berat paket dalam gram (contoh: 400) |
| `courier` | string | Ya | Kode kurir (contoh: "jne", "jnt", "sicepat") |

**Contoh Request:**
```bash
curl -X POST "https://rajaongkir.komerce.id/api/v1/calculate/district/domestic-cost" \
  -H "key: API_KEY" \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "origin=320410&destination=68513&weight=400&courier=jne"
```

**Response Sukses:**
```json
{
  "meta": { "code": 200, "status": "success" },
  "data": [
    {
      "name": "Jalur Nugraha Ekakurir (JNE)",
      "code": "jne",
      "service": "CTC",
      "description": "JNE City Courier",
      "cost": 9000,
      "etd": "1 day"
    },
    {
      "name": "Jalur Nugraha Ekakurir (JNE)",
      "code": "jne",
      "service": "REG",
      "description": "Layanan Reguler",
      "cost": 31000,
      "etd": "3 day"
    }
  ]
}
```

**Response Error:**

| Code | Message | Penyebab |
|------|---------|----------|
| 400 | Calculate Domestic Shipping Cost not found | Kurir tidak tersedia untuk rute ini |
| 400 | Missing Params | Parameter wajib tidak ada |
| 422 | Invalid Courier | Kode kurir salah |
| 429 | Daily limit exceeded | Limit request tercapai |

---

### 6. Legacy Cost Endpoint (Fallback)
```
POST https://rajaongkir.komerce.id/api/v1/calculate/domestic-cost
Header: key: API_KEY
Content-Type: application/x-www-form-urlencoded
```

**Parameter:**

| Parameter | Tipe | Wajib | Deskripsi |
|-----------|------|-------|-----------|
| `origin` | int | Ya | City ID asal |
| `originType` | string | Ya | Tipe origin: "city" |
| `destination` | int | Ya | City/Subdistrict ID tujuan |
| `destinationType` | string | Ya | Tipe destination: "city" atau "subdistrict" |
| `weight` | int | Ya | Berat dalam gram |
| `courier` | string | Ya | Kode kurir |

**Catatan**: Endpoint ini lebih lama dan kurang akurat. Gunakan endpoint district untuk hasil terbaik.

---

### 7. Search Destination (Autocomplete)
```
GET https://rajaongkir.komerce.id/api/v1/destination/domestic-destination?search={keyword}&limit=10&offset=0
Header: key: API_KEY
```

**Parameter:**

| Parameter | Tipe | Wajib | Deskripsi |
|-----------|------|-------|-----------|
| `search` | string | Ya | Kata kunci pencarian (nama kota, kecamatan, kelurahan, kode pos) |
| `limit` | int | Tidak | Maksimum hasil (default: 10) |
| `offset` | int | Tidak | Offset pagination |

**Response:**
```json
{
  "meta": { "code": 200, "status": "success" },
  "data": [
    {
      "id": 68513,
      "label": "BALERAKSA, GRANTUNG, BANYAK KABUPATEN, 53355",
      "province_name": "JAWA BARAT",
      "city_name": "BANYAK KABUPATEN",
      "district_name": "GRANTUNG",
      "subdistrict_name": "BALERAKSA",
      "zip_code": "53355"
    }
  ]
}
```

---

## Kurir yang Didukung

### Domestic Shipping

| Courier | Kode | Cek Cost | Cek AWB | Notes |
|---------|------|---------|---------|-------|
| JNE | `jne` | ✅ | ✅ | REG, YES, CTC, JTR |
| SiCepat | `sicepat` | ✅ | ❌ | REG, HDS, BEST |
| J&T Express | `jnt` | ✅ | ✅ | EZ |
| TIKI | `tiki` | ✅ | ✅ | REG, ONS, DAT, ECO, TRC |
| POS Indonesia | `pos` | ✅ | ✅ | Reguler, Sameday, Nextday |
| Ninja Express | `ninja` | ✅ | ✅ | |
| IDExpress | `ide` | ✅ | ❌ | |
| SAP Express | `sap` | ✅ | ✅ | |
| Lion Parcel | `lion` | ✅ | ✅ | |
| Wahana Express | `wahana` | ✅ | ✅ | |
| Sentral Cargo | `sentral` | ✅ | ❌ | |
| Royal Express | `rex` | ✅ | ❌ | |

### Catatan Penting untuk Kurir

- **JNE JTR** (Jalur Tol Reguler / Trucking): Harus difilter untuk e-commerce reguler karena harganya 3-10x lipat.
- **TIKI TRC** (Trucking): Harus difilter.
- **TIKI T60/T25/T15**: Servis motor courier, sangat mahal, harus difilter.
- **POS KARGO**: Servis cargo, harus difilter untuk paket reguler.

### Service yang Difilter

Kode berikut secara otomatis difilter karena tidak relevan untuk e-commerce reguler:

| Pattern | Contoh | Alasan |
|---------|--------|--------|
| `JTR*` | JTR, JTR<130, JTR>200 | Trucking — terlalu mahal |
| `TRC` | TRC | TIKI Trucking |
| `CARGO` | CARGO | Cargo service |
| `T\d+` | T60, T25, T15 | Motor courier |
| `SPAREPART` | SPAREPART | Sparepart |
| `FRAGILE` | FRAGILE | Fragile handling |
| `HAND CARRY` | HAND CARRY | Personal pickup |
| `ECONOMI` | EKONOMI | Kadang terlalu lambat |
| `PARCEL` | PARCEL | Parcel service |

---

## Rate Asli dari Komerce (Benchmark)

Dari test API Komerce, berikut rate benchmark (origin: Bandung, weight: 400g):

| Courier | Service | Rate (400g) | ETD |
|---------|---------|-------------|-----|
| JNE | REG | Rp 31.000 | 3 day |
| JNE | YES | Rp 51.000 | 1 day |
| J&T | EZ | Rp 32.000 | - |
| TIKI | REG | Rp 30.000 | 3 day |
| TIKI | ONS | Rp 46.000 | 1 day |
| TIKI | ECO | Rp 27.000 | 5 day |
| TIKI | DAT | Rp 30.000 | - |
| POS | Reguler | Rp 30.000 | 4 day |
| POS | Nextday | Rp 12.000 | 1 day |
| POS | Sameday | Rp 16.000 | 0 day |
| SiCepat | REG | Rp 9.000 | 3-5 day |
| SiCepat | YES | Rp 13.500 | 1-2 day |

> ⚠️ Rate di atas bisa berbeda tergantung destinasi. Selalu gunakan endpoint district untuk rate akurat.

---

## Konfigurasi

### Environment Variables (`.env`)

```env
RAJAONGKIR_API_KEY=W0BFtoiPYpofqqLakODpfHqKIMb6TwXo2cQ40F8K9NQ=
RAJAONGKIR_TYPE=starter
RAJAONGKIR_ORIGIN_CITY=23
```

### Site Identity (Database)

Origin ongkir ditentukan oleh `site_identities` table. Warehouse default:

| Field | Value | Notes |
|-------|-------|-------|
| name | Gudang Utama Bandung | |
| city_id | 23 | Kota Bandung (sesuaikan jika perlu) |
| city_name | Bandung | |
| province_name | Jawa Barat | |
| district_code | 320410 | Margaasih (Wajib! untuk district endpoint) |
| address | Nanjung Industrial Park, Jl. Terusan Nanjung Kav.9, Sukabirus, Kec. Margaasih, Kabupaten Bandung, Jawa Barat 40217 | |

### Mengubah District Code Origin

District code untuk origin harus disesuaikan dengan lokasi warehouse aktual. District code Margaasih adalah `320410` (format Komerce). Untuk cek district code yang benar:

```bash
# Cari district ID untuk lokasi warehouse
curl -X GET "https://rajaongkir.komerce.id/api/v1/destination/district/{city_id}" \
  -H "key: API_KEY"

# Atau gunakan keyword search
curl -X GET "https://rajaongkir.komerce.id/api/v1/destination/domestic-destination?search=Margaasih&limit=5" \
  -H "key: API_KEY"
```

---

## Alur User di Checkout

```
1. User pilih Province (dari local DB)
       ↓
2. Province change → GET /destination/city/{province_id}
   → Muncul dropdown "City" yang sebenarnya KECAMATAN
   → Data di-cache 24 jam
       ↓
3. User pilih "City" (Kecamatan)
       ↓
4. City change → GET /destination/district/{city_id}
   → Muncul dropdown "District" yang sebenarnya KELURAHAN
   → Data di-cache 24 jam
       ↓
5. User pilih "District" (Kelurahan) — ini subdistrict ID dari Komerce
       ↓
6. Courier dropdown enable
       ↓
7. User pilih Courier
       ↓
8. POST /calculate/district/domestic-cost
   - origin = district_code warehouse (320410)
   - destination = subdistrict_id dari Komerce
   - weight = total berat cart (gram)
   - courier = kode kurir
       ↓
9. Response: daftar service + harga + ETD
       ↓
10. User pilih salah satu → lanjut ke payment
```

---

## Struktur Response API

### Response Format (Normalized)

Semua response dari RajaOngkirService dinormalisasi ke format ini:

```json
[
  {
    "code": "jne",
    "name": "Jalur Nugraha Ekakurir (JNE)",
    "costs": [
      {
        "service": "REG",
        "description": "Layanan Reguler",
        "cost": [
          {
            "value": 31000,
            "etd": "3",
            "note": ""
          }
        ]
      },
      {
        "service": "YES",
        "description": "Yakin Esok Sampai",
        "cost": [
          {
            "value": 51000,
            "etd": "1",
            "note": ""
          }
        ]
      }
    ]
  }
]
```

---

## Error Handling

### Fallback System

Jika API Komerce gagal (timeout, 404, 429, atau semua service difilter), sistem menggunakan fallback rate:

| Courier | Fallback Base Rate | Per KG Tambahan | Notes |
|---------|------------------|----------------|-------|
| JNE | Rp 31.000 | Rp 20.000 | Rate REG aktual |
| J&T | Rp 32.000 | Rp 20.000 | Rate EZ aktual |
| TIKI | Rp 30.000 | Rp 18.000 | Rate REG aktual |
| POS | Rp 30.000 | Rp 18.000 | Rate Reguler aktual |
| SiCepat | Rp 9.000 | Rp 8.000 | Rate REG sangat kompetitif |
| Default | Rp 30.000 | Rp 18.000 | |

Perhitungan fallback: `baseRate + (ceil(weight/1000) - 1) * perKgRate`

Contoh (JNE, 400g): `31000 + (1-1) * 20000 = Rp 31.000`
Contoh (JNE, 2000g): `31000 + (2-1) * 20000 = Rp 51.000`

### Logging

Semua API response di-log ke `storage/logs/laravel.log`:

```
[INFO] Komerce district-cost raw response
  origin: 320410
  destination: 68513
  weight: 400
  courier: jne
  status: 200
  body: {...}
```

Log ini penting untuk debugging. Cek log ini untuk:
- Memastikan request yang dikirim benar
- Melihat response asli dari Komerce
- Mendeteksi error atau rate limit

---

## File yang Terlibat

### Backend
| File | Fungsi |
|------|--------|
| `app/Services/RajaOngkirService.php` | Service utama — semua logic API Komerce |
| `app/Http/Controllers/Shop/ShippingController.php` | Controller — endpoint untuk frontend |
| `app/Http/Controllers/Shop/CheckoutController.php` | Menyimpan shipping data ke session & order |

### Frontend
| File | Fungsi |
|------|--------|
| `resources/views/checkout/shipping.blade.php` | UI checkout — dropdown alamat & ongkir |
| `resources/views/layouts/profile.blade.php` | Layout profile |
| `resources/lang/id/messages.php` | Label dan text (i18n) |

### Database
| Table | Fungsi |
|-------|--------|
| `site_identities` | Konfigurasi warehouse (origin) |
| `shipping_methods` | Kurir yang ditampilkan di dropdown |
| `user_addresses` | Alamat tersimpan user |
| `orders` | Menyimpan `rajaongkir_destination_id` |

---

## Troubleshooting

### 1. Dropdown City/Kecamatan kosong setelah pilih Province

**Penyebab**: Province ID dari local DB tidak cocok dengan Komerce.

**Solusi**: Cek apakah Komerce menggunakan ID yang sama untuk province. Gunakan endpoint `/destination/province` untuk bandingkan:

```bash
curl -X GET "https://rajaongkir.komerce.id/api/v1/destination/province" -H "key: API_KEY"
```

Bandingkan hasilnya dengan `indonesia_provinces` table di database lokal.

### 2. Shipping rate Rp 9.000 flat untuk semua destinasi

**Penyebab**: Endpoint district tidak return data (404 atau empty).

**Solusi**:
1. Cek `storage/logs/laravel.log` untuk `Komerce district-cost raw response`
2. Jika `status: 404` atau `data: []` → endpoint gagal
3. Pastikan `origin` dan `destination` adalah district code string yang valid
4. Cek apakah sudah menggunakan Live Mode (bukan Sandbox)

### 3. Sandbox Mode aktif

**Penyebab**: Toggle Sandbox di dashboard Komerce aktif.

**Solusi**: Di https://collaborator.komerce.id → Profile → Mode → Switch OFF Sandbox.

### 4. Rate terlalu mahal (Rp 75.000+ untuk 400g)

**Penyebab**: Kemungkinan menggunakan Sandbox Mode atau origin/destination tidak tepat.

**Solusi**:
1. Pastikan Live Mode aktif
2. Pastikan origin district code benar (320410 untuk Margaasih)
3. Pastikan destination adalah subdistrict ID dari Komerce
4. Cek apakah trucking service masuk (seharusnya difilter)

### 5. Daily limit exceeded (429)

**Penyebab**: Paket Starter (free) hanya 100 request/hari.

**Solusi**:
1. Upgrade ke paket berbayar, atau
2. Tunggu hingga reset limit (biasanya 24 jam), atau
3. Increase cache TTL di RajaOngkirService untuk mengurangi API call

### 6. Servis trucking/motor muncul di checkout

**Penyebab**: Filter service belum lengkap.

**Solusi**: Sudah dihandle di `normalizeKomerceResponse()`. Pastikan semua pattern berikut ada di filter:
- JTR, JTR<130, JTR>200
- TRC
- CARGO
- T60, T25, T15
- SPAREPART
- FRAGILE
- HAND CARRY

---

## Upgrade Notes

### v2 (Commit eda9f71) — District Endpoint

**Breaking Change**: Destination ID yang disimpan di database/order sekarang adalah **Komerce subdistrict ID** (bukan local DB village ID).

Untuk deployment:
1. `git pull origin main`
2. `php artisan cache:clear` (hapus cache dropdown lama)
3. Test checkout dari awal
4. Cek `storage/logs/laravel.log` untuk memastikan API return data

### v1 — Legacy Endpoint

Menggunakan `POST /calculate/domestic-cost` dengan `destinationType=subdistrict`. Rate kurang akurat karena menggunakan local DB IDs yang tidak cocok dengan Komerce.

---

## Rate Limit

| Paket | Limit |
|-------|-------|
| Starter (Free) | 100 request/hari |
| Paket Berbayar | Lebih tinggi (sesuaikan dengan paket) |

**Tips untuk mengelola limit:**
- Province dan Cities di-cache 24 jam
- Districts dan Subdistricts di-cache 24 jam
- Cost calculation TIDAK di-cache (selalu real-time)
- Gunakan keyword search dengan bijak

---

## Referensi

- Dashboard: https://collaborator.komerce.id
- Dokumentasi API: https://collaborator.komerce.id/subscriptions
- Postman Collection: Tersedia di dashboard Komerce
