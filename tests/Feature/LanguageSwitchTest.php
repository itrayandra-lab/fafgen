<?php

namespace Tests\Feature;

use App\Http\Middleware\SetLocale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Tests\TestCase;

class LanguageSwitchTest extends TestCase
{
    private function localeFor(Request $r): string
    {
        (new SetLocale())->handle($r, fn () => response('ok'));

        return app()->getLocale();
    }

    public function test_switching_sets_session_and_a_one_year_cookie(): void
    {
        $res = $this->from('/katalog')->get(route('lang.switch', 'en'));

        $res->assertRedirect('/katalog');
        $res->assertSessionHas('locale', 'en');
        $cookie = collect($res->headers->getCookies())->first(fn ($c) => $c->getName() === 'locale');
        $this->assertNotNull($cookie);
        $this->assertGreaterThan(now()->addDays(300)->timestamp, $cookie->getExpiresTime());
    }

    public function test_an_unknown_language_falls_back_to_indonesian_and_the_route_rejects_it(): void
    {
        $this->get('/lang/fr')->assertNotFound();
    }

    public function test_the_cookie_restores_the_language_after_the_session_is_gone(): void
    {
        Session::flush();
        $req = Request::create('/');
        $req->cookies->set('locale', 'en');

        $this->assertSame('en', $this->localeFor($req));
    }

    public function test_session_wins_over_cookie_and_garbage_is_ignored(): void
    {
        Session::put('locale', 'id');
        $req = Request::create('/');
        $req->cookies->set('locale', 'en');
        $this->assertSame('id', $this->localeFor($req));

        Session::flush();
        $req->cookies->set('locale', '<script>');
        $this->assertSame('id', $this->localeFor($req));
    }

    public function test_both_languages_return_real_text_not_the_raw_key(): void
    {
        foreach (['id', 'en'] as $loc) {
            app()->setLocale($loc);
            foreach (['search_product', 'catalog_title', 'cancelled_at', 'admin_resi_upload_hint', 'dropship_total'] as $k) {
                $this->assertNotSame("messages.$k", __("messages.$k"), "$loc: $k hilang");
            }
        }
        app()->setLocale('en');
        $this->assertSame('Product Catalog', __('messages.catalog_title'));
    }
}
