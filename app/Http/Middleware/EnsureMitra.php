<?php

namespace App\Http\Middleware;

use App\Services\Fafra\Plan;
use Closure;
use Illuminate\Http\Request;

/** Halaman khusus mitra aktif; yang belum mitra diarahkan mendaftar. */
class EnsureMitra
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless(Plan::enabled(), 404);

        if (! $request->user()->isAffiliate()) {
            return redirect()->route('partner.affiliate.register')->with('info', 'Daftar sebagai mitra untuk membuka halaman ini.');
        }

        return $next($request);
    }
}
