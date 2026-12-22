<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ChatIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guest_landing_page_is_the_auth_entry_point_and_chat_requires_login(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Create your account')
            ->assertSee('Welcome back');

        $this->getJson('/api/history')->assertUnauthorized();
        $this->postJson('/api/chat', ['message' => 'Hello'])->assertUnauthorized();
    }

    public function test_registration_signs_in_the_user_and_saves_the_first_user_as_admin(): void
    {
        $this->from('/?mode=register')->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'is_admin' => true,
        ]);
    }

    public function test_authenticated_chat_is_sent_to_groq_and_saved_for_that_user(): void
    {
        config([
            'services.groq.api_key' => 'test-key',
            'services.groq.model' => 'openai/gpt-oss-20b',
        ]);
        Http::fake([
            'api.groq.com/openai/v1/chat/completions' => Http::response([
                'choices' => [[
                    'message' => ['content' => "## Summary\n**Hello**, *friend*.\n\n- First item\n- Visit [Groq](https://groq.com)\n\n```php\n\$answer = 'ok';\n```"],
                ]],
            ]),
        ]);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson('/api/chat', ['message' => 'Hello'])
            ->assertOk()
            ->assertJsonPath('reply', "Summary\nHello, friend.\n\n• First item\n• Visit Groq (https://groq.com)\n\n\$answer = 'ok';");

        $this->assertDatabaseHas('chats', [
            'user_id' => $user->id,
            'message' => 'Hello',
            'reply' => "Summary\nHello, friend.\n\n• First item\n• Visit Groq (https://groq.com)\n\n\$answer = 'ok';",
        ]);

        $this->actingAs($user)
            ->getJson('/api/history')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.message', 'Hello');

        Http::assertSent(fn ($request) => $request->hasHeader('Authorization', 'Bearer test-key')
            && $request->url() === 'https://api.groq.com/openai/v1/chat/completions'
            && $request['model'] === 'openai/gpt-oss-20b'
            && $request['messages'][1] === ['role' => 'user', 'content' => 'Hello']);
    }

    public function test_chat_history_and_deletion_are_scoped_to_the_signed_in_user(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $chat = $owner->chats()->create(['message' => 'Private question', 'reply' => 'Private answer']);

        $this->actingAs($otherUser)
            ->getJson('/api/history')
            ->assertOk()
            ->assertExactJson([]);

        $this->actingAs($otherUser)
            ->deleteJson("/api/chat/{$chat->id}")
            ->assertNotFound();

        $this->assertDatabaseHas('chats', ['id' => $chat->id]);

        $this->actingAs($owner)
            ->deleteJson("/api/chat/{$chat->id}")
            ->assertOk()
            ->assertJson(['ok' => true]);

        $this->assertDatabaseMissing('chats', ['id' => $chat->id]);
    }
}
