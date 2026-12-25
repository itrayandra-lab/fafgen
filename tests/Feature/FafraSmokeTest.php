<?php

namespace Tests\Feature;

use App\Models\User\User;
use Database\Seeders\FafraContentSeeder;
use Database\Seeders\FafraDemoSeeder;
use Database\Seeders\FafraRankSeeder;
use Database\Seeders\MiraniCatalogSeeder;
use Database\Seeders\ShippingMethodSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use Tests\Concerns\UsesMysql;
use Tests\TestCase;

/** Membuka semua halaman GET sebagai tiap peran; tidak boleh ada yang error di server. */
class FafraSmokeTest extends TestCase
{
    use RefreshDatabase, UsesMysql;

    public function test_every_page_opens_without_server_error_for_every_role(): void
    {
        Http::fake();
        $this->app['env'] = 'local'; // FafraDemoSeeder hanya mau jalan di lokal
        $this->seed([FafraRankSeeder::class, ShippingMethodSeeder::class, MiraniCatalogSeeder::class, FafraContentSeeder::class, FafraDemoSeeder::class]);
        $this->app['env'] = 'testing';

        $params = ['page' => 'faq'];
        $uris = [];
        foreach (Route::getRoutes() as $route) {
            $uri = $route->uri();
            if (! in_array('GET', $route->methods(), true) || preg_match('#logout|auth/|callback|webhook|^_|sanctum|storage|horizon|telescope|boost#', $uri)) {
                continue;
            }
            preg_match_all('#\{(\w+)\??\}#', $uri, $found);
            foreach ($found[1] as $name) {
                $value = str_starts_with($uri, 'artikel/') ? 'double-cleansing'
                    : (str_starts_with($uri, 'store/') && $name === 'slug' ? 'mirani-acne-care-mild-cleanser' : ($params[$name] ?? null));
                if ($value === null) {
                    continue 2;
                }
                $uri = preg_replace('#\{'.$name.'\??\}#', $value, $uri);
            }
            $uris[] = '/'.ltrim($uri, '/');
        }

        $broken = [];
        foreach ([null, 'rina', 'dina', 'karyawan', 'dropship', 'admin-demo'] as $who) {
            foreach ($uris as $uri) {
                $this->app['auth']->forgetGuards();
                $this->flushSession();
                $test = $who ? $this->actingAs(User::where('username', $who)->firstOrFail()) : $this;
                $response = $test->get($uri);
                if ($response->getStatusCode() >= 500) {
                    $broken[$uri.' ['.($who ?? 'tamu').']'] = mb_substr($response->exception?->getMessage() ?? (string) $response->getStatusCode(), 0, 180);
                }
            }
        }

        $this->assertGreaterThan(40, count($uris));
        $this->assertSame([], $broken);
    }
}
