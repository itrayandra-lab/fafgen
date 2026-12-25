<?php

namespace App\Http\Controllers\Affiliate;

use App\Models\Affiliate\Affiliate;
use App\Models\Affiliate\AffiliateCommission;
use App\Support\CommissionPeriod;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class AffiliateReportController extends \App\Http\Controllers\Controller
{
    /** Pilih periode komisi (26–25), 12 periode terakhir. */
    public function index()
    {
        $affiliate = $this->affiliate();

        $base = CommissionPeriod::current()->end->copy()->startOfMonth();
        $periods = collect(range(0, 11))->map(function ($i) use ($base) {
            $m = $base->copy()->subMonthsNoOverflow($i);
            $p = CommissionPeriod::endingIn($m->year, $m->month);

            return ['key' => $p->key(), 'label' => $p->label(), 'closed' => $p->isClosed()];
        });

        return view('report.index', compact('affiliate', 'periods'));
    }

    /** Unduh PDF periode yang dipilih. */
    public function generate(Request $request)
    {
        $affiliate = $this->affiliate();
        $key = $this->validPeriod($request->input('period'));

        return $this->pdf($affiliate, $key)->download($this->filename($affiliate, $key));
    }

    /** Tautan WhatsApp berisi ringkasan + tautan PDF yang berlaku 48 jam. */
    public function share(Request $request)
    {
        $affiliate = $this->affiliate();
        $key = $this->validPeriod($request->input('period'));
        $data = $this->data($affiliate, $key);

        $url = URL::temporarySignedRoute('affiliate.report.file', now()->addHours(48), ['affiliate' => $affiliate->id, 'period' => $key]);
        $text = "Laporan komisi FAFGEN\n"
            . "{$affiliate->user->name} · periode {$data['period']->label()}\n"
            . 'Total komisi: ' . formatRupiah($data['total']) . "\n\n"
            . "PDF (berlaku 48 jam): {$url}";

        return redirect()->away('https://wa.me/?text=' . rawurlencode($text));
    }

    /** PDF lewat tautan bertanda tangan, agar bisa dibuka penerima WhatsApp tanpa login. */
    public function file(Request $request, Affiliate $affiliate)
    {
        $key = $this->validPeriod($request->query('period'));

        return $this->pdf($affiliate, $key)->stream($this->filename($affiliate, $key));
    }

    private function affiliate(): Affiliate
    {
        $affiliate = auth()->user()->affiliate;
        abort_if(!$affiliate, 403, 'Anda bukan member affiliate.');

        return $affiliate->load('user');
    }

    private function validPeriod(?string $key): string
    {
        abort_unless(is_string($key) && preg_match('/^20\d{2}-(0[1-9]|1[0-2])$/', $key), 422, 'Periode tidak valid.');

        return $key;
    }

    private function filename(Affiliate $affiliate, string $key): string
    {
        return preg_replace('/[^a-zA-Z0-9\-_\.]/', '-', "Komisi-{$key}-{$affiliate->user->name}.pdf");
    }

    private function pdf(Affiliate $affiliate, string $key)
    {
        return Pdf::loadView('report.pdf', $this->data($affiliate->loadMissing('user'), $key) + ['affiliate' => $affiliate]);
    }

    /** Angka laporan = angka tutup buku: dikelompokkan menurut periode, komisi void tidak dihitung, penyesuaian ikut. */
    private function data(Affiliate $affiliate, string $key): array
    {
        [$y, $m] = array_map('intval', explode('-', $key));
        $period = CommissionPeriod::endingIn($y, $m);

        $rows = AffiliateCommission::where('affiliate_id', $affiliate->id)
            ->where('period', $key)
            ->where('status', '!=', 'void')
            ->get();

        $direct = $rows->where('commission_type', 'direct');
        $override = $rows->where('commission_type', 'override');
        $adjust = $rows->where('commission_type', 'adjustment');

        $statuses = $rows->pluck('status');
        $statusLabel = match (true) {
            $rows->isEmpty() => 'Belum ada komisi',
            $statuses->contains('pending') => 'Menunggu persetujuan admin',
            $statuses->contains('approved') => 'Disetujui, menunggu transfer',
            default => 'Sudah ditransfer',
        };

        return [
            'period'         => $period,
            'direct'         => (float) $direct->sum('commission_amount'),
            'directSales'    => (float) $direct->sum('order_total'),
            'directCount'    => $direct->count(),
            'override'       => (float) $override->sum('commission_amount'),
            'overrideSales'  => (float) $override->sum('order_total'),
            'adjustment'     => (float) $adjust->sum('commission_amount'),
            'total'          => (float) $rows->sum('commission_amount'),
            'statusLabel'    => $statusLabel,
            'closed'         => $period->isClosed(),
            'generatedAt'    => now()->locale('id')->translatedFormat('j F Y, H:i') . ' WIB',
        ];
    }
}
