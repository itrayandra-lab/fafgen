<?php

namespace App\Services\Fafra;

use App\Models\Fafra\GuideSection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Tanya jawab buku panduan. Jawaban hanya dari isi buku: tanpa kunci AI, bagian yang
 * paling cocok ditampilkan apa adanya; dengan kunci AI, bagian itu dirangkum.
 * Yang dikirim ke penyedia AI hanya pertanyaan dan isi buku.
 */
class GuideService
{
    private const STOPWORDS = ['yang', 'dan', 'atau', 'apa', 'saja', 'bagaimana', 'gimana', 'cara', 'untuk', 'dari', 'ini', 'itu', 'saya', 'kalau', 'bisa', 'dengan', 'ada', 'berapa'];

    public function search(string $question): Collection
    {
        $words = collect(preg_split('/[^\p{L}\p{N}]+/u', Str::lower($question), -1, PREG_SPLIT_NO_EMPTY))
            ->filter(fn ($w) => mb_strlen($w) > 2 && ! in_array($w, self::STOPWORDS, true))->unique();

        return GuideSection::orderBy('sort')->get()
            ->map(function (GuideSection $s) use ($words) {
                $title = Str::lower($s->title);
                $body = Str::lower($s->body);
                $s->score = $words->sum(fn ($w) => (str_contains($title, $w) ? 3 : 0) + (str_contains($body, $w) ? 1 : 0));

                return $s;
            })
            ->where('score', '>', 0)->sortByDesc('score')->take(3)->values();
    }

    public function summarize(string $question, Collection $sections): ?string
    {
        $provider = setting('ai_provider', 'deepseek') === 'openai' ? 'openai' : 'deepseek';
        $key = setting("{$provider}_api_key") ?: config("services.ai.{$provider}_api_key");
        if (! $key || $sections->isEmpty()) {
            return null;
        }
        $url = $provider === 'openai'
            ? 'https://api.openai.com/v1/chat/completions'
            : rtrim(setting('deepseek_base_url') ?: 'https://api.deepseek.com', '/').'/chat/completions';
        $book = $sections->map(fn ($s) => "## {$s->title}\n{$s->body}")->implode("\n\n");

        try {
            $response = Http::withToken($key)->timeout(25)->post($url, [
                'model' => setting("{$provider}_model") ?: ($provider === 'openai' ? 'gpt-4o-mini' : 'deepseek-chat'),
                'temperature' => 0.2,
                'max_tokens' => 500,
                'messages' => [
                    ['role' => 'system', 'content' => "Jawab pertanyaan member HANYA dari BUKU PANDUAN. Kalau tidak ada di buku, katakan belum ada di buku panduan. Jangan menjanjikan penghasilan atau klaim medis. Jawab singkat dalam bahasa Indonesia.\n\nBUKU PANDUAN\n{$book}"],
                    ['role' => 'user', 'content' => $question],
                ],
            ]);

            return $response->successful() ? $response->json('choices.0.message.content') : null;
        } catch (\Throwable $e) {
            Log::warning('GuideService: '.$e->getMessage());

            return null;
        }
    }
}
