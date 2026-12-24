<?php

namespace Tests\Feature\Api;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class ApiAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesSeeder::class);
    }

    public function test_registration_returns_a_json_reader_account(): void
    {
        $readerRole = Role::query()->where('slug', 'reader')->firstOrFail();

        $this->postJson('/api/register', [
            'name' => 'API Reader',
            'email' => 'api-reader@example.com',
            'password' => 'password-123',
            'password_confirmation' => 'password-123',
        ])
            ->assertCreated()
            ->assertJsonPath('message', 'Регистрация завершена.')
            ->assertJsonPath('user.email', 'api-reader@example.com')
            ->assertJsonMissingPath('user.password');

        $this->assertDatabaseHas('users', [
            'email' => 'api-reader@example.com',
            'role_id' => $readerRole->id,
        ]);
    }

    public function test_login_returns_a_bearer_token_that_logout_revokes(): void
    {
        $moderatorRole = Role::query()->where('slug', 'moderator')->firstOrFail();
        $user = User::factory()->create([
            'email' => 'api-moderator@example.com',
            'password' => 'password-123',
            'role_id' => $moderatorRole->id,
        ]);

        $login = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'password-123',
        ])
            ->assertOk()
            ->assertJsonPath('token_type', 'Bearer')
            ->assertJsonPath('user.email', $user->email);
        $token = $login->json('access_token');

        $this->withToken($token)
            ->postJson('/api/logout')
            ->assertOk()
            ->assertJsonPath('message', 'Выход выполнен.');

        $this->assertDatabaseCount('personal_access_tokens', 0);
        Auth::forgetGuards();
        $this->withToken($token)->getJson('/api/news')->assertUnauthorized();
    }

    public function test_invalid_credentials_return_unauthorized_json(): void
    {
        $this->postJson('/api/login', [
            'email' => 'missing@example.com',
            'password' => 'wrong-password',
        ])
            ->assertUnauthorized()
            ->assertJsonPath('message', 'Неверный email или пароль.');
    }
}
