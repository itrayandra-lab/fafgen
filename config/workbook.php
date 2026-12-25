<?php

/* Isi buku kerja mitra FAFGEN. Kalimat boleh diubah di sini. */
return [
    'work_days' => 20,
    'daily_prospects' => 10,
    'daily_follow_ups' => 5,

    'scripts' => [
        'hint' => 'Susun undanganmu dalam empat bagian: (1) salam dan sapa dengan nama, (2) alasan kamu menghubungi, (3) manfaat yang ia dapat, (4) ajakan yang jelas beserta waktunya.',
        'tips' => ['Pakai gaya bicaramu sendiri, tidak perlu sempurna.', 'Latih dengan rekaman suara di ponsel.', 'Minta masukan orang terdekat.', 'Buat naskah berbeda untuk tipe prospek berbeda.'],
        'fields' => [
            'script_1' => 'Skenario 1: teman lama',
            'script_2' => 'Skenario 2: keluarga atau tetangga',
            'script_3' => 'Skenario 3: kenalan di media sosial',
            'script_4' => 'Skenario 4: pelanggan yang pernah membeli',
        ],
    ],

    'story' => [
        'hint' => 'Ceritakan pengalaman yang benar-benar kamu alami. Jangan menjanjikan penghasilan atau hasil pada kulit.',
        'fields' => [
            'story_1' => '1. Siapa saya (kegiatan sehari-hari)',
            'story_2' => '2. Yang ingin saya capai dalam hidup',
            'story_3' => '3. Bagaimana saya mengenal FAFGEN',
            'story_4' => '4. Yang membuat saya percaya',
            'story_5' => '5. Bantuan yang saya rasakan atau harapkan',
            'story_6' => '6. Bagian yang paling saya sukai',
        ],
    ],

    'plan' => [
        'fields' => [
            'plan_rank' => 'Peringkat yang ingin dicapai',
            'plan_date' => 'Target tanggal tercapai',
            'plan_personal' => 'Target TP pribadi bulan ini',
            'plan_legs' => 'Target kaki aktif',
            'plan_group' => 'Target TP grup bulan ini',
        ],
    ],

    'circles' => [
        'Keluarga' => ['Orang tua', 'Saudara kandung', 'Sepupu', 'Kakek-nenek', 'Paman-bibi', 'Mertua'],
        'Teman' => ['Teman SD', 'Teman SMP', 'Teman SMA', 'Teman kampus', 'Tempat ibadah', 'Teman kerja', 'Teman olahraga', 'Teman jalan-jalan', 'Media sosial'],
        'Ditemui di' => ['Sekolah anak', 'Salon', 'Klinik atau apotek', 'Warung atau kafe', 'Pasar atau supermarket', 'Bank', 'Tempat les', 'Penitipan anak', 'Reuni'],
        'Profesi' => ['Guru', 'Perawat', 'Dokter', 'Pedagang', 'Karyawan kantor', 'Penata rambut', 'Perias', 'Penjahit', 'Mahasiswa', 'Atasan', 'Tetangga'],
        'Komunitas' => ['Punya balita', 'Baru menikah', 'Baru lulus', 'Menjelang pensiun', 'Suka berdandan', 'Suka perawatan kulit', 'Ingin tambah penghasilan'],
    ],
];
