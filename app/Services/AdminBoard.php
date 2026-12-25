<?php

namespace App\Services;

use App\Models\Affiliate\Affiliate;
use App\Models\Affiliate\AffiliateCommission;
use App\Models\Content\ContactMessage;
use App\Models\ContentCreator\ContentSampleRequest;
use App\Models\Ecommerce\Order;
use App\Models\Ecommerce\Product;
use App\Models\SampleRequest;
use App\Models\User\User;

/**
 * "Papan tugas" admin: apa saja yang belum diurus, dikelompokkan, dengan jumlah dan tautan langsung.
 * Baris dengan jumlah 0 tampil sebagai "beres" supaya admin tahu semuanya sudah diperiksa.
 */
class AdminBoard
{
    public const LOW_STOCK = 5;

    /** @return array<int,array{title:string,icon:string,items:array<int,array<string,mixed>>}> */
    public static function groups(User $admin): array
    {
        $unread = fn (string $category) => $admin->unreadNotifications()
            ->where('data', 'like', '%"category":"' . $category . '"%')->count();

        $internal = null;
        try {
            $internal = app(AffiliateCommissionService::class)->internalAffiliateId();
        } catch (\Throwable $e) {
        }

        $pendingCommissionRows = AffiliateCommission::where('status', 'pending')
            ->when($internal, fn ($q) => $q->where('affiliate_id', '!=', $internal));
        $pendingPeople = (clone $pendingCommissionRows)->distinct('affiliate_id')->count('affiliate_id');
        $approvedPeople = AffiliateCommission::where('status', 'approved')
            ->when($internal, fn ($q) => $q->where('affiliate_id', '!=', $internal))
            ->distinct('affiliate_id')->count('affiliate_id');
        $payoutPeriod = AffiliateCommission::whereIn('status', ['pending', 'approved'])->orderByDesc('period')->value('period');
        $payoutUrl = route('admin.payout.transfers', array_filter(['period' => $payoutPeriod]));

        $lowStock = Product::published()->where('stock', '<=', self::LOW_STOCK)->orderBy('stock')->get(['name', 'stock']);

        $row = fn (string $icon, string $title, string $hint, int $count, string $url, string $tone = 'urgent') => compact('icon', 'title', 'hint', 'count', 'url', 'tone');

        return [
            [
                'title' => 'Pesanan dan pembayaran',
                'icon'  => '🧾',
                'items' => [
                    $row('📦', 'Sudah dibayar, sedang diproses', 'Buka pesanan: isi nomor resi bila dikirim lewat kurir, atau tandai siap diambil.',
                        Order::whereIn('status', ['confirmed', 'processing'])->where('payment_status', 'paid')->count(), route('admin.orders.index', ['status' => 'processing'])),
                    $row('💳', 'Peringatan pembayaran', 'Nominal tidak cocok atau stok habis saat uang masuk. Perlu dicek manual.',
                        $unread('pembayaran'), route('admin.notifications.index', ['category' => 'pembayaran'])),
                    $row('⏳', 'Menunggu pembayaran pelanggan', 'Hanya info. Dibatalkan otomatis bila lewat batas bayar.',
                        Order::where('status', 'pending_payment')->count(), route('admin.orders.index', ['status' => 'pending_payment']), 'info'),
                ],
            ],
            [
                'title' => 'Affiliate dan komisi',
                'icon'  => '🤝',
                'items' => [
                    $row('🪪', 'Verifikasi affiliate perlu diperiksa', 'KTP, selfie, dan rekening yang sudah dikirim. Setujui atau tolak.',
                        Affiliate::where('verification_status', Affiliate::VERIFICATION_SUBMITTED)->count(), route('admin.verification.index')),
                    $row('✅', 'Komisi menunggu persetujuan', 'Hasil tutup buku yang belum kamu setujui (jumlah orang).',
                        $pendingPeople, $payoutUrl),
                    $row('💸', 'Komisi siap ditransfer', 'Sudah disetujui, tinggal ditransfer lalu ditandai sudah ditransfer.',
                        $approvedPeople, $payoutUrl),
                    $row('🧴', 'Pengajuan sampel dari mitra', 'Affiliate atau distributor yang minta sampel produk.',
                        SampleRequest::where('status', 'pending')->count(), route('admin.sample-requests.index')),
                ],
            ],
            [
                'title' => 'Karyawan',
                'icon'  => '💼',
                'items' => [
                    $row('🧴', 'Pengajuan sampel karyawan', 'Content creator yang minta sampel produk.',
                        ContentSampleRequest::where('status', 'pending')->count(), route('admin.content-creators.sample-requests.index')),
                    $row('🎬', 'Konten baru dari karyawan', 'Hanya pemberitahuan, tidak perlu persetujuan.',
                        $unread('konten'), route('admin.notifications.index', ['category' => 'konten']), 'info'),
                ],
            ],
            [
                'title' => 'Toko',
                'icon'  => '🏪',
                'items' => [
                    $row('✉️', 'Pesan masuk belum dibaca', 'Pertanyaan pelanggan dari halaman Kontak.',
                        ContactMessage::where('is_read', false)->count(), route('admin.contacts.index')),
                    $row('📉', 'Stok menipis atau habis', $lowStock->isEmpty()
                            ? 'Produk aktif dengan stok ' . self::LOW_STOCK . ' atau kurang.'
                            : $lowStock->take(3)->map(fn ($p) => "{$p->name} ({$p->stock})")->implode(', ') . ($lowStock->count() > 3 ? ', dan lainnya' : ''),
                        $lowStock->count(), route('admin.products.index')),
                ],
            ],
        ];
    }

    /** Jumlah hal yang benar-benar perlu diurus (baris bernada urgent). */
    public static function pendingTotal(array $groups): int
    {
        return (int) collect($groups)->flatMap(fn ($g) => $g['items'])->where('tone', 'urgent')->sum('count');
    }
}
