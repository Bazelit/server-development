<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ArticleView;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ArticleViewTrackingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesSeeder::class);
    }

    public function test_successful_authenticated_article_views_are_recorded(): void
    {
        $reader = $this->userWithRole('reader');
        $article = Article::factory()->create();
        $url = route('articles.show', $article);
        Sanctum::actingAs($reader);

        $this->get($url)->assertOk();

        $this->assertDatabaseHas('article_views', ['url' => $url]);
    }

    public function test_guest_article_requests_are_not_recorded(): void
    {
        $article = Article::factory()->create();

        $this->get(route('articles.show', $article))
            ->assertRedirect(route('login'));

        $this->assertSame(0, ArticleView::query()->count());
    }

    private function userWithRole(string $slug): User
    {
        $role = Role::query()->where('slug', $slug)->firstOrFail();

        return User::factory()->create(['role_id' => $role->id]);
    }
}
