<?php

/*
 * Katalog Mirani, diambil 25 Desember 2026.
 * Nomor notifikasi: cekbpom.pom.go.id, kata kunci "mirani" (pendaftar PT Rayandra Ataullah Aryaguna).
 * Harga: tokopedia.com/mirani-beauty-store dan cuplikan Shopee MIRANI Official Store di hasil Google.
 * Harga pabrik TIDAK tersedia publik: isi dari Admin > Produk.
 *
 * Kolom: sku, nama, harga, no. BPOM, foto, dijual, ditampilkan di beranda, ringkasan.
 * Pembaruan lini Acne Care dan paket: cuplikan Shopee MIRANI Official Store dan materi Mirani dari tim.
 * Harga Gentle Facial Wash, Night Cream Acne, dan kedua serum belum dikonfirmasi.
 * "dijual = false" berarti draf: harga atau notifikasi masih harus dipastikan.
 */
return [
    'Luminous Series' => [
        ['MR-L01', 'Mirani Hydrating Milk Cleanser 100 ml', 179000, 'NA18241201982', 'milk-cleanser', true, true, 'Pembersih susu untuk mengangkat kotoran dan sisa riasan. Dengan ekstrak teh hijau dan vitamin E.'],
        ['MR-L02', 'Mirani Exfoliating Facial Wash 100 ml', 179000, 'NA18241202561', 'exfoliating-wash', true, true, 'Sabun wajah dengan butiran eksfoliasi, AHA, BHA, niacinamide, dan ekstrak licorice.'],
        ['MR-L03', 'Mirani Skin Balancing Essence Toner 100 ml', 179000, 'NA18241202072', 'p-toner', true, true, 'Toner essence untuk menjaga kelembapan dan keseimbangan kulit setelah mencuci wajah.'],
        ['MR-L04', 'Mirani Multi Defense Hybrid Sunscreen 15 ml', 199000, 'NA18241700778', 'sunscreen', true, true, 'Tabir surya untuk perlindungan kulit sehari-hari.'],
        ['MR-L05', 'Mirani Hydra Luminous Night Cream 10 g', 179000, 'NA18240103797', 'night-cream', true, true, 'Krim malam pelembap dengan niacinamide dan galactomyces.'],
    ],
    'Paket Hemat' => [
        ['MR-P01', 'Mirani Triple Cleansing Luminous (isi 3)', 537000, null, 'triple-cleansing', true, true, 'Milk cleanser, facial wash, dan essence toner.'],
        ['MR-P02', 'Mirani Luminous Series (isi 5)', 899000, 'NKIT240003010', 'p-luminous-bag', true, true, 'Milk cleanser, facial wash, essence toner, sunscreen, dan night cream.'],
        ['MR-P03', 'Mirani Paket Sunscreen + Night Cream', 359600, null, 'sunscreen-night', true, false, 'Perawatan siang dan malam dalam satu paket.'],
        ['MR-P04', 'Mirani Luminous Series (isi 4)', 599000, null, 'luminous-series', true, false, 'Milk cleanser, facial wash, essence toner, dan night cream.'],
        ['MR-P05', 'Mirani Acne Care Series (isi 5)', 699000, null, 'p-acne-series', true, true, 'Mild cleanser, gentle facial wash, clarifying toner, UV sunscreen, dan night cream untuk kulit mudah berjerawat.'],
        ['MR-P06', 'Mirani Triple Cleansing Acne Care (isi 3)', 452500, null, 'p-acne-triple', true, true, 'Mild cleanser, gentle facial wash, dan clarifying toner.'],
    ],
    'Acne Care' => [
        ['MR-A01', 'Mirani Acne Care Mild Cleanser', 189000, 'NA18241203596', 'p-acne-cleanser', true, true, 'Langkah pertama: pembersih susu dengan vitamin E, white oil, dan tea tree untuk mengangkat kotoran serta minyak berlebih.'],
        ['MR-A04', 'Mirani Acne Care Gentle Facial Wash', 179000, 'NA18241203532', 'p-acne-wash', true, true, 'Langkah kedua: sabun wajah lembut dengan acnacidol, tea tree, dan ekstrak teh hijau.'],
        ['MR-A02', 'Mirani Acne Care Clarifying Toner', 167000, 'NA18241203533', 'p-acne-toner', true, false, 'Langkah ketiga: toner dengan salicylic acid, gluconolactone, dan witch hazel.'],
        ['MR-A03', 'Mirani Acne Care UV Sunscreen 15 ml', 199000, 'NA18241700857', 'p-acne-sunscreen', true, false, 'Tabir surya SPF 30 untuk kulit berminyak dan mudah berjerawat.'],
        ['MR-A05', 'Mirani Acne Care Skin Barrier Night Cream', 179000, 'NA18240106381', 'p-acne-night', true, false, 'Krim malam untuk menjaga skin barrier kulit mudah berjerawat.'],
    ],
    'Serum' => [
        ['MR-S01', 'Mirani Aczero Anti Acne Serum 20 ml', 89000, 'NA18240105748', null, true, false, 'Serum untuk perawatan kulit mudah berjerawat.'],
        ['MR-S02', 'Mirani Gigawhite Glowing Serum 20 ml', 109000, 'NA18241901162', null, true, false, 'Serum untuk membantu kulit tampak lebih cerah.'],
    ],
    'Body Care' => [
        ['MR-B01', 'Mirani Body Serum Intensive Glow 100 ml', 239000, null, 'body-serum', false, false, 'Draf: notifikasi BPOM belum ditemukan.'],
        ['MR-B02', 'Mirani Body Lotion', 239000, null, 'body-lotion', false, false, 'Draf: notifikasi BPOM belum ditemukan.'],
        ['MR-B03', 'Mirani Shower Scrub', 239000, null, 'shower-scrub', false, false, 'Draf: notifikasi BPOM belum ditemukan.'],
    ],
    'Aksesoris' => [
        ['MR-X01', 'Pouch Mirani Travel Size', 79000, null, null, true, false, 'Pouch ukuran perjalanan untuk membawa produk perawatan.'],
    ],
];
