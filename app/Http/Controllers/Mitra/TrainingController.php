<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\Fafra\Note;
use App\Models\Fafra\Prospect;
use App\Models\Fafra\Task;
use App\Services\Fafra\GuideService;
use App\Services\Fafra\Plan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TrainingController extends Controller
{
    /** Catatan orang lain dianggap tidak ada. */
    private function own(Model $record, Request $request): void
    {
        abort_unless((int) $record->user_id === (int) $request->user()->id, 404);
    }

    public function today(Request $request)
    {
        $uid = $request->user()->id;
        $mine = Prospect::where('user_id', $uid);
        $addedToday = (clone $mine)->whereDate('created_at', today())->count();

        return view('member.fafra.today', [
            'target' => Plan::int('daily_prospect_target'),
            'added' => $addedToday,
            'contacted' => (clone $mine)->whereDate('contacted_at', today())->count(),
            'waiting' => (clone $mine)->where('status', 'new')->count(),
            'followUps' => (clone $mine)->where('status', 'follow_up')->whereDate('follow_up_on', '<=', today())->orderBy('follow_up_on')->get(),
            'tasks' => Task::where('user_id', $uid)
                ->where(fn ($q) => $q->where(fn ($w) => $w->whereNull('done_at'))->orWhereDate('done_at', today()))
                ->orderBy('done_at')->orderBy('due_on')->get(),
        ]);
    }

    public function storeTask(Request $request)
    {
        $data = $request->validate(['title' => 'required|string|max:160', 'due_on' => 'required|date|after_or_equal:today']);
        Task::create($data + ['user_id' => $request->user()->id]);

        return back()->with('success', 'Tugas ditambahkan.');
    }

    public function toggleTask(Request $request, Task $task)
    {
        $this->own($task, $request);
        $task->update(['done_at' => $task->done_at ? null : now()]);

        return back();
    }

    public function deleteTask(Request $request, Task $task)
    {
        $this->own($task, $request);
        $task->delete();

        return back()->with('success', 'Tugas dihapus.');
    }

    public function prospects(Request $request)
    {
        $status = $request->query('status');

        return view('member.fafra.prospects', [
            'status' => $status,
            'prospects' => Prospect::where('user_id', $request->user()->id)
                ->when(is_string($status) && isset(Prospect::STATUSES[$status]), fn ($q) => $q->where('status', $status))
                ->latest()->paginate(20)->withQueryString(),
        ]);
    }

    public function storeProspect(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'phone' => ['nullable', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'note' => 'nullable|string|max:500',
            'email' => 'nullable|email|max:120',
            'social' => 'nullable|string|max:120',
            'circle' => 'nullable|string|max:60',
        ]);
        Prospect::create($data + ['user_id' => $request->user()->id]);

        return back()->with('success', 'Prospek dicatat.');
    }

    public function updateProspect(Request $request, Prospect $prospect)
    {
        $this->own($prospect, $request);
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Prospect::STATUSES))],
            'follow_up_on' => 'nullable|date|after_or_equal:today',
        ]);

        // Belum bisa dihubungi: selalu ada tanggal follow up, bawaan besok.
        $data['follow_up_on'] = $data['status'] === 'follow_up' ? ($data['follow_up_on'] ?? today()->addDay()) : null;
        if (in_array($data['status'], ['contacted', 'won', 'lost'], true)) {
            $data['contacted_at'] = now();
        }
        $prospect->update($data);

        return back()->with('success', 'Prospek diperbarui.');
    }

    public function deleteProspect(Request $request, Prospect $prospect)
    {
        $this->own($prospect, $request);
        $prospect->delete();

        return back()->with('success', 'Prospek dihapus.');
    }

    public function notes(Request $request)
    {
        return view('member.fafra.notes', ['notes' => Note::where('user_id', $request->user()->id)->latest()->paginate(15)]);
    }

    public function storeNote(Request $request)
    {
        $data = $request->validate(['title' => 'required|string|max:160', 'body' => 'required|string|max:5000']);
        Note::create($data + ['user_id' => $request->user()->id]);

        return back()->with('success', 'Catatan disimpan.');
    }

    public function deleteNote(Request $request, Note $note)
    {
        $this->own($note, $request);
        $note->delete();

        return back()->with('success', 'Catatan dihapus.');
    }

    public function guide()
    {
        return view('member.fafra.guide', ['question' => null, 'answer' => null, 'sections' => collect(), 'dibales' => setting('dibales_url')]);
    }

    public function ask(Request $request, GuideService $guide)
    {
        $question = $request->validate(['question' => 'required|string|min:3|max:300'])['question'];
        $sections = $guide->search($question);

        return view('member.fafra.guide', [
            'question' => $question,
            'sections' => $sections,
            'answer' => $guide->summarize($question, $sections),
            'dibales' => setting('dibales_url'),
        ]);
    }
}
