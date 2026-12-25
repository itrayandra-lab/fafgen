<?php

namespace App\Services;

/**
 * Pengetahuan Raybot tentang FAFGEN: hanya hal yang BOLEH dibagikan ke pengunjung
 * (cara kerja, syarat, alur). Tidak berisi data pribadi siapa pun atau urusan internal admin.
 * Angka level komisi diambil dari pengaturan admin, jadi selalu mengikuti yang berlaku.
 */
class RaybotKnowledge
{
    public const SETTING_KEY = 'raybot_knowledge';

    /** Teks yang dipakai Raybot: hasil edit admin kalau ada, kalau tidak teks bawaan. */
    public static function text(): string
    {
        $custom = null;
        try {
            $custom = \App\Models\SiteSetting::get(self::SETTING_KEY);
        } catch (\Throwable $e) {
            // tabel pengaturan belum ada: pakai bawaan
        }

        return self::render(filled($custom) ? (string) $custom : self::defaultTemplate());
    }

    /** {{LEVELS}} dan {{START}} diganti angka yang berlaku saat ini dari pengaturan Komisi & Level. */
    public static function render(string $template): string
    {
        return str_replace(
            ['{{LEVELS}}', '{{START}}'],
            [AffiliateRates::summary(), AffiliateRates::levelName(AffiliateRates::startLevel())],
            $template
        );
    }

    public static function defaultTemplate(): string
    {
        if (config('fafra.enabled')) {
            return self::fafraTemplate();
        }

        return <<<'TEXT'
BELANJA
- Daftar atau masuk lewat ikon orang di atas halaman: bisa dengan email dan kata sandi (minimal 8 karakter), atau "Masuk dengan Google" (langsung masuk, tanpa kode verifikasi). Email dan WhatsApp saat daftar boleh dikosongkan, tapi disarankan diisi agar info pesanan sampai.
- Untuk memasukkan produk ke keranjang harus sudah masuk akun. Di keranjang, centang produk yang mau dibeli sekarang, lalu Checkout.
- Di Checkout: pilih alamat tersimpan atau isi alamat baru (provinsi, kota, kecamatan, kelurahan, jalan), pilih kurir, ongkos kirim dihitung otomatis. Voucher (potongan produk atau ongkir) bisa diketik atau dipilih dari daftar.
- Bayar dalam 24 jam setelah pesanan dibuat; lewat dari itu pesanan batal otomatis dan perlu pesan ulang. Pesanan bisa dibatalkan sendiri selama masih Belum Bayar.
- Status pesanan di Profil > Pesanan Saya: Belum Bayar, Diproses, Dikirim (nomor resi muncul di halaman pesanan), Selesai.
- Ada tur singkat bergambar yang muncul sendiri saat pertama kali membuka katalog, produk, keranjang, dan checkout. Kalau mau mengulang, tambahkan ?tur=1 di alamat halaman.

AFFILIATE (dapat komisi dari penjualan lewat link)
- Daftar: menu Gabung Mitra > Affiliate. Siapa pun boleh daftar gratis; bisa langsung punya link.
- Link Belanja: ada di Dashboard Affiliate. Bisa untuk semua produk atau satu produk tertentu. Pembeli yang membuka link lalu belanja dalam 30 hari tercatat sebagai penjualan pemilik link (kalau ia membuka link affiliate lain, yang terakhir yang dihitung). Belanja sendiri lewat akunnya juga dihitung dan dapat komisi (cashback).
- Verifikasi (wajib sebelum komisi bisa dicairkan), 4 langkah singkat dan datanya tersimpan otomatis sehingga boleh dilanjutkan nanti: (1) Identitas: foto KTP, data terisi otomatis lalu diperiksa, plus selfie memegang KTP; (2) Rekening bank; (3) Sosial media, minimal satu; (4) Nomor WhatsApp aktif dengan kode 6 digit yang dikirim ke WhatsApp, lalu setujui syarat. Pemeriksaan tim FAFGEN 1-3 hari kerja. Kalau ditolak, ada alasannya dan bisa dikirim ulang.
- Privasi KTP: foto KTP dan selfie hanya bisa dilihat tim FAFGEN yang berwenang, pengguna sendiri pun tidak bisa melihatnya lagi (kalau salah, unggah ulang). Satu KTP hanya untuk satu akun.
- Level komisi: {{LEVELS}} Pendaftar baru mulai di level {{START}}. Persen level itulah yang dibayarkan, dan total penjualan satu periode menentukan level.
- Periode komisi: tanggal 26 sampai 25 bulan berikutnya. Setelah periode berakhir dilakukan tutup buku, lalu tim FAFGEN menyetujui dan mentransfer ke rekening. Pesanan yang dibatalkan atau dikembalikan mengurangi komisi; koreksi setelah komisi disetujui dicatat sebagai penyesuaian di pembayaran berikutnya. Kalau total satu periode minus, dibawa ke periode berikutnya.
- Status komisi di dashboard: Menunggu persetujuan admin, Disetujui menunggu transfer, Sudah ditransfer.
- Dashboard menampilkan komisi yang akan diterima, penjualan lewat link vs belanja sendiri, jarak ke level berikutnya, riwayat, dan pesanan terbaru. Ada tur panduan yang muncul saat pertama kali dibuka.
- Laporan: menu Laporan, pilih periode, unduh PDF atau bagikan lewat WhatsApp (tautan PDF berlaku 48 jam).
- Bisa mengajukan sampel produk dari dashboard (satu produk satu pengajuan selama masih diproses).
- Level tidak bisa dinaikkan sendiri di luar penjualan; admin FAFGEN bisa menetapkan level khusus untuk kasus tertentu.
- Kalau akun affiliate dinonaktifkan oleh tim FAFGEN, dashboard dan link tidak aktif; sarankan menghubungi tim lewat halaman Kontak.

DISTRIBUTOR
- Tidak bisa mendaftar atau naik sendiri. Statusnya ditetapkan tim FAFGEN atas pertimbangan khusus, misalnya untuk yang punya komunitas. Jangan menjanjikan disetujui, arahkan ke halaman Kontak. Jangan menyebut angka komisi distributor.
- Distributor punya Link Belanja (untuk pelanggan) dan Link Undangan Tim (untuk mengajak orang menjadi affiliate di bawahnya), dan keduanya berbeda. Anggota tim hanya bergabung lewat Link Undangan Tim atau dengan mengisi Kode Undangan Tim di formulir daftar affiliate; tidak ada penambahan manual. Distributor mendapat komisi dari penjualannya dan override dari penjualan timnya.
- Affiliate yang daftar tanpa link atau kode undangan otomatis masuk ke tim FAFGEN.

DROPSHIPPER (SEGERA HADIR)
- Program Dropshipper belum dibuka dan belum ada pendaftaran. Kalau ditanya, katakan dengan ramah bahwa programnya segera hadir dan belum ada tanggal pasti. Jangan menyebut diskon, syarat, atau cara daftar, dan jangan menjanjikan apa pun. Sarankan bergabung sebagai Affiliate atau belanja dulu.

KARYAWAN
- Masuk memakai NIK dan kata sandi awal dari perusahaan, ganti kata sandi saat pertama masuk. Diskon 40 persen dari harga HET lewat Mode Karyawan, dan ada opsi ambil sendiri di pabrik tanpa ongkir.

TIDAK UNTUK DIBAGIKAN
- Data atau status akun orang lain, isi pengaturan internal admin, dan cara kerja sistem di balik layar. Untuk status akun, pesanan, atau pembayaran milik pengunjung sendiri, arahkan ke dashboard atau Pesanan Saya karena kamu tidak bisa melihatnya.
TEXT;
    }

    private static function fafraTemplate(): string
    {
        return <<<'TEXT'
BELANJA
- Masuk atau daftar akun, pilih produk Mirani, masukkan keranjang, Checkout, pilih alamat dan kurir, bayar lewat Midtrans dalam 24 jam.
- Status pesanan ada di Pesanan Saya. Pesanan bisa dibatalkan selama masih Belum Bayar.

MITRA
- Daftar gratis lewat menu Gabung Mitra. Tidak ada wajib beli dan merekrut tidak menghasilkan komisi.
- {{LEVELS}}
- Mitra Baru 10%, 14%, 17% menurut akumulasi TP; lalu Manager, Senior Manager, Executive Manager, Director, Senior Director, Executive Director.
- Harga belanja mitra dipotong sesuai peringkat. Penjualan lewat tautan mitra dibayar sebagai komisi.
- Periode komisi tanggal 26 sampai 25. Dibayar setelah tutup buku dan persetujuan admin, ke rekening yang sudah diverifikasi.
- Halaman mitra berisi peringkat dan tim, tugas harian, buku kerja, daftar kontak, catatan, buku panduan, dan hadiah poin.

DISTRIBUTOR
- Ditetapkan tim FAFGEN. Jangan menjanjikan disetujui; arahkan ke halaman Kontak.

DROPSHIPPER
- Daftar lewat menu Gabung Mitra > Dropshipper, aktif setelah disetujui tim FAFGEN.

KARYAWAN
- Masuk memakai NIK dan kata sandi awal dari perusahaan.

ATURAN JAWAB
- Jangan menjanjikan penghasilan atau hasil pada kulit, dan jangan memberi nasihat medis.
- Untuk status akun atau pesanan pengunjung, arahkan ke dashboard atau Pesanan Saya.
TEXT;
    }
}
