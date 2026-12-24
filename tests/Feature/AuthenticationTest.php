<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesSeeder::class);
    }

    public function test_registration_validates_data_hashes_password_and_redirects_to_login(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('_token', false);

        $this->from(route('register'))
            ->post(route('register.store'), [
                'name' => '',
                'email' => 'not-an-email',
                'password' => 'short',
                'password_confirmation' => 'different',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors(['name', 'email', 'password']);

        $this->post(route('register.store'), [
            'name' => 'Иван Иванов',
            'email' => 'ivan@example.com',
            'password' => 'secure-password',
            'password_confirmation' => 'secure-password',
        ])->assertRedirect(route('login'))
            ->assertSessionHas('status');

        $user = User::query()->where('email', 'ivan@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('secure-password', $user->password));
        $this->assertSame('reader', $user->role->slug);
    }

    public function test_login_creates_session_and_sanctum_token(): void
    {
        $user = User::factory()->create([
            'email' => 'ivan@example.com',
            'password' => 'secure-password',
            'role_id' => Role::query()->where('slug', 'reader')->value('id'),
        ]);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('_token', false);

        $this->post(route('login.store'), [
            'email' => 'ivan@example.com',
            'password' => 'secure-password',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_id' => $user->id,
            'name' => 'web-session',
        ]);

        $this->get(route('articles.index'))->assertOk();
    }

    public function test_login_rejects_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'ivan@example.com',
            'password' => 'secure-password',
        ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'ivan@example.com',
                'password' => 'wrong-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest('web');
    }

    public function test_news_routes_require_sanctum_authentication(): void
    {
        $this->get(route('articles.index'))->assertRedirect(route('login'));
        $this->post(route('articles.store'), [
            'title' => 'Гостевая новость',
            'content' => 'Пользователь не должен её создать.',
        ])->assertRedirect(route('login'));
    }

    public function test_a_bearer_token_can_access_protected_news(): void
    {
        $user = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'reader')->value('id'),
        ]);
        $token = $user->createToken('test-client')->plainTextToken;

        $this->withToken($token)
            ->getJson(route('articles.index'))
            ->assertOk();
    }

    public function test_logout_revokes_token_and_ends_session(): void
    {
        $user = User::factory()->create([
            'email' => 'ivan@example.com',
            'password' => 'secure-password',
            'role_id' => Role::query()->where('slug', 'reader')->value('id'),
        ]);

        $this->post(route('login.store'), [
            'email' => 'ivan@example.com',
            'password' => 'secure-password',
        ])->assertRedirect(route('home'));

        $csrfTokenBeforeLogout = session()->token();

        $this->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertNotSame($csrfTokenBeforeLogout, session()->token());
        $this->assertGuest('web');
        $this->assertDatabaseMissing('personal_access_tokens', [
            'tokenable_id' => $user->id,
            'name' => 'web-session',
        ]);

        Auth::forgetGuards();
        $this->get(route('articles.index'))->assertRedirect(route('login'));
    }
}
