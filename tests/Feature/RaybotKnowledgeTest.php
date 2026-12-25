<?php

namespace Tests\Feature;

use App\Services\AiChatService;
use App\Services\RaybotKnowledge;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RaybotKnowledgeTest extends TestCase
{
    public function test_knowledge_follows_the_admin_level_settings_and_hides_internal_things(): void
    {
        $text = RaybotKnowledge::text();

        $this->assertStringContainsString(\App\Services\AffiliateRates::summary(), $text);
        $this->assertStringContainsString('26 sampai 25', $text);
        $this->assertStringContainsString('Kode Undangan Tim', $text);
        $this->assertStringNotContainsString('33a73dbf', $text);                 // tidak ada kunci/rahasia
        $this->assertStringNotContainsString('wa.raycorpgroup', $text);
        $this->assertStringNotContainsString('20%', $text);                       // angka distributor tidak dibagikan
    }

    public function test_admin_edits_replace_the_default_and_placeholders_still_fill_in(): void
    {
        \Illuminate\Support\Facades\Schema::create('site_settings', function (\Illuminate\Database\Schema\Blueprint $t) {
            $t->id();
            $t->string('key')->unique();
            $t->text('value')->nullable();
            $t->string('group')->nullable();
            $t->string('description')->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        $this->assertStringContainsString('BELANJA', RaybotKnowledge::text());   // bawaan

        \App\Models\SiteSetting::create(['key' => RaybotKnowledge::SETTING_KEY, 'value' => 'Teks admin: {{LEVELS}} mulai {{START}}', 'is_active' => true]);

        $text = RaybotKnowledge::text();
        $this->assertStringStartsWith('Teks admin:', $text);
        $this->assertStringContainsString(\App\Services\AffiliateRates::summary(), $text);
        $this->assertStringNotContainsString('{{LEVELS}}', $text);
    }

    public function test_the_system_prompt_sent_to_the_model_contains_the_knowledge(): void
    {
        config(['services.ai.groq_api_key' => 'k']);
        $sent = null;
        Http::fake(function ($request) use (&$sent) {
            $sent = $request['messages'][0]['content'];
            return Http::response(['choices' => [['message' => ['content' => 'Halo!']]]]);
        });

        (new AiChatService())->chat([], 'bagaimana cara jadi affiliate?', [], []);

        $this->assertStringContainsString('PENGETAHUAN RAYLIFE', $sent);
        $this->assertStringContainsString('Link Undangan Tim', $sent);
        $this->assertStringNotContainsString('{{KNOWLEDGE}}', $sent);
    }
}
