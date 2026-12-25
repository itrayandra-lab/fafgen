<?php

namespace App\Http\Middleware;

use App\Models\Affiliate\Affiliate;
use Closure;
use Illuminate\Http\Request;

/** Affiliate/distributor yang dinonaktifkan admin tidak bisa membuka dashboard-nya. */
class EnsurePartnerActive
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        $affiliate = $user ? Affiliate::where('user_id', $user->id)->first() : null;

        if ($affiliate && $affiliate->status !== 'active') {
            return response()->view('affiliate.inactive', ['affiliate' => $affiliate], 403);
        }

        return $next($request);
    }
}
