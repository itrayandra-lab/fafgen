<?php

namespace App\Services\Fafra;

/**
 * Jawaban siap pakai untuk asisten FAFGEN saat penyedia AI belum diisi atau sedang gagal.
 * Harga dan promo selalu diambil dari daftar produk yang dikirim pemanggil.
 */
class FaqBot
{
    /**
     * @param  array<int, array{slug: string, name: string, price: int, original_price?: int, has_discount?: bool}>  $products
     * @return array{answer: string, intent: string, products: array, links: array, choices: null, has_custom_input: bool}
     */
    public function reply(string $message, array $products): array
    {
        $text = mb_strtolower($message);
        $has = fn (string $pattern): bool => (bool) preg_match('~'.$pattern.'~u', $text);

        if ($has('jerawat|acne|beruntus|bruntus|berminyak')) {
            return $this->answer("Untuk kulit berminyak dan mudah berjerawat ada rangkaian Mirani Acne Care: bersihkan, cuci, toner, tabir surya pada pagi hari, lalu krim pada malam hari.\n\nKalau baru mulai, paket tiga langkah pembersihan sudah cukup. Jerawat yang meradang atau tidak membaik sebaiknya diperiksakan ke dokter kulit.",
                $this->pick($products, ['acne-care-series', 'triple-cleansing-acne', 'acne-care-uv-sunscreen', 'acne-care-mild']), ['katalog']);
        }
        if ($has('kering|kusam|cerah|glow|luminous')) {
            return $this->answer("Untuk kulit yang terasa kering atau tampak kusam, lihat rangkaian Luminous: milk cleanser, facial wash, essence toner, tabir surya, dan night cream.\n\nPakai tabir surya tiap pagi supaya hasil perawatanmu terjaga. Hasil tiap orang bisa berbeda.",
                $this->pick($products, ['luminous-series-isi-4', 'skin-balancing', 'hydrating-milk', 'hydra-luminous']), ['katalog']);
        }
        if ($has('sunscreen|tabir|spf|matahari')) {
            return $this->answer('Ada dua tabir surya Mirani. Acne Care untuk kulit mudah berjerawat, Multi Defense Hybrid untuk pemakaian harian semua jenis kulit.', $this->pick($products, ['sunscreen-15']), ['katalog']);
        }
        if ($has('urutan|rutinitas|cara pakai|pemakaian')) {
            return $this->answer("Urutan pagi:\n- Milk cleanser atau mild cleanser\n- Facial wash\n- Toner\n- Tabir surya\n\nMalam hari sama, lalu tabir surya diganti night cream. Cara pakai lengkap ada di halaman tiap produk.", [], ['katalog']);
        }
        if ($has('promo|diskon|potongan harga|murah')) {
            $sales = array_values(array_filter($products, fn ($p) => ! empty($p['has_discount'])));
            if ($sales === []) {
                return $this->answer('Saat ini belum ada promo yang berjalan.', [], ['katalog']);
            }

            return $this->answer('Ini yang sedang promo. Harganya sudah harga setelah potongan.', array_slice($sales, 0, 4), ['katalog']);
        }
        if ($has('bpom|aman|asli|hamil|menyusui')) {
            return $this->answer("Nomor notifikasi BPOM tertera di halaman produk dan di kemasan, bisa dicek di cekbpom.pom.go.id.\n\nUntuk ibu hamil, menyusui, atau yang punya riwayat alergi, konsultasikan dulu dengan dokter.", [], ['katalog', 'kontak']);
        }
        if ($has('komisi|peringkat|level|penghasilan|bonus')) {
            return $this->answer("Mitra Baru mulai di 10%, naik ke 14% dan 17% menurut TP. Setelah itu Manager 20% sampai Executive Director 35%.\n\nKomisi dihitung dari produk yang benar-benar terjual, periode tanggal 26 sampai 25. Merekrut saja tidak menghasilkan komisi.", [], ['affiliate', 'panduan']);
        }
        if ($has('mitra|gabung|daftar|affiliate|reseller|dropship|usaha|jualan')) {
            return $this->answer("Daftar mitra gratis, tanpa wajib beli.\n- Isi formulir Gabung Mitra\n- Verifikasi KTP dan rekening di dasbor\n- Bagikan tautan pribadimu\n\nHarga belanjamu otomatis dipotong sesuai peringkat.", [], ['affiliate', 'panduan']);
        }
        if ($has('ongkir|kirim|resi|sampai kapan|lacak|pesanan|order')) {
            return $this->answer('Ongkos kirim dihitung saat checkout sesuai alamat dan kurir yang dipilih. Status dan nomor resi bisa dilihat di Pesanan Saya.', [], ['pesanan', 'keranjang']);
        }
        if ($has('bayar|transfer|qris|gopay|ovo|dana|payment')) {
            return $this->answer('Pembayaran diproses lewat Midtrans. Selesaikan dalam 24 jam setelah pesanan dibuat, lewat dari itu pesanan batal otomatis.', [], ['pesanan', 'kontak']);
        }
        if ($has('masuk|login|password|sandi|akun|karyawan|nik')) {
            return $this->answer("Semua peran masuk di halaman yang sama, lalu diarahkan sesuai akunnya. Karyawan memakai NIK dan kata sandi awal dari perusahaan.\n\nLupa kata sandi bisa diatur ulang lewat tautan di halaman Masuk.", [], ['login', 'daftar']);
        }
        if ($has('terdekat|kota|daerah|konsultasi|admin|orang|hubungi|kontak|whatsapp')) {
            return $this->answer('Kamu bisa mencari mitra di kotamu lewat menu Cari Mitra, atau menghubungi tim kami lewat halaman Kontak.', [], ['kontak']);
        }
        if ($has('harga|berapa|produk|katalog|paket')) {
            return $this->answer('Ini beberapa pilihan yang sering dilihat. Semua harga ada di halaman Koleksi.', array_slice($products, 0, 4), ['katalog']);
        }
        if ($has('terima ?kasih|makasih|thanks')) {
            return $this->answer('Sama-sama. Kalau masih ada yang ingin ditanyakan, tulis saja di sini.', [], []);
        }
        if ($has('^(halo|hai|hi|hello|pagi|siang|sore|malam|assalam)')) {
            return $this->answer('Halo, aku Fara. Ceritakan jenis kulit atau kebutuhanmu, nanti aku bantu carikan titik mulainya.', [], []);
        }

        return $this->answer('Aku belum punya jawaban pasti untuk itu. Coba tanyakan soal produk, promo, pemesanan, atau jadi mitra, atau hubungi tim kami.', [], ['kontak', 'panduan']);
    }

    /** Produk yang slug-nya memuat potongan kata, mengikuti urutan permintaan. */
    private function pick(array $products, array $needles): array
    {
        $found = [];
        foreach ($needles as $needle) {
            foreach ($products as $product) {
                if (str_contains($product['slug'], $needle) && ! isset($found[$product['slug']])) {
                    $found[$product['slug']] = $product;
                }
            }
        }

        return array_slice(array_values($found), 0, 4);
    }

    private function answer(string $answer, array $products, array $pages): array
    {
        $routes = [
            'kontak' => ['Hubungi Kami', 'contact.index'], 'panduan' => ['Panduan', 'guide.index'], 'login' => ['Masuk', 'login'],
            'daftar' => ['Daftar Akun', 'register'], 'pesanan' => ['Pesanan Saya', 'orders.index'], 'katalog' => ['Lihat Koleksi', 'shop.catalog'],
            'keranjang' => ['Keranjang', 'cart.index'], 'affiliate' => ['Gabung Mitra', 'partner.affiliate.register'],
        ];

        return [
            'answer' => $answer,
            'intent' => 'other',
            'products' => array_map(fn ($p) => ['slug' => $p['slug']], $products),
            'links' => array_map(fn ($key) => ['label' => $routes[$key][0], 'url' => route($routes[$key][1])], $pages),
            'choices' => null,
            'has_custom_input' => false,
        ];
    }
}
