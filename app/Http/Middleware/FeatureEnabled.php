<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Route fitur yang belum dibuka menampilkan halaman "segera hadir" (GET) atau kembali ke halaman itu (POST). */
class FeatureEnabled
{
    public function handle(Request $request, Closure $next, string $feature)
    {
        if (feature($feature)) {
            return $next($request);
        }

        if ($request->isMethod('GET') || $request->isMethod('HEAD')) {
            return response()->view('coming-soon', ['feature' => $feature]);
        }

        return redirect()->route('shop.index')->with('info', 'Fitur ini belum dibuka. Segera hadir.');
    }
}
