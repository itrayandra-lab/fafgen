<?php

return [
    // RajaOngkir by Komerce — https://rajaongkir.komerce.id
    'api_key' => env('RAJAONGKIR_API_KEY', ''),
    'base_url' => env('RAJAONGKIR_BASE_URL', 'https://rajaongkir.komerce.id/api/v1'),

    // ID tujuan Komerce untuk gudang asal (bukan kode BPS). Dicari dengan `php artisan komerce:set-origin`.
    // site_identities.komerce_destination_id (gudang default) diutamakan; ini cadangannya.
    'origin_destination_id' => env('RAJAONGKIR_ORIGIN_DESTINATION_ID'),

    // Kode kurir yang dikenal API Komerce. Kode di luar daftar ini tidak dikirim (satu kode asing bisa menggagalkan seluruh request).
    'supported_couriers' => ['jne', 'sicepat', 'jnt', 'tiki', 'pos', 'ninja', 'sap', 'ide', 'lion', 'wahana', 'sentral', 'rex'],

    'timeout' => 10,

    // Tarif segar disimpan 30 menit; salinan lama 7 hari dipakai hanya bila API sedang gagal.
    'rate_ttl' => 1800,
    'stale_ttl' => 604800,
];
