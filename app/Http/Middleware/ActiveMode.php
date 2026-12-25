<?php

namespace App\Http\Middleware;

use App\Services\ModeService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ActiveMode
{
    public function __construct(
        protected ModeService $modeService
    ) {}

    /**
     * Handle an incoming request.
     *
     * This middleware:
     * 1. Checks if user is authenticated
     * 2. If $requiredMode is specified, validates user's active mode matches
     * 3. Injects mode info into request for easy access in controllers
     *
     * @param Request $request
     * @param Closure $next
     * @param string ...$requiredModes  mode yang diizinkan (satu atau lebih), mis. activeMode:affiliate,distributor
     * @return Response
     */
    public function handle(Request $request, Closure $next, string ...$requiredModes): Response
    {
        $user = auth()->user();

        // If no user, redirect to login
        if (!$user) {
            return redirect('/login');
        }

        // Halaman khusus mode (boleh beberapa mode, mis. activeMode:affiliate,distributor)
        if ($requiredModes) {
            $currentMode = $this->modeService->effectiveMode($user);

            // Akun dengan satu profil tidak punya alasan sah berada di mode customer (menu customer disembunyikan
            // untuknya), mis. akun lama yang modenya belum terisi: langsung setel ke satu-satunya profil itu.
            if ($currentMode === 'customer') {
                $profiles = array_values(array_diff($this->modeService->getAvailableModes($user), ['customer']));
                if (count($profiles) === 1 && in_array($profiles[0], $requiredModes, true)) {
                    $this->modeService->setActiveMode($user, $profiles[0]);
                    $currentMode = $profiles[0];
                }
            }

            if (!in_array($currentMode, $requiredModes, true)) {
                // Akun tidak punya hak atas mode itu sama sekali: bukan soal switch, halaman ini bukan untuknya
                $reachable = array_filter($requiredModes, fn ($m) => $this->modeService->canAccessMode($user, $m));

                // Akun bertier distributor yang record distributor-nya belum ada diperbaiki otomatis oleh
                // controller dashboard distributor (bukan 403), jadi tetap diteruskan ke sana.
                $needsDistributorRepair = !$reachable && $currentMode === 'customer'
                    && in_array('distributor', $requiredModes, true)
                    && ($user->affiliate->tier ?? null) === 'distributor';

                if (!$reachable && !$needsDistributorRepair) {
                    abort(403, 'Halaman ini bukan untuk akun Anda.');
                }

                if ($reachable) {
                    $modeInfo = $this->modeService->getModeInfo(reset($reachable));

                    session(['intend_url' => $request->fullUrl()]);

                    return redirect()
                        ->route('mode.switcher')
                        ->with('error', "Akses ditolak. Anda perlu switch ke mode {$modeInfo['label']} untuk mengakses halaman ini.");
                }
            }
        }

        $currentMode = $this->modeService->effectiveMode($user);
        $modeInfo = $this->modeService->getModeInfo($currentMode);

        $request->merge([
            'active_mode' => $currentMode,
            'mode_info' => $modeInfo,
            'can_earn_commission' => $modeInfo['can_earn_commission'] ?? false,
        ]);

        // Also set session for views/helpers
        session(['active_mode' => $currentMode]);

        return $next($request);
    }
}
