<?php

namespace App\Services\Shipping;

use RuntimeException;

/**
 * Kegagalan hitung ongkir yang aman ditampilkan ke pembeli.
 *
 * reason:
 *  - unavailable : API Komerce / konfigurasi gudang bermasalah (coba lagi nanti)
 *  - invalid     : tujuan, kurir, atau layanan tidak valid
 *  - changed     : ongkir berbeda dari yang dikirim browser (pembeli harus pilih ulang)
 */
class ShippingException extends RuntimeException
{
    public function __construct(string $message, public readonly string $reason = 'unavailable')
    {
        parent::__construct($message);
    }

    public static function unavailable(string $message): self
    {
        return new self($message, 'unavailable');
    }

    public static function invalid(string $message): self
    {
        return new self($message, 'invalid');
    }

    public static function changed(string $message): self
    {
        return new self($message, 'changed');
    }

    public function httpStatus(): int
    {
        return $this->reason === 'unavailable' ? 503 : 422;
    }
}
