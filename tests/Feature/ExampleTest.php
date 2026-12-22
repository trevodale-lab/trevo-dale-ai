<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $this->withoutVite();

        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_forwarded_https_is_used_for_generated_urls(): void
    {
        $this->withoutVite();

        $this->withHeaders([
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-Host' => 'trevo-dale-ai.onrender.com',
        ])->get('/')
            ->assertOk()
            ->assertSee('action="https://trevo-dale-ai.onrender.com/login"', false)
            ->assertSee('action="https://trevo-dale-ai.onrender.com/register"', false);
    }
}
