<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_page_is_available(): void
    {
        $this->get(route('auth.create'))->assertOk()->assertSee('_token', false);
    }

    public function test_registration_returns_validated_public_data_without_password(): void
    {
        $response = $this->postJson(route('auth.registration'), [
            'name' => 'Иван Иванов',
            'email' => 'ivan@example.com',
            'password' => 'secure-password',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.name', 'Иван Иванов')
            ->assertJsonPath('data.email', 'ivan@example.com')
            ->assertJsonMissingPath('data.password');
    }

    public function test_registration_rejects_invalid_data(): void
    {
        $this->postJson(route('auth.registration'), [
            'name' => '',
            'email' => 'invalid',
            'password' => 'short',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'password']);
    }
}
