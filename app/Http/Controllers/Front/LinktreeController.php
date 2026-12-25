<?php

namespace App\Http\Controllers\Front;

use App\Models\LinktreePage;

class LinktreeController extends \App\Http\Controllers\Controller
{
    public function show(string $slug)
    {
        $page = LinktreePage::where('slug', $slug)
            ->where('is_active', true)
            ->with(['activeLinks.product', 'affiliate.user'])
            ->firstOrFail();

        return view('linktree.show', compact('page'));
    }
}
