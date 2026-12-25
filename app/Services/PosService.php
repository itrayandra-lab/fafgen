<?php

namespace App\Services;

use App\Models\Ecommerce\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PosService
{
    private string $baseUrl;
    private string $apiKey;
    private bool $enabled;
    private int $timeout;

    public function __construct()
    {
        $this->enabled = config('pos.enabled', false);
        $this->baseUrl = rtrim(config('pos.base_url', ''), '/');
        $this->apiKey = config('pos.api_key', '');
        $this->timeout = config('pos.timeout', 15);
    }

    /**
     * Check if POS integration is enabled and configured
     */
    public function isEnabled(): bool
    {
        return $this->enabled && !empty($this->baseUrl) && !empty($this->apiKey);
    }

    /**
     * Fetch products from POS API
     * GET /api/produk
     */
    public function getProducts(): ?array
    {
        if (!$this->isEnabled()) return null;

        try {
            $response = Http::timeout($this->timeout)
                ->withHeaders(['X-API-KEY' => $this->apiKey])
                ->get("{$this->baseUrl}/api/produk");

            if ($response->successful()) {
                return $response->json();
            }

            Log::warning('POS getProducts failed', ['status' => $response->status(), 'body' => $response->body()]);
            return null;
        } catch (\Exception $e) {
            Log::error('POS getProducts error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Create transaction in POS
     * POST /api/transaction
     */
    public function createTransaction(Order $order): bool
    {
        if (!$this->isEnabled()) {
            $order->update(['sync_status' => 'pending']);
            return false;
        }

        try {
            $items = $order->items->map(fn($item) => [
                'produk_id' => $item->product_id,
                'qty'       => $item->quantity,
            ])->toArray();

            $response = Http::timeout($this->timeout)
                ->withHeaders(['X-API-KEY' => $this->apiKey])
                ->post("{$this->baseUrl}/api/transaction", [
                    'items'          => $items,
                    'payment_method' => $order->payment_type ?? 'qris',
                    'notes'          => 'source raylife | ' . $order->order_number,
                ]);

            if ($response->successful()) {
                $data = $response->json();
                $order->update([
                    'pos_transaction_id'   => $data['transaction_id'] ?? null,
                    'pos_transaction_code' => $data['code'] ?? null,
                    'sync_status'          => 'success',
                    'sync_at'              => now(),
                ]);
                return true;
            }

            Log::warning('POS createTransaction failed', [
                'order' => $order->order_number,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            $order->update(['sync_status' => 'failed', 'sync_at' => now()]);
            return false;

        } catch (\Exception $e) {
            Log::error('POS createTransaction error: ' . $e->getMessage(), ['order' => $order->order_number]);
            $order->update(['sync_status' => 'failed', 'sync_at' => now()]);
            return false;
        }
    }

    /**
     * Update transaction status in POS
     * PUT /api/transaction/{pos_transaction_id}/status
     */
    public function updateTransactionStatus(Order $order, string $status): bool
    {
        if (!$this->isEnabled()) return false;
        if (!$order->pos_transaction_id) return false;

        try {
            $response = Http::timeout($this->timeout)
                ->withHeaders(['X-API-KEY' => $this->apiKey])
                ->put("{$this->baseUrl}/api/transaction/{$order->pos_transaction_id}/status", [
                    'payment_status' => $status,
                ]);

            if ($response->successful()) {
                $order->update(['sync_status' => 'success', 'sync_at' => now()]);
                return true;
            }

            Log::warning('POS updateStatus failed', [
                'order' => $order->order_number,
                'pos_id' => $order->pos_transaction_id,
                'target_status' => $status,
            ]);
            $order->update(['sync_status' => 'failed', 'sync_at' => now()]);
            return false;

        } catch (\Exception $e) {
            Log::error('POS updateStatus error: ' . $e->getMessage());
            $order->update(['sync_status' => 'failed', 'sync_at' => now()]);
            return false;
        }
    }

    /**
     * Retry failed syncs
     */
    public function retryFailedSyncs(): int
    {
        if (!$this->isEnabled()) return 0;

        $failedOrders = Order::where('sync_status', 'failed')
            ->orWhere(function($q) {
                $q->whereNull('pos_transaction_id')->where('sync_status', 'pending');
            })
            ->latest()
            ->take(50)
            ->get();

        $retried = 0;
        foreach ($failedOrders as $order) {
            if (!$order->pos_transaction_id) {
                // Never synced — create in POS
                if ($this->createTransaction($order)) $retried++;
            } else {
                // Has POS ID but failed status update
                $posStatus = match($order->payment_status) {
                    'paid' => 'paid',
                    'failed', 'expired' => 'expired',
                    default => 'draft',
                };
                if ($order->status === 'cancelled') $posStatus = 'cancelled';
                if ($this->updateTransactionStatus($order, $posStatus)) $retried++;
            }
        }

        return $retried;
    }
}
