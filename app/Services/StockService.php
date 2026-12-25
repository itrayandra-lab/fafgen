<?php

namespace App\Services;

use App\Models\Ecommerce\Order;
use App\Models\Ecommerce\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Satu-satunya tempat stok produk dikurangi dan dikembalikan.
 *
 * Aturan:
 *  - Stok DIPESAN saat pesanan dibuat (atau sampel disetujui), bukan menunggu pembayaran, supaya tidak terjual dua kali.
 *  - Pesanan dibatalkan, kedaluwarsa, atau gagal bayar: stok dikembalikan SEKALI.
 *  - Penanda `stock_reserved` mencegah kurang atau tambah ganda, juga bila notifikasi pembayaran datang berulang.
 */
class StockService
{
    /**
     * @param  iterable<array{product_id:int,quantity:int}>  $lines
     * @throws InsufficientStockException
     */
    private static function take(iterable $lines): void
    {
        foreach ($lines as $line) {
            $product = Product::lockForUpdate()->find($line['product_id']);
            if (!$product) {
                continue;
            }
            if ($product->stock < $line['quantity']) {
                throw new InsufficientStockException(
                    "Stok {$product->name} tinggal {$product->stock}. Kurangi jumlahnya atau pilih produk lain."
                );
            }
            $product->decrement('stock', $line['quantity']);
        }
    }

    private static function give(iterable $lines): void
    {
        foreach ($lines as $line) {
            Product::lockForUpdate()->find($line['product_id'])?->increment('stock', $line['quantity']);
        }
    }

    private static function orderLines(Order $order): array
    {
        return $order->items->map(fn ($i) => ['product_id' => $i->product_id, 'quantity' => (int) $i->quantity])->all();
    }

    /** Pesan stok untuk pesanan baru. Panggil di dalam transaksi database. */
    public static function reserveForOrder(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $order->loadMissing('items');
            self::take(self::orderLines($order));
            $order->forceFill(['stock_reserved' => true])->save();
        });
    }

    /** Kembalikan stok pesanan. Aman dipanggil berkali-kali. */
    public static function releaseForOrder(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $fresh = Order::lockForUpdate()->find($order->id);
            if (!$fresh || !$fresh->stock_reserved) {
                return;
            }
            $fresh->loadMissing('items');
            self::give(self::orderLines($fresh));
            $fresh->forceFill(['stock_reserved' => false])->save();
            $order->stock_reserved = false;
        });
    }

    /**
     * Saat pembayaran lunas: pesanan baru sudah memesan stok; pesanan lama (sebelum penanda ada) dikurangi sekarang.
     * Mengembalikan false bila stok tidak cukup (pesanan lama saja), supaya bisa dicatat.
     */
    public static function ensureReservedOnPayment(Order $order): bool
    {
        if ($order->stock_reserved) {
            return true;
        }
        try {
            self::reserveForOrder($order);

            return true;
        } catch (InsufficientStockException) {
            return false;
        }
    }

    // ── Pesanan dropship (item tersimpan sebagai JSON) ────────────────

    private static function dropshipLines(\App\Models\Dropship\DropshipOrder $order): array
    {
        return collect($order->items ?? [])
            ->map(fn ($i) => ['product_id' => (int) ($i['product_id'] ?? 0), 'quantity' => (int) ($i['quantity'] ?? 0)])
            ->filter(fn ($l) => $l['product_id'] > 0 && $l['quantity'] > 0)
            ->values()->all();
    }

    /** @throws InsufficientStockException */
    public static function reserveForDropship(\App\Models\Dropship\DropshipOrder $order): void
    {
        DB::transaction(function () use ($order) {
            if ($order->stock_reserved) {
                return;
            }
            self::take(self::dropshipLines($order));
            $order->forceFill(['stock_reserved' => true])->save();
        });
    }

    /** Dibatalkan atau gagal bayar: kembalikan stok sekali. */
    public static function releaseForDropship(\App\Models\Dropship\DropshipOrder $order): void
    {
        DB::transaction(function () use ($order) {
            $fresh = \App\Models\Dropship\DropshipOrder::lockForUpdate()->find($order->id);
            if (!$fresh || !$fresh->stock_reserved) {
                return;
            }
            self::give(self::dropshipLines($fresh));
            $fresh->forceFill(['stock_reserved' => false])->save();
            $order->stock_reserved = false;
        });
    }

    // ── Sampel (affiliate dan content creator) ────────────────────────

    /** Sampel disetujui: pesan stok. @throws InsufficientStockException */
    public static function reserveForSample(Model $sample): void
    {
        DB::transaction(function () use ($sample) {
            if ($sample->stock_reserved) {
                return;
            }
            self::take([['product_id' => $sample->product_id, 'quantity' => (int) ($sample->quantity ?? 1)]]);
            $sample->forceFill(['stock_reserved' => true])->save();
        });
    }

    /** Sampel ditolak atau dibatalkan setelah disetujui: kembalikan stok sekali. */
    public static function releaseForSample(Model $sample): void
    {
        DB::transaction(function () use ($sample) {
            if (!$sample->stock_reserved) {
                return;
            }
            self::give([['product_id' => $sample->product_id, 'quantity' => (int) ($sample->quantity ?? 1)]]);
            $sample->forceFill(['stock_reserved' => false])->save();
        });
    }
}
