<?php

/*
 * Produk brand selain Mirani. Seyuné, Makeen, Phytosvarga masih KONSEP. Dermond dan Umaderm: nama dan foto dari kemasan asli.
 * Semua HARGA di sini usulan dan belum dikonfirmasi, karena itu stok 0.
 * Kolom: nama, harga normal, harga promo|null, foto (public/img/brand), sorotan, ringkasan.
 */
return [
    'seyune' => [
        ['Seyuné Luminous Essence 120 ml', 685000, null, 'seyune-essence', true, 'Essence ringan sebagai langkah pertama setelah membersihkan wajah.'],
        ['Seyuné Concentrate Serum 30 ml', 849000, null, 'seyune-serum', true, 'Serum pekat yang dipakai setelah essence, pagi atau malam.'],
        ['Seyuné Velvet Cream 50 g', 925000, null, 'seyune-cream', false, 'Krim bertekstur lembut sebagai langkah penutup.'],
        ['Paket Seyuné Duo (Essence + Serum)', 1534000, 1399000, 'seyune-duo', false, 'Essence dan serum dalam satu paket.'],
        ['Paket Seyuné Signature (isi 3)', 2459000, 2199000, 'seyune', true, 'Essence, serum, dan krim: rangkaian lengkap.'],
    ],
    'makeen' => [
        ['Makeen Gentle Cleanser 100 ml', 45000, null, 'makeen-cleanser', true, 'Pembersih wajah harian dalam kemasan tube.'],
        ['Makeen Daily Body Lotion 250 ml', 59000, null, 'makeen-lotion', false, 'Losion badan untuk pemakaian sehari-hari.'],
        ['Makeen Soft Moisturizer 50 g', 55000, null, 'makeen-moisturizer', true, 'Pelembap wajah bertekstur ringan.'],
        ['Paket Makeen Wajah (Cleanser + Moisturizer)', 100000, 89000, 'makeen-duo', true, 'Dua langkah dasar merawat wajah.'],
        ['Paket Makeen Lengkap (isi 3)', 159000, 139000, 'makeen', false, 'Pembersih, pelembap, dan losion badan.'],
    ],
    'dermond' => [
        ['Dermond Freshamor Deo Spray 50 ml', 89000, null, 'dermond-deo', true, 'Deo spray untuk membantu mengontrol bau badan dan keringat.'],
        ['Dermond Intimen Men Guard Intimate Foam 60 ml', 99000, null, 'dermond-foam', true, 'Busa pembersih area intim pria.'],
        ['Dermond Advance Body Wash Charcoal', 109000, null, 'dermond-bodywash', true, 'Sabun badan dengan ekstrak arang.'],
        ['Dermond Intimen Reboot Cream 15 g', 79000, null, 'dermond-reboot', false, 'Krim perawatan untuk membantu melembapkan kulit.'],
        ['Dermond Intimen Freshcore Mist 60 ml', 99000, null, 'dermond-mist', false, 'Mist penyegar untuk perawatan sehari-hari.'],
        ['Paket Dermond Intimen (isi 3)', 277000, 249000, 'dermond-set', false, 'Intimate foam, reboot cream, dan freshcore mist.'],
        ['Paket Dermond Lengkap (isi 5)', 475000, 419000, 'dermond', true, 'Lima produk Dermond dalam satu paket.'],
    ],
    'umaderm' => [
        ['Umaderm Centella Dew Hydrating Cleanser', 89000, null, 'umaderm-centella-cleanser', false, 'Pembersih wajah dengan centella.'],
        ['Umaderm Lumi Radiance Moisture Cream', 129000, null, 'umaderm-lumi-cream', false, 'Krim pelembap untuk menjaga kelembapan kulit.'],
        ['Umaderm Derma Calm Gel', 99000, null, 'umaderm-calm-gel', true, 'Gel ringan yang memberi rasa nyaman di kulit.'],
        ['Umaderm Radiance Boost Serum', 139000, null, 'umaderm-radiance-serum', false, 'Serum untuk kulit tampak cerah.'],
        ['Umaderm C-Glow Defense Cleanser', 89000, null, 'umaderm-cglow-cleanser', false, 'Pembersih wajah lembut untuk pemakaian harian.'],
        ['Umaderm Bright Barrier Sunscreen 30 g', 109000, null, 'umaderm-bright-sunscreen', true, 'Tabir surya untuk perlindungan sehari-hari.'],
        ['Umaderm Moisture Barrier Gel 15 g', 99000, null, 'umaderm-moisture-gel', false, 'Gel pelembap untuk skin barrier.'],
        ['Umaderm Glow Barrier Serum 15 ml', 139000, null, 'umaderm-glow-serum', true, 'Serum untuk perawatan skin barrier.'],
        ['Paket Umaderm Centella (isi 4)', 456000, 399000, 'umaderm-centella-set', true, 'Cleanser, moisture cream, calm gel, dan serum.'],
        ['Paket Umaderm Bright Barrier (isi 4)', 436000, 385000, 'umaderm-bright-set', false, 'Cleanser, sunscreen, barrier gel, dan serum.'],
    ],
    'phytosvarga' => [
        ['Phytosvarga Kapsul Herbal 60 kapsul', 165000, null, 'phytosvarga-kapsul', true, 'Kemasan botol berisi 60 kapsul.'],
        ['Phytosvarga Seduhan Herbal 200 g', 129000, null, 'phytosvarga-seduhan', false, 'Bubuk seduhan dalam kemasan pouch.'],
        ['Phytosvarga Softgel 30 butir', 119000, null, 'phytosvarga-softgel', true, 'Kemasan kecil berisi 30 butir.'],
        ['Paket Phytosvarga Duo (Kapsul + Softgel)', 284000, 249000, 'phytosvarga-duo', false, 'Dua kemasan dalam satu paket.'],
        ['Paket Phytosvarga Lengkap (isi 3)', 413000, 359000, 'phytosvarga', true, 'Kapsul, seduhan, dan softgel.'],
    ],
];
