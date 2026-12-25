<?php

/*
| Panduan singkat yang muncul di atas setiap halaman admin (kotak "Cara pakai halaman ini").
| Kunci = nama route. 'apa' = satu kalimat fungsi halaman, 'langkah' = hal yang biasa dilakukan di sana.
| Halaman yang tidak ada di sini tidak menampilkan kotak panduan.
*/

return [
    'admin.dashboard' => [
        'apa' => 'Ringkasan semua yang perlu diurus hari ini.',
        'langkah' => [
            'Lihat "Papan tugas": angka merah berarti ada yang menunggu kamu.',
            'Klik barisnya untuk langsung membuka halaman yang perlu diurus.',
            'Tulisan "beres" berarti bagian itu sudah tidak ada tugas.',
        ],
    ],
    'admin.notifications.index' => [
        'apa' => 'Kabar terbaru dari karyawan dan mitra, misalnya konten baru atau pengajuan sampel.',
        'langkah' => [
            'Baca kabarnya, lalu klik untuk membuka halaman terkait bila perlu ditindaklanjuti.',
            'Tekan "Tandai semua sudah dibaca" setelah selesai.',
        ],
    ],

    // ── Pesanan ──
    'admin.orders.index' => [
        'apa' => 'Semua pesanan dari pembeli di toko.',
        'langkah' => [
            'Pakai tab di atas untuk menyaring: Belum Bayar, Sedang diproses, Dikirim, dan seterusnya.',
            'Pesanan "Sedang diproses" sudah dibayar: buka pesanannya, lalu isi nomor resi bila dikirim lewat kurir, atau tandai siap diambil.',
            'Pesanan yang tidak dibayar sampai batas waktu dibatalkan otomatis. Kamu tidak perlu membatalkannya sendiri.',
        ],
    ],
    'admin.orders.show' => [
        'apa' => 'Detail satu pesanan: isi barang, alamat, pembayaran, dan pengiriman.',
        'langkah' => [
            'Cek status pembayaran dulu. Kirim barang hanya bila sudah lunas.',
            'Isi kurir dan nomor resi setelah paket diserahkan ke ekspedisi.',
        ],
    ],

    // ── Produk ──
    'admin.products.index' => [
        'apa' => 'Daftar semua produk yang dijual di toko.',
        'langkah' => [
            'Klik "Tambah Produk" untuk menambah produk baru.',
            'Produk berstatus "Draf" atau "Nonaktif" tidak terlihat pembeli. Ubah ke "Aktif" agar muncul di toko.',
            'Angka stok merah berarti stok hampir habis.',
        ],
    ],
    'admin.products.create' => [
        'apa' => 'Formulir untuk menambah produk baru.',
        'langkah' => [
            'Isi nama, harga, stok, berat (gram), dan foto produk.',
            'Pilih status "Draf" bila belum siap dijual, atau "Aktif" agar langsung muncul di toko.',
            'Centang "Tampilkan di Beranda" bila produk ini mau dipajang di halaman depan.',
        ],
    ],
    'admin.products.edit' => [
        'apa' => 'Mengubah data produk yang sudah ada.',
        'langkah' => [
            'Ubah bagian yang perlu, lalu tekan Simpan di bawah.',
            'Perubahan harga dan stok langsung berlaku di toko.',
        ],
    ],
    'admin.products.weights' => [
        'apa' => 'Mengisi berat setiap produk supaya ongkir di checkout sesuai tagihan ekspedisi.',
        'langkah' => [
            'Isi berat per kemasan dalam gram, termasuk dus dan bubble wrap.',
            'Produk bertanda 200 g masih memakai angka bawaan, jadi periksa dulu.',
        ],
    ],
    'admin.categories.index' => [
        'apa' => 'Kelompok produk yang dipakai pembeli untuk menyaring, misalnya Serum atau Sabun.',
        'langkah' => ['Tambah kategori di formulir, lalu pilih kategori itu saat mengisi produk.'],
    ],
    'admin.brands.index' => [
        'apa' => 'Daftar merek produk beserta logonya.',
        'langkah' => ['Tambah merek dan unggah logonya, lalu pilih merek itu saat mengisi produk.'],
    ],
    'admin.needs.index' => [
        'apa' => 'Filter "untuk siapa" di toko, misalnya Wanita, Bayi, atau Ibu Hamil.',
        'langkah' => [
            'Beri nama kebutuhan, lalu pilih merek atau kategori mana yang masuk ke dalamnya.',
            'Pembeli bisa menyaring produk berdasarkan kebutuhan ini.',
        ],
    ],
    'admin.promo.index' => [
        'apa' => 'Memasang harga coret (diskon) pada produk.',
        'langkah' => [
            'Pilih produk, isi harga promo, lalu simpan. Harga coret langsung tampil di toko.',
            'Pakai "Promo banyak produk sekaligus" bila ingin memberi diskon ke banyak produk dalam satu langkah.',
        ],
    ],
    'admin.vouchers.index' => [
        'apa' => 'Kode voucher yang bisa dimasukkan pembeli saat checkout.',
        'langkah' => [
            'Buat voucher: isi kode, potongan (persen atau rupiah), dan masa berlakunya.',
            'Bagikan kodenya ke pembeli. Voucher yang lewat masa berlaku otomatis tidak bisa dipakai.',
        ],
    ],

    // ── Mitra ──
    'admin.distributors.index' => [
        'apa' => 'Daftar distributor, yaitu mitra tingkat tertinggi yang membawahi affiliate.',
        'langkah' => [
            'Klik nama distributor untuk melihat penjualan dan affiliate di bawahnya.',
            'Gunakan "Tambah Distributor" untuk mendaftarkan distributor baru.',
        ],
    ],
    'admin.distributors.create' => [
        'apa' => 'Mendaftarkan distributor baru.',
        'langkah' => ['Isi data akun dan rekening bank. Rekening dipakai untuk mentransfer komisinya.'],
    ],
    'admin.affiliates.index' => [
        'apa' => 'Daftar affiliate, yaitu orang yang membagikan link toko dan mendapat komisi dari penjualan.',
        'langkah' => [
            'Saring berdasarkan level di menu samping.',
            'Klik nama affiliate untuk melihat penjualan, komisi, dan datanya.',
        ],
    ],
    'admin.affiliates.create' => [
        'apa' => 'Mendaftarkan affiliate baru secara manual.',
        'langkah' => ['Isi data akun, pilih level, dan bila perlu pilih distributor yang membawahinya.'],
    ],
    'admin.verification.index' => [
        'apa' => 'Affiliate yang mengirim data diri (KTP dan rekening) untuk diperiksa.',
        'langkah' => [
            'Buka yang berstatus "Menunggu Review".',
            'Cocokkan foto KTP dengan nama rekening, lalu Setujui atau Tolak dengan alasan.',
            'Affiliate yang belum terverifikasi tidak bisa mencairkan komisi.',
        ],
    ],
    'admin.sample-requests.index' => [
        'apa' => 'Permintaan sampel produk dari affiliate.',
        'langkah' => [
            'Periksa alasan dan alamat kirimnya.',
            'Setujui agar stok disiapkan, atau Tolak bila tidak memenuhi syarat.',
        ],
    ],

    // ── Karyawan ──
    'admin.employees.index' => [
        'apa' => 'Karyawan yang berhak belanja dengan harga karyawan. Datanya diambil dari ERP.',
        'langkah' => [
            'Tekan "Ambil data dari ERP" bila ada karyawan baru yang belum muncul.',
            'Atur berapa kali per bulan karyawan boleh belanja dengan diskon.',
            '"Reset password" mengembalikan password karyawan ke NIK-nya.',
        ],
    ],
    'admin.content-creators.index' => [
        'apa' => 'Karyawan yang ikut program Content Creator beserta link konten mereka.',
        'langkah' => [
            'Klik nama untuk melihat semua konten yang dikirim.',
            'Matikan sakelar untuk menonaktifkan creator yang melanggar aturan.',
        ],
    ],
    'admin.content-creators.sample-requests.index' => [
        'apa' => 'Permintaan sampel produk dari karyawan content creator (1 sampel per produk).',
        'langkah' => ['Tekan Proses agar stok disiapkan, atau Tolak bila tidak memenuhi syarat. Setelah sampel diambil, tekan "Tandai Diambil".'],
    ],
    'admin.content-creators.prizes.index' => [
        'apa' => 'Mengumumkan pemenang hadiah bulanan atau tahunan content creator.',
        'langkah' => [
            'Nilai dulu performa konten mereka di TikTok atau Instagram.',
            'Pilih creator, isi periode dan hadiahnya, lalu umumkan. Pemenang mendapat pemberitahuan.',
        ],
    ],

    // ── Keuangan ──
    'admin.payout.index' => [
        'apa' => 'Daftar komisi affiliate dan distributor yang harus dibayarkan.',
        'langkah' => [
            'Di akhir bulan, tekan "Tutup Buku" agar komisi bulan itu dihitung.',
            'Komisi "Menunggu" perlu disetujui dulu. Pakai "Setujui semua yang menunggu" untuk menyetujui sekaligus.',
            'Buka "Rekap transfer per orang" untuk melihat total yang harus ditransfer ke setiap orang.',
            'Unduh CSV atau PDF bila perlu laporan.',
        ],
    ],
    'admin.payout.transfers' => [
        'apa' => 'Total komisi yang harus ditransfer ke setiap orang dalam satu periode.',
        'langkah' => [
            'Setujui, lalu transfer lewat bank ke rekening yang tertera.',
            'Setelah uang terkirim, tekan "Tandai sudah ditransfer".',
        ],
    ],
    'admin.rewards.index' => [
        'apa' => 'Bonus untuk affiliate dengan penjualan terbaik.',
        'langkah' => ['Lihat daftar affiliate teratas periode ini, lalu tekan "Hitung Bonus".'],
    ],
    'admin.tiering-settings.index' => [
        'apa' => 'Aturan level affiliate: target penjualan dan persen komisi setiap level.',
        'langkah' => [
            'Ubah angka target atau persen komisi, lalu simpan.',
            'Perubahan berlaku untuk perhitungan komisi berikutnya, bukan yang sudah tercatat.',
        ],
    ],
    'admin.commission-settings' => [
        'apa' => 'Aturan level affiliate: target penjualan dan persen komisi setiap level.',
        'langkah' => ['Ubah angka target atau persen komisi, lalu simpan.'],
    ],

    // ── Toko ──
    'admin.settings.index' => [
        'apa' => 'Pengaturan tampilan dan info toko: logo, kontak, dan menu di bagian atas toko.',
        'langkah' => [
            'Ubah bagian yang perlu, lalu tekan Simpan.',
            'Buka "Lihat Toko" di menu samping untuk mengecek hasilnya.',
        ],
    ],
    'admin.sliders.index' => [
        'apa' => 'Gambar besar yang bergantian di halaman depan toko.',
        'langkah' => [
            'Tambah banner, unggah gambar, dan isi link tujuan bila banner diklik.',
            'Atur urutan dengan angka posisi. Angka kecil tampil lebih dulu.',
        ],
    ],
    'admin.shipping-methods.index' => [
        'apa' => 'Pilihan kurir yang muncul saat pembeli checkout.',
        'langkah' => ['Nyalakan atau matikan kurir sesuai yang kamu layani.'],
    ],
    'admin.site-identities.index' => [
        'apa' => 'Alamat gudang tempat paket dikirim. Dipakai untuk menghitung ongkir.',
        'langkah' => ['Pastikan ada satu lokasi aktif dengan kota yang benar, karena ongkir dihitung dari sini.'],
    ],
    'admin.site-identities.create' => [
        'apa' => 'Menambah alamat gudang pengiriman.',
        'langkah' => ['Isi nama lokasi, alamat, dan kotanya, lalu simpan.'],
    ],
    'admin.raybot-knowledge.index' => [
        'apa' => 'Bahan jawaban Fara, asisten chat di toko.',
        'langkah' => [
            'Tulis informasi yang boleh dijawab Fara ke pengunjung.',
            'Jangan tulis data pribadi atau password. Perubahan langsung berlaku.',
        ],
    ],

    // ── Pengguna ──
    'admin.users.index' => [
        'apa' => 'Semua akun yang terdaftar: pembeli, affiliate, karyawan, dan admin.',
        'langkah' => [
            'Cari dengan nama atau email.',
            'Klik akun untuk melihat detail dan riwayat belanjanya.',
        ],
    ],
    'admin.contacts.index' => [
        'apa' => 'Pesan dari pengunjung lewat halaman Kontak di toko.',
        'langkah' => ['Buka pesan yang belum dibaca, lalu balas lewat email atau WhatsApp pengirimnya.'],
    ],

    // ── Dropshipper ──
    'admin.dropshippers.index' => [
        'apa' => 'Pendaftar dropshipper, yaitu orang yang menjual ulang produk dengan harga khusus.',
        'langkah' => ['Buka pendaftar "Menunggu persetujuan", periksa tokonya, lalu Setujui atau Bekukan.'],
    ],
    'admin.dropship.orders.index' => [
        'apa' => 'Pesanan dari dropshipper.',
        'langkah' => [
            'Kirim hanya pesanan yang sudah dibayar.',
            'Unduh resi dari dropshipper, kirim paketnya, lalu isi kurir dan nomor resi.',
        ],
    ],
];
