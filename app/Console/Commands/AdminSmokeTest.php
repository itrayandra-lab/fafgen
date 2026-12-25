<?php

namespace App\Console\Commands;

use App\Models\Affiliate\Affiliate;
use App\Models\Distributor\Distributor;
use App\Models\User\User;
use App\Services\AffiliateRates;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

/**
 * Membuka setiap halaman admin (route GET) sebagai admin dan melaporkan yang error.
 *
 * Aman dijalankan di database lokal: semua data uji dibuat di dalam satu transaksi yang selalu dibatalkan,
 * dan panggilan ke layanan luar (Midtrans, Komerce) dipalsukan. Halaman yang butuh data tetapi tabelnya
 * kosong dilewati, bukan dianggap gagal.
 */
class AdminSmokeTest extends Command
{
    protected $signature = 'admin:smoke {--force : jalankan juga di production}';

    protected $description = 'Buka semua halaman admin dan laporkan yang error (data uji dibatalkan setelahnya)';

    /** Halaman yang sengaja tidak dibuka: butuh sesi tamu, atau hanya mengunduh berkas. */
    private const SKIP = [
        'admin/login' => 'halaman tamu',
        'admin/dropship-orders/{id}/download-resi' => 'unduhan berkas',
    ];

    /** Variasi tambahan untuk halaman daftar yang punya filter. */
    private const VARIANTS = [
        'admin/affiliates' => ['?status=inactive', '?tier=distributor', '?agent_tier=basic', '?search=a'],
        'admin/orders' => ['?status=confirmed', '?status=shipped', '?status=pending_payment', '?kirim=ambil', '?kirim=kurir', '?kirim=ambil&status=confirmed', '?kirim=kurir&status=shipped'],
        'admin/verification' => ['?status=submitted', '?status=verified'],
        'admin/notifications' => ['?category=pembayaran'],
        'admin/users' => ['?search=a'],
    ];

    private ?\Throwable $lastError = null;

    public function handle(): int
    {
        if (app()->environment('production') && !$this->option('force')) {
            $this->error('Perintah ini hanya untuk lokal. Tambahkan --force bila benar-benar perlu di production.');

            return self::FAILURE;
        }

        // Error 500 dirender jadi halaman HTML; tangkap penyebab aslinya dari handler
        app(\Illuminate\Contracts\Debug\ExceptionHandler::class)->reportable(function (\Throwable $e) {
            $this->lastError = $e;
        })->stop();

        Http::fake();   // tidak ada panggilan sungguhan ke Midtrans/Komerce/WhatsApp

        $failures = [];
        $checked = 0;
        $skipped = [];

        DB::beginTransaction();
        try {
            $this->makeFixtures();
            auth()->login($this->admin());
            $http = app(\Illuminate\Contracts\Http\Kernel::class);

            foreach ($this->adminRoutes() as $route) {
                $uri = $route->uri();
                if (isset(self::SKIP[$uri])) {
                    $skipped[] = "{$uri} ({$this->skipReason($uri)})";
                    continue;
                }

                $path = $this->fill($route);
                if ($path === null) {
                    $skipped[] = "{$uri} (belum ada datanya)";
                    continue;
                }

                foreach (array_merge([''], self::VARIANTS[$uri] ?? []) as $query) {
                    $checked++;
                    [$code, $note] = $this->hit($http, '/' . $path . $query);
                    $ok = is_int($code) && $code < 500;
                    $this->line(sprintf('  %s %-58s %s%s', $ok ? '<info>OK</info> ' : '<error>GAGAL</error>', '/' . $path . $query, $code, $note));
                    if (!$ok) {
                        $failures[] = '/' . $path . $query . ' : ' . $note;
                    }
                }
            }
        } finally {
            DB::rollBack();
        }

        $this->newLine();
        $this->line("Diperiksa: {$checked} halaman. Dilewati: " . count($skipped));
        foreach ($skipped as $s) {
            $this->line("  - {$s}");
        }

        if ($failures) {
            $this->newLine();
            $this->error(count($failures) . ' halaman bermasalah:');
            foreach ($failures as $f) {
                $this->line("  {$f}");
            }

            return self::FAILURE;
        }

        $this->info('Semua halaman admin terbuka tanpa error.');

        return self::SUCCESS;
    }

    private function skipReason(string $uri): string
    {
        return self::SKIP[$uri];
    }

    /** @return \Illuminate\Support\Collection<int, Route> */
    private function adminRoutes()
    {
        return collect(app('router')->getRoutes()->getRoutes())
            ->filter(fn (Route $r) => in_array('GET', $r->methods(), true) && str_starts_with($r->uri(), 'admin'))
            ->sortBy(fn (Route $r) => $r->uri())
            ->values();
    }

    /** @return array{0:int|string,1:string} */
    private function hit($http, string $url): array
    {
        try {
            $this->lastError = null;
            $response = $http->handle(Request::create($url, 'GET'));
            $code = $response->getStatusCode();
            $note = $response->isRedirect() ? ' -> ' . $response->headers->get('Location') : '';
            if ($code >= 500) {
                $e = $this->lastError;
                $note = $e ? ' ' . get_class($e) . ': ' . substr($e->getMessage(), 0, 170) . ' @' . basename($e->getFile()) . ':' . $e->getLine() : ' (penyebab tidak tertangkap)';
            }

            return [$code, $note];
        } catch (\Throwable $e) {
            return ['ERR', get_class($e) . ': ' . substr($e->getMessage(), 0, 170) . ' @' . basename($e->getFile()) . ':' . $e->getLine()];
        }
    }

    /** Isi {parameter} route dengan data yang ada; null bila tidak ada datanya. */
    private function fill(Route $route): ?string
    {
        $path = $route->uri();
        if (!preg_match_all('/\{(\w+)\??\}/', $path, $m)) {
            return $path;
        }

        $models = $this->parameterModels($route);
        foreach ($m[1] as $name) {
            $value = match ($name) {
                'type' => 'ktp',
                default => $this->recordKey($route, $name, $models[$name] ?? null),
            };
            if ($value === null) {
                return null;
            }
            $path = preg_replace('/\{' . $name . '\??\}/', (string) $value, $path, 1);
        }

        return $path;
    }

    /** @return array<string,class-string<Model>> nama parameter => model, dibaca dari type-hint controller */
    private function parameterModels(Route $route): array
    {
        $out = [];
        try {
            $action = $route->getActionName();
            if (!str_contains($action, '@')) {
                return [];
            }
            [$class, $method] = explode('@', $action);
            foreach ((new \ReflectionMethod($class, $method))->getParameters() as $p) {
                $type = $p->getType();
                if ($type instanceof \ReflectionNamedType && !$type->isBuiltin() && is_subclass_of($type->getName(), Model::class)) {
                    $out[$p->getName()] = $type->getName();
                }
            }
        } catch (\Throwable) {
            // dibiarkan: parameter tanpa model dicari lewat nama
        }

        // Controller menerima {id} polos, atau methodnya belum ada: tebak model dari nama route (vouchers/{x} -> Voucher)
        if (preg_match('#([a-z-]+)/\{(\w+)\??\}#', $route->uri(), $m) && !isset($out[$m[2]])) {
            $guess = $this->guessModel($m[1]);
            if ($guess) {
                $out[$m[2]] = $guess;
            }
        }

        return $out;
    }

    /** Cari kelas model dari nama segmen route: "dropship-orders" -> DropshipOrder, "vouchers" -> Voucher. */
    private function guessModel(string $segment): ?string
    {
        static $classes = null;
        if ($classes === null) {
            $classes = [];
            $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(app_path('Models'), \FilesystemIterator::SKIP_DOTS));
            foreach ($iterator as $file) {
                if ($file->getExtension() === 'php') {
                    $relative = substr($file->getPathname(), strlen(app_path()) + 1, -4);
                    $class = 'App\\' . str_replace(['/', DIRECTORY_SEPARATOR], '\\', $relative);
                    if (class_exists($class) && is_subclass_of($class, Model::class)) {
                        $classes[strtolower(class_basename($class))] = $class;
                    }
                }
            }
        }

        $key = strtolower(str_replace('-', '', \Illuminate\Support\Str::singular($segment)));

        return $classes[$key] ?? null;
    }

    private function recordKey(Route $route, string $name, ?string $model): mixed
    {
        if (!$model) {
            return null;
        }

        try {
            $query = $model::query();
            // distributor adalah baris affiliate bertier distributor; halaman lain memakai affiliate biasa
            if ($model === Affiliate::class) {
                $query->where('tier', str_contains($route->uri(), 'distributors') ? 'distributor' : 'affiliate');
            }
            $record = $query->orderByDesc((new $model)->getKeyName())->first();

            return $record?->getRouteKey();
        } catch (\Throwable) {
            return null;
        }
    }

    private function admin(): User
    {
        return User::whereIn('role', ['admin', 'super_admin'])->first()
            ?? User::unguarded(fn () => User::create([
                'name' => 'Admin Uji', 'email' => 'admin-uji@example.test', 'username' => 'adminuji' . random_int(10, 99),
                'password' => bcrypt('x'), 'role' => 'admin',
            ]));
    }

    /** Affiliate aktif, nonaktif, dan distributor uji supaya halaman detailnya selalu punya data. */
    private function makeFixtures(): void
    {
        $internal = Distributor::getDefaultDistributor();

        $make = function (string $name, string $tier, string $status = 'active') use ($internal) {
            $user = User::unguarded(fn () => User::create([
                'name' => $name, 'email' => strtolower(str_replace(' ', '', $name)) . '@smoke.test',
                'username' => strtolower(str_replace(' ', '', $name)) . random_int(100, 999),
                'password' => bcrypt('x'), 'phone' => '62812' . random_int(1000000, 9999999), 'role' => 'user',
            ]));
            $affiliate = Affiliate::create([
                'user_id' => $user->id, 'distributor_id' => $internal?->id, 'parent_id' => null, 'tier' => $tier,
                'agent_tier' => AffiliateRates::startLevel(), 'referral_code' => Affiliate::generateReferralCode($name),
                'channel' => 'raylife', 'discount_percent' => 0, 'commission_rate' => 10, 'monthly_valid_sales' => 0,
                'status' => $status, 'verification_status' => Affiliate::VERIFICATION_PENDING,
            ]);

            return [$user, $affiliate];
        };

        $make('Smoke Affiliate', 'affiliate');
        $make('Smoke Nonaktif', 'affiliate', 'inactive');
        [$user] = $make('Smoke Distributor', 'distributor');
        Distributor::unguarded(fn () => Distributor::create([
            'user_id' => $user->id, 'referral_code' => Distributor::generateReferralCode('Smoke Distributor'),
            'status' => 'active', 'channel' => 'raylife',
        ]));
    }
}
