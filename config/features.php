<?php

/*
|--------------------------------------------------------------------------
| Fitur yang belum dibuka (feature flag)
|--------------------------------------------------------------------------
| Dropshipper belum diluncurkan. Selama false: pendaftaran, dashboard, mode, harga dropshipper,
| dan semua tulisan/menu terkait ditutup atau diberi label "segera hadir".
| Untuk membukanya nanti, isi FEATURE_DROPSHIP=true di .env lalu jalankan php artisan optimize:clear.
*/

return [
    'dropship' => (bool) env('FEATURE_DROPSHIP', env('FAFRA_ENABLED', true)),
];
