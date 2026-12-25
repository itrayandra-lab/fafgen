<?php

namespace Database\Seeders;

use App\Models\Fafra\Article;
use Illuminate\Database\Seeder;

/** Artikel awal. Baris yang diawali "## " tampil sebagai subjudul; baris "- " sebagai daftar. */
class FafraContentSeeder extends Seeder
{
    public function run(): void
    {
        foreach (array_merge($this->articles(), require database_path('data/artikel.php')) as $i => [$slug, $category, $title, $excerpt, $photo, $body]) {
            $article = Article::firstOrNew(['slug' => $slug]);

            // Tulisan yang sudah diperpanjang lewat admin tidak ditimpa.
            if ($article->exists && mb_strlen($article->body) > 600) {
                continue;
            }

            $article->fill(compact('category', 'title', 'excerpt', 'body') + ['image' => "img/fafra/{$photo}.webp"]);
            $article->published_at ??= now()->subDays($i);
            $article->save();
        }
    }

    private function articles(): array
    {
        return [
            ['urutan-perawatan-wajah', 'Perawatan Kulit', 'Urutan perawatan wajah pagi dan malam', 'Mulai dari pembersih, lalu toner, dan tutup dengan pelembap atau tabir surya.', 'cuci',
                "Perawatan yang konsisten lebih penting daripada jumlah produk. Kuncinya urutan: dari yang membersihkan, lalu yang menyeimbangkan, lalu yang melindungi.\n\n## Pagi hari\n\n- Cuci wajah dengan facial wash dan air suhu ruang\n- Tepuk-tepuk essence toner sampai meresap\n- Tutup dengan tabir surya, termasuk saat di dalam ruangan dekat jendela\n\n## Malam hari\n\n- Angkat sisa riasan dan debu dengan milk cleanser\n- Cuci lagi dengan facial wash\n- Pakai essence toner\n- Akhiri dengan night cream tipis merata\n\n## Hal yang sering terlewat\n\nGanti handuk wajah secara rutin, jangan menggosok kulit, dan beri jeda sebentar antar lapisan. Kalau mencoba produk baru, tambahkan satu per satu supaya kamu tahu mana yang cocok.\n\nBaca label kemasan. Hentikan pemakaian bila timbul iritasi, dan konsultasikan ke tenaga kesehatan bila berlanjut."],
            ['tabir-surya-setiap-hari', 'Perawatan Kulit', 'Tabir surya: langkah yang paling sering dilewati', 'Kapan dipakai, seberapa banyak, dan kapan perlu diulang.', 'sunscreen',
                "Banyak orang rajin membersihkan wajah tetapi lupa melindunginya. Sinar matahari tetap sampai ke kulit saat mendung dan lewat kaca.\n\n## Seberapa banyak\n\nUntuk wajah dan leher, kira-kira sepanjang dua ruas jari. Terlalu tipis membuat perlindungannya jauh berkurang.\n\n## Kapan diulang\n\n- Sekitar tiap dua sampai tiga jam bila beraktivitas di luar\n- Setelah berkeringat banyak atau mencuci muka\n\n## Tips pemakaian\n\nTunggu pelembap meresap sebelum memakai tabir surya. Jangan lupa telinga, garis rambut, dan leher. Topi dan payung membantu, bukan pengganti."],
            ['kenali-jenis-kulit', 'Perawatan Kulit', 'Kenali jenis kulitmu sebelum memilih produk', 'Cara sederhana membedakan kulit kering, berminyak, kombinasi, dan sensitif.', 'flatlay',
                "Produk yang cocok untuk temanmu belum tentu cocok untukmu. Mulai dari mengenali kebiasaan kulit sendiri.\n\n## Uji sederhana\n\nCuci wajah dengan pembersih ringan, keringkan, lalu diamkan satu jam tanpa produk apa pun. Perhatikan hasilnya.\n\n- Terasa tertarik dan bersisik: cenderung kering\n- Mengilap di seluruh wajah: cenderung berminyak\n- Mengilap di dahi dan hidung saja: kombinasi\n- Mudah merah atau perih: cenderung sensitif\n\n## Setelah tahu jenisnya\n\nPilih tekstur yang sesuai dan tambahkan produk bertahap. Uji sedikit di belakang telinga selama sehari sebelum dipakai di wajah. Jenis kulit bisa berubah karena cuaca, usia, dan kebiasaan, jadi evaluasi lagi sesekali."],
            ['double-cleansing', 'Perawatan Kulit', 'Membersihkan dua tahap, perlu atau tidak?', 'Kapan double cleansing berguna dan bagaimana melakukannya tanpa membuat kulit kering.', 'hero-2',
                "Membersihkan dua tahap berguna saat kamu memakai tabir surya atau riasan, karena keduanya tidak selalu terangkat oleh sekali cuci.\n\n## Caranya\n\n- Tahap pertama: milk cleanser, pijat lembut, lalu seka\n- Tahap kedua: facial wash, pijat sebentar, bilas bersih\n\n## Jangan berlebihan\n\nPagi hari biasanya cukup satu tahap. Kalau kulit terasa kaku atau perih setelah mencuci, kurangi durasi pijatan dan pastikan air tidak terlalu panas."],
            ['memulai-sebagai-mitra', 'Peluang Usaha', 'Tujuh hari pertama sebagai mitra', 'Langkah kecil yang membuat minggu pertama terarah.', 'mentor',
                "Minggu pertama menentukan kebiasaan. Tidak perlu langsung besar, yang penting jalan setiap hari.\n\n## Hari 1 dan 2: siapkan akun\n\nLengkapi profil, kirim verifikasi KTP dan rekening, lalu salin tautan belanja pribadimu.\n\n## Hari 3: kenali produk\n\nPakai sendiri supaya bisa bercerita dengan jujur. Catat apa yang kamu rasakan.\n\n## Hari 4 dan 5: susun daftar kontak\n\nTulis keluarga, tetangga, teman kerja, dan komunitas di menu Daftar Kontak. Sepuluh nama dulu sudah cukup.\n\n## Hari 6 dan 7: mulai menyapa\n\n- Hubungi lima orang per hari\n- Tanyakan kebutuhannya dulu, baru tawarkan\n- Catat hasilnya dan tanggal untuk menyapa lagi\n\nHasil setiap orang berbeda dan penghasilan tidak dijamin."],
            ['daftar-kontak-yang-rapi', 'Peluang Usaha', 'Daftar kontak yang rapi membuat jualan lebih tenang', 'Cara mencatat calon pelanggan dan menindaklanjuti tanpa terasa memaksa.', 'catat',
                "Kebanyakan penjualan tidak terjadi pada sapaan pertama. Karena itu catatan lebih berguna daripada ingatan.\n\n## Yang perlu dicatat\n\n- Nama dan cara menghubungi\n- Hubunganmu dengannya\n- Kebutuhan yang ia ceritakan\n- Tanggal untuk menyapa lagi\n\n## Menindaklanjuti dengan sopan\n\nSapa sesuai janji, bawa sesuatu yang berguna seperti cara pakai, dan terima jawaban tidak. Orang yang belum membeli hari ini bisa kembali karena merasa dihargai.\n\nJangan membagikan data kontakmu ke pihak lain tanpa izin pemiliknya."],
            ['cerita-produk-yang-jujur', 'Peluang Usaha', 'Bercerita tentang produk tanpa melebih-lebihkan', 'Apa yang boleh dikatakan, apa yang sebaiknya dihindari.', 'produk2',
                "Kepercayaan adalah modal utama. Sekali pelanggan merasa dibesar-besarkan, sulit mendapatkannya kembali.\n\n## Katakan\n\n- Pengalamanmu sendiri, sebagai pengalaman pribadi\n- Cara pakai sesuai label\n- Harga dan isi paket dengan jelas\n\n## Hindari\n\n- Janji hasil dalam hitungan hari\n- Klaim menyembuhkan penyakit\n- Foto sebelum dan sesudah milik orang lain\n- Menjanjikan penghasilan kepada calon mitra\n\nAturan lengkapnya ada di halaman Kode Etik."],
            ['kemas-pesanan-aman', 'Peluang Usaha', 'Mengemas dan mengirim pesanan dengan aman', 'Kebiasaan kecil yang mengurangi barang rusak dan salah kirim.', 'paket',
                "Kesan pertama pelanggan datang saat paket dibuka.\n\n## Sebelum mengemas\n\n- Cocokkan nama, jumlah, dan varian dengan pesanan\n- Periksa segel dan tanggal kedaluwarsa\n\n## Saat mengemas\n\nBungkus botol satu per satu, isi celah kardus, dan tutup rapat bagian pompa. Tulis alamat lengkap dengan nomor yang bisa dihubungi.\n\n## Setelah dikirim\n\nKirim nomor resi, lalu tanyakan kabar paketnya setelah sampai."],
            ['membina-tim-pertama', 'Kepemimpinan', 'Membina rekan pertama di timmu', 'Peran pembina: memberi contoh, bukan hanya mengajak.', 'hero-3',
                "Mengajak orang bergabung baru awal. Yang membuat tim bertahan adalah pendampingan.\n\n## Minggu pertama rekanmu\n\n- Bantu lengkapi verifikasi\n- Ajari menyusun daftar kontak\n- Sepakati waktu bertemu seminggu sekali\n\n## Saat bertemu\n\nTanyakan apa yang sudah dicoba dan apa yang sulit. Beri satu tugas kecil, bukan sepuluh.\n\nKomisi hanya berasal dari penjualan produk, jadi fokuskan rekanmu pada melayani pelanggan."],
            ['pertemuan-kecil-komunitas', 'Komunitas', 'Mengadakan pertemuan kecil yang hangat', 'Obrolan santai soal perawatan kulit, tanpa membuat tamu merasa ditawari terus.', 'komunitas',
                "Pertemuan kecil lima sampai delapan orang sering lebih berkesan daripada acara besar.\n\n## Persiapan\n\n- Pilih satu tema, misalnya perawatan malam\n- Siapkan tester dan handuk bersih\n- Batasi satu jam\n\n## Jalannya acara\n\nMulai dari cerita tamu, lanjutkan dengan contoh pemakaian, lalu buka tanya jawab. Sediakan daftar harga bagi yang ingin, dan jangan memaksa.\n\n## Sesudahnya\n\nCatat siapa yang tertarik pada apa, lalu sapa lagi beberapa hari kemudian."],
            ['memahami-jenjang-peringkat', 'Kepemimpinan', 'Memahami jenjang peringkat mitra', 'Bagaimana persen komisi naik dan dari mana angkanya dihitung.', 'tangga',
                "Semua mitra mulai dari peringkat dasar. Persen komisi naik seiring penjualan pribadi dan tim.\n\n## Yang dihitung\n\n- Penjualan lewat tautanmu\n- Perkembangan kaki atau jalur di timmu sesuai syarat tiap peringkat\n\n## Kapan dihitung\n\nPer periode tanggal 26 sampai 25. Setelah itu admin memeriksa dan komisi ditransfer ke rekening terverifikasi.\n\nSyarat lengkap dan angka terbaru ada di halaman Peluang."],
            ['atur-waktu-jualan', 'Komunitas', 'Membagi waktu antara rumah dan usaha', 'Jadwal pendek yang realistis untuk yang sibuk.', 'mitra',
                "Usaha dari rumah mudah tercampur dengan urusan rumah. Jadwal pendek membantu.\n\n## Contoh 60 menit sehari\n\n- 15 menit membalas pesan\n- 20 menit menyapa kontak\n- 15 menit mencatat dan mengemas\n- 10 menit belajar produk\n\n## Jaga diri\n\nTentukan jam berhenti membalas pesan. Konsisten sedikit setiap hari lebih awet daripada memaksakan diri di akhir pekan."],
        ];
    }
}
