<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_players_can_register_and_receive_token(): void
    {
        $payload = [
            'handle' => 'pilot'.rand(1, 1000),
            'email' => 'pilot'.rand(1, 1000).'@example.com',
            'password' => 'password123',
        ];

        $response = $this->postJson('/api/auth/register', $payload);

        $response->assertCreated()
            ->assertJsonStructure(['token', 'user' => ['id', 'handle', 'credits']]);

        $this->assertDatabaseHas('users', ['handle' => $payload['handle']]);
    }
}

