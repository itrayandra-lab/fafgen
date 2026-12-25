<?php

namespace Tests\Feature;

use Database\Seeders\MiraniCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\UsesMysql;
use Tests\TestCase;

class FafraAssistantTest extends TestCase
{
    use RefreshDatabase, UsesMysql;

    public function test_assistant_answers_from_the_catalog_without_an_ai_provider(): void
    {
        config(['fafra.enabled' => true, 'services.ai.groq_api_key' => null, 'services.ai.deepseek_api_key' => null]);
        $this->seed(MiraniCatalogSeeder::class);

        $response = $this->postJson('/chat/send', ['message' => 'Kulitku mudah berjerawat'])->assertOk();

        $this->assertStringContainsString('Acne Care', $response->json('assistant_message.content'));
        $this->assertNotEmpty($response->json('assistant_message.products'));
        foreach ($response->json('assistant_message.products') as $product) {
            $this->get('/store/produk/'.$product['slug'])->assertOk();
        }
    }
}
