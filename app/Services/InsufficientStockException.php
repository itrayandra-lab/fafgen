<?php

namespace App\Services;

/** Stok tidak cukup; pesannya sudah ramah untuk ditampilkan ke pengguna atau admin. */
class InsufficientStockException extends \DomainException
{
}
