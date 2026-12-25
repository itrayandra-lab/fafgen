<?php

namespace App\Http\Controllers;

use App\Services\ModeService;
use Illuminate\Http\Request;

class ModeController extends Controller
{
    public function __construct(
        protected ModeService $modeService
    ) {}

    /**
     * Switch user's active mode
     *
     * POST /mode/{mode}
     *
     * @param string $mode
     * @return \Illuminate\Http\RedirectResponse
     */
    public function switch(string $mode)
    {
        $user = auth()->user();

        // Validate mode is valid
        if (!$this->modeService->isValidMode($mode)) {
            return back()->with('error', __('messages.mode_invalid'));
        }

        // Check if user can access this mode
        if (!$this->modeService->canAccessMode($user, $mode)) {
            return back()->with('error', __('messages.mode_no_access'));
        }

        $this->modeService->setActiveMode($user, $mode);

        // Refresh user instance to get updated mode
        $user->refresh();

        $redirectUrl = $this->modeService->getDashboardUrl($mode, $user);

        $modeInfo = $this->modeService->getModeInfo($mode);

        return redirect($redirectUrl)
            ->with('success', __('messages.mode_switched', ['mode' => $modeInfo['label']]));
    }

    /**
     * Show mode switcher page
     *
     * GET /mode/switcher
     *
     * @return \Illuminate\View\View
     */
    public function switcher()
    {
        $user = auth()->user();
        $availableModes = $this->modeService->getAvailableModesWithInfo($user);
        $currentMode = $this->modeService->getCurrentMode($user);

        $modeService = $this->modeService;

        return view('mode.switcher', compact('availableModes', 'currentMode', 'modeService'));
    }
}
