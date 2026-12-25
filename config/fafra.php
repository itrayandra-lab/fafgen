<?php

/*
 * Rencana pemasaran FAFGEN (nilai bawaan).
 * Tingkat (tier) disalin ke tabel `tiers` saat seeding dan setelah itu dikelola dari panel admin.
 * Uang selalu dalam rupiah bulat.
 */
return [
    // false = perilaku RayStore asli (dipakai uji bawaan RayStore).
    'enabled' => (bool) env('FAFRA_ENABLED', true),

    'leader_level' => 4, // level >= ini = sudah berperingkat (Manager ke atas)

    /*
     * Skema bonus sesuai rapat FAFGEN. Semua angka bisa diubah di Admin > Bonus & Reward.
     * mode 'margin' : bonus = % dari margin perusahaan (yang dibayar member - harga pabrik).
     * mode 'tiered' : komisi grup berjenjang + bonus generasi (tabel tiers).
     */
    'contact_email' => env('FAFRA_CONTACT_EMAIL', 'halo@fafra.test'),

    'contact_whatsapp' => env('FAFRA_CONTACT_WHATSAPP'),   // format 62812...; kosong = disembunyikan
    'contact_address' => env('FAFRA_CONTACT_ADDRESS'),     // kosong = peta dan alamat disembunyikan

    'plan' => [
        'mode' => 'margin',
        'bonus_personal_rate' => 2,       // % margin, dari rapat
        'bonus_personal_target' => 1000,  // pcs akumulasi, contoh dari rapat
        'bonus_group_rate' => 0,          // 0 = mati; "buat satu dulu sampai benar"
        'bonus_group_target' => 1000,
        'distributor_rate' => 0,           // % penjualan rekrut langsung untuk akun distributor (0 = mati)
        'points_per_unit' => 1,            // poin hadiah per pcs terjual
        'tp_value' => 1000,               // Rp penjualan (harga konsumen) untuk 1 TP peringkat
        'daily_prospect_target' => 10,
    ],

    /*
     * Peringkat mitra (sesuai tabel peringkat FAFGEN): Mitra Baru (3 langkah menurut akumulasi TP),
     * lalu 6 peringkat: M, SM, EM, D, SD, ED. TP = akumulasi penjualan pribadi + grup, tanpa batas waktu.
     * "kaki" = satu jalur downline langsung yang di dalamnya ada mitra berperingkat tersebut.
     */
    'tiers' => [
        ['level' => 1, 'code' => 'MB', 'name' => 'Mitra Baru 10%', 'discount' => 10, 'group_rate' => 10, 'min_points' => 0, 'leg_level' => 0, 'leg_count' => 0, 'leg2_level' => 0, 'leg2_count' => 0],
        ['level' => 2, 'code' => 'MB', 'name' => 'Mitra Baru 14%', 'discount' => 14, 'group_rate' => 14, 'min_points' => 1000, 'leg_level' => 0, 'leg_count' => 0, 'leg2_level' => 0, 'leg2_count' => 0],
        ['level' => 3, 'code' => 'MB', 'name' => 'Mitra Baru 17%', 'discount' => 17, 'group_rate' => 17, 'min_points' => 2000, 'leg_level' => 0, 'leg_count' => 0, 'leg2_level' => 0, 'leg2_count' => 0],
        ['level' => 4, 'code' => 'M', 'name' => 'Manager', 'discount' => 20, 'group_rate' => 20, 'min_points' => 3000, 'leg_level' => 0, 'leg_count' => 0, 'leg2_level' => 0, 'leg2_count' => 0],
        ['level' => 5, 'code' => 'SM', 'name' => 'Senior Manager', 'discount' => 23, 'group_rate' => 23, 'min_points' => 3000, 'leg_level' => 4, 'leg_count' => 3, 'leg2_level' => 0, 'leg2_count' => 0],
        ['level' => 6, 'code' => 'EM', 'name' => 'Executive Manager', 'discount' => 26, 'group_rate' => 26, 'min_points' => 3000, 'leg_level' => 4, 'leg_count' => 6, 'leg2_level' => 0, 'leg2_count' => 0],
        ['level' => 7, 'code' => 'D', 'name' => 'Director', 'discount' => 29, 'group_rate' => 29, 'min_points' => 3000, 'leg_level' => 4, 'leg_count' => 6, 'leg2_level' => 5, 'leg2_count' => 2],
        ['level' => 8, 'code' => 'SD', 'name' => 'Senior Director', 'discount' => 32, 'group_rate' => 32, 'min_points' => 3000, 'leg_level' => 4, 'leg_count' => 6, 'leg2_level' => 5, 'leg2_count' => 4],
        ['level' => 9, 'code' => 'ED', 'name' => 'Executive Director', 'discount' => 35, 'group_rate' => 35, 'min_points' => 3000, 'leg_level' => 4, 'leg_count' => 6, 'leg2_level' => 5, 'leg2_count' => 6],
    ],
];
