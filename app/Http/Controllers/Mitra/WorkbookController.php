<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\Fafra\Prospect;
use App\Models\Fafra\Tier;
use App\Models\Fafra\WorkbookEntry;
use App\Models\User\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class WorkbookController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user()->load('affiliate.parent.user');

        return view('member.fafra.workbook', [
            'user' => $user,
            'rank' => Tier::where('level', $user->affiliate->rank_level)->value('name'),
            'sponsor' => $user->affiliate->parent?->user?->name,
            'entries' => WorkbookEntry::where('user_id', $user->id)->pluck('value', 'key'),
            'days' => $this->days($user),
            'own' => $this->tally([$user->id])[$user->id] ?? null,
            'team' => $this->team($user),
        ]);
    }

    public function save(Request $request)
    {
        $keys = collect(['scripts', 'story', 'plan'])->flatMap(fn ($s) => array_keys(config("workbook.{$s}.fields")));
        $data = $request->validate($keys->mapWithKeys(fn ($k) => [$k => 'nullable|string|max:3000'])->all());

        foreach ($data as $key => $value) {
            $where = ['user_id' => $request->user()->id, 'key' => $key];
            filled($value)
                ? WorkbookEntry::updateOrCreate($where, ['value' => $value])
                : WorkbookEntry::where($where)->delete();
        }

        return back()->with('success', 'Buku kerja disimpan.');
    }

    /** Hari kerja (Senin-Jumat) sejak bergabung, beserta jumlah prospek yang dicatat dan dihubungi. */
    private function days(User $user): array
    {
        $day = CarbonImmutable::parse($user->created_at)->startOfDay();
        $rows = Prospect::where('user_id', $user->id)->get(['created_at', 'contacted_at']);
        $added = $rows->countBy(fn ($p) => $p->created_at->toDateString());
        $contacted = $rows->whereNotNull('contacted_at')->countBy(fn ($p) => $p->contacted_at->toDateString());

        $days = [];
        while (count($days) < (int) config('workbook.work_days')) {
            if (! $day->isWeekend()) {
                $key = $day->toDateString();
                $days[] = ['date' => $day, 'added' => $added[$key] ?? 0, 'contacted' => $contacted[$key] ?? 0];
            }
            $day = $day->addDay();
        }

        return $days;
    }

    /** Ya = membeli, Tidak = tidak berminat. */
    private function tally(array $userIds): array
    {
        return Prospect::whereIn('user_id', $userIds)->get(['user_id', 'status', 'contacted_at'])->groupBy('user_id')
            ->map(fn ($r) => [
                'total' => $r->count(),
                'contacted' => $r->whereNotNull('contacted_at')->count(),
                'yes' => $r->where('status', 'won')->count(),
                'no' => $r->where('status', 'lost')->count(),
            ])->all();
    }

    /** Hanya angka rekrut langsung; nama prospek milik mereka tidak dibuka. */
    private function team(User $user): array
    {
        $recruits = User::whereHas('affiliate', fn ($q) => $q->where('parent_id', $user->affiliate->id))->orderBy('name')->get(['id', 'name']);
        $tally = $this->tally($recruits->pluck('id')->all());

        return $recruits->map(fn ($r) => ['name' => $r->name] + ($tally[$r->id] ?? ['total' => 0, 'contacted' => 0, 'yes' => 0, 'no' => 0]))->all();
    }
}
