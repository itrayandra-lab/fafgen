<?php

namespace App\Console\Commands;

use App\Models\SiteIdentity;
use App\Services\RajaOngkirService;
use App\Services\Shipping\ShippingException;
use Illuminate\Console\Command;

class SetKomerceOrigin extends Command
{
    protected $signature = 'komerce:set-origin
        {keyword? : Kata kunci lokasi gudang, mis. "Margaasih" atau "Nanjung" (pakai 1 panggilan API)}
        {--id= : ID tujuan Komerce yang dipilih; bila diisi, langsung disimpan tanpa mencari}';

    protected $description = 'Atur ID tujuan Komerce untuk gudang asal pengiriman (site_identities default)';

    public function handle(RajaOngkirService $rajaOngkir): int
    {
        $site = SiteIdentity::getDefault();
        if (!$site) {
            $this->error('Belum ada lokasi gudang default di site_identities.');

            return self::FAILURE;
        }

        $id = $this->option('id');

        if (!$id) {
            $keyword = $this->argument('keyword');
            if (!$keyword) {
                $this->error('Isi kata kunci (mis. komerce:set-origin Margaasih) atau pakai --id=<ID>.');
                $this->line('Alamat gudang saat ini: ' . $site->address);

                return self::FAILURE;
            }

            try {
                $results = $rajaOngkir->search($keyword, 15);
            } catch (ShippingException $e) {
                $this->error($e->getMessage());

                return self::FAILURE;
            }

            if (!$results) {
                $this->warn('Tidak ada hasil untuk "' . $keyword . '".');

                return self::FAILURE;
            }

            $this->line('Alamat gudang saat ini: ' . $site->address);
            $this->table(['ID', 'Lokasi (kelurahan, kecamatan, kota, provinsi, kode pos)'], array_map(
                fn ($r) => [$r['id'], $r['label'] ?? ''],
                $results
            ));
            $this->info('Pilih ID yang sesuai, lalu jalankan: php artisan komerce:set-origin --id=<ID>');

            return self::SUCCESS;
        }

        if (!ctype_digit((string) $id)) {
            $this->error('--id harus berupa angka.');

            return self::FAILURE;
        }

        $site->update(['komerce_destination_id' => (int) $id]);
        $this->info("Gudang \"{$site->name}\" memakai ID tujuan Komerce {$id}.");

        return self::SUCCESS;
    }
}
