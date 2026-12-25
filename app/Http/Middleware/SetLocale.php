<?php

namespace App\Http\Middleware;

use App\Http\Controllers\LanguageController;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        // Urutan: pilihan di sesi, lalu cookie (bertahan setelah logout), lalu bawaan aplikasi
        $locale = Session::get('locale') ?: $request->cookie(LanguageController::COOKIE) ?: config('app.locale', 'id');
        if (!in_array($locale, ['id', 'en'], true)) {
            $locale = 'id';
        }
        app()->setLocale($locale);
        Session::put('locale', $locale);

        return $next($request);
    }
}
