<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Affiliate\Affiliate;
use App\Models\Affiliate\AffiliateCommission;
use Illuminate\Http\Request;

class PayoutController extends \App\Http\Controllers\Controller
{
    public function index(Request $request)
    {
        $query = AffiliateCommission::with(['affiliate.user', 'order'])->latest();
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('type')) $query->where('commission_type', $request->type);
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $commissions = $query->paginate(30)->withQueryString();
        $stats = [
            'pending'  => AffiliateCommission::where('status', 'pending')->sum('commission_amount'),
            'approved' => AffiliateCommission::where('status', 'approved')->sum('commission_amount'),
            'paid'     => AffiliateCommission::where('status', 'paid')->sum('commission_amount'),
        ];
        $closingPeriod = \App\Support\CommissionPeriod::lastEnded();
        return view('admin.payout.index', compact('commissions', 'stats', 'closingPeriod'));
    }

    /** Rekap transfer per orang untuk satu periode. */
    public function transfers(Request $request)
    {
        $period = $request->query('period', \App\Support\CommissionPeriod::lastEnded()->key());
        abort_unless(preg_match('/^20\d{2}-(0[1-9]|1[0-2])$/', $period), 422);
        [$y, $m] = array_map('intval', explode('-', $period));

        $rows = \App\Services\PayoutService::transfers($period);
        $label = \App\Support\CommissionPeriod::endingIn($y, $m)->label();

        $base = \App\Support\CommissionPeriod::current()->end->copy()->startOfMonth();
        $periods = collect(range(0, 11))->map(function ($i) use ($base) {
            $d = $base->copy()->subMonthsNoOverflow($i);
            $p = \App\Support\CommissionPeriod::endingIn($d->year, $d->month);

            return ['key' => $p->key(), 'label' => $p->label()];
        });

        return view('admin.payout.transfers', compact('rows', 'period', 'label', 'periods'));
    }

    public function approveTransfer(Request $request, Affiliate $affiliate)
    {
        try {
            $n = \App\Services\PayoutService::approve($affiliate, (string) $request->input('period'));
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "{$n} komisi {$affiliate->user->name} disetujui.");
    }

    public function payTransfer(Request $request, Affiliate $affiliate)
    {
        try {
            $n = \App\Services\PayoutService::markPaid($affiliate, (string) $request->input('period'));
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "{$affiliate->user->name} ditandai sudah ditransfer ({$n} komisi).");
    }

    /** CSV siap dipakai transfer massal: satu baris per orang, lengkap dengan rekening. */
    public function exportTransfers(Request $request)
    {
        $period = (string) $request->query('period');
        abort_unless(preg_match('/^20\d{2}-(0[1-9]|1[0-2])$/', $period), 422);

        $rows = \App\Services\PayoutService::transfers($period)
            ->filter(fn ($r) => $r['status'] === 'approved' && $r['to_pay'] > 0);

        return response()->streamDownload(function () use ($rows, $period) {
            $f = fopen('php://output', 'w');
            fwrite($f, "\xEF\xBB\xBF");   // agar Excel membaca UTF-8
            fputcsv($f, ['Periode', 'Nama', 'Tipe', 'Bank', 'No. Rekening', 'Atas Nama', 'Jumlah Transfer']);
            foreach ($rows as $r) {
                fputcsv($f, [$period, $r['name'], $r['tier'], $r['bank'], $r['account'], $r['holder'], (int) round($r['to_pay'])]);
            }
            fclose($f);
        }, "transfer-komisi-{$period}.csv", ['Content-Type' => 'text/csv']);
    }

    public function approveCommission(AffiliateCommission $commission)
    {
        if ($commission->status !== 'pending') {
            return back()->with('error', 'Hanya komisi berstatus pending yang bisa di-approve.');
        }
        if (!$commission->affiliate?->is_verified) {
            return back()->with('error', 'Affiliate belum terverifikasi (KTP & rekening), komisi belum bisa di-approve.');
        }

        $commission->update(['status' => 'approved']);
        return back()->with('success', 'Komisi approved.');
    }

    public function markPaid(AffiliateCommission $commission)
    {
        if ($commission->status !== 'approved') {
            return back()->with('error', 'Komisi harus di-approve dulu sebelum ditandai sudah dibayar.');
        }

        $commission->update(['status' => 'paid', 'paid_at' => now()]);
        return back()->with('success', 'Komisi marked as paid.');
    }

    public function bulkApprove(Request $request)
    {
        $eligible = AffiliateCommission::where('status', 'pending')
            ->whereHas('affiliate', fn ($q) => $q->where('verification_status', Affiliate::VERIFICATION_VERIFIED));
        $count = $eligible->update(['status' => 'approved']);
        $skipped = AffiliateCommission::where('status', 'pending')->count();

        $msg = "{$count} komisi di-approve.";
        if ($skipped > 0) {
            $msg .= " {$skipped} komisi dilewati karena affiliate-nya belum terverifikasi.";
        }
        return back()->with('success', $msg);
    }

    public function exportPdf(Request $request)
    {
        $query = AffiliateCommission::with(['affiliate.user', 'order'])->latest();
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('date_from')) $query->whereDate('created_at', '>=', $request->date_from);
        if ($request->filled('date_to')) $query->whereDate('created_at', '<=', $request->date_to);

        $commissions = $query->get();
        $stats = [
            'total' => $commissions->sum('commission_amount'),
            'count' => $commissions->count(),
            'generated_at' => now()->format('d M Y H:i'),
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.payout.pdf', compact('commissions', 'stats'));
        return $pdf->download('laporan-komisi-' . now()->format('Y-m-d') . '.pdf');
    }

    public function export(Request $request)
    {
        $commissions = AffiliateCommission::with(['affiliate.user', 'order'])
            ->when($request->status, fn($q, $s) => $q->where('status', $s))
            ->latest()->get();

        $filename = 'komisi_' . now()->format('Y-m-d') . '.csv';
        $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => "attachment; filename={$filename}"];

        $callback = function () use ($commissions) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Affiliate', 'Order', 'Tipe', 'Base', '%', 'Komisi', 'Status', 'Tanggal']);
            foreach ($commissions as $c) {
                fputcsv($file, [
                    $c->affiliate?->user?->name ?? '-',
                    $c->order?->order_number ?? '-',
                    $c->commission_type ?? 'direct',
                    $c->order_total,
                    $c->commission_percent . '%',
                    $c->commission_amount,
                    $c->status,
                    $c->created_at->format('Y-m-d'),
                ]);
            }
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    }
}
