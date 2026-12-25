<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    public const COOKIE = 'locale';

    public function switch(string $locale)
    {
        if (!in_array($locale, ['id', 'en'])) {
            $locale = 'id';
        }

        Session::put('locale', $locale);

        // Cookie 1 tahun: pilihan bahasa bertahan setelah logout (sesi dihapus) dan saat kembali berkunjung
        Cookie::queue(Cookie::make(self::COOKIE, $locale, 60 * 24 * 365));

        return redirect()->back(fallback: route('home'));
    }
}
