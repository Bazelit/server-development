<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ArticleCacheTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['cache.default' => 'database']);
        $this->seed(RolesSeeder::class);
    }

    public function test_index_caches_each_page_and_article_creation_forgets_cached_pages(): void
    {
        Queue::fake();

        $reader = $this->userWithRole('reader');
        $moderator = $this->userWithRole('moderator');
        Article::factory()->count(21)->create();
        Sanctum::actingAs($reader);

        foreach ([1, 2, 3] as $page) {
            $this->get(route('articles.index', ['page' => $page]))->assertOk();
            $this->assertTrue(Cache::has("articles.index.page.$page"));
        }

        Sanctum::actingAs($moderator);
        $this->post(route('articles.store'), [
            'title' => 'Статья после очистки кэша',
            'content' => 'Эта статья должна появиться после очистки кэша списка.',
        ])->assertRedirect();

        foreach ([1, 2, 3] as $page) {
            $this->assertFalse(Cache::has("articles.index.page.$page"));
        }
        $this->assertFalse(Cache::has('articles.index.cached_pages'));

        Sanctum::actingAs($reader);
        $this->get(route('articles.index'))
            ->assertOk()
            ->assertSee('Статья после очистки кэша');
    }

    public function test_recreated_page_is_invalidated_after_the_original_registry_ttl(): void
    {
        Queue::fake();
        Sanctum::actingAs($this->userWithRole('moderator'));
        Article::factory()->count(11)->create();

        $this->get(route('articles.index'))->assertOk();
        $this->travel(9)->minutes();
        $this->get(route('articles.index', ['page' => 2]))->assertOk();
        $this->travel(2)->minutes();
        $this->get(route('articles.index'))->assertOk();
        $this->travel(9)->minutes();
        $this->assertTrue(Cache::has('articles.index.page.1'));

        $this->post(route('articles.store'), [
            'title' => 'Статья после истечения срока реестра',
            'content' => 'Новая статья должна сбросить повторно созданный кэш.',
        ])->assertRedirect();

        $this->assertFalse(Cache::has('articles.index.page.1'));
    }

    public function test_show_caches_comments_and_comment_changes_clear_cached_pages(): void
    {
        $reader = $this->userWithRole('reader');
        $moderator = $this->userWithRole('moderator');
        $article = Article::factory()->create();
        $comment = Comment::factory()->create([
            'article_id' => $article->id,
            'user_id' => $reader->id,
            'body' => 'Текст комментария до кэширования.',
        ]);
        Sanctum::actingAs($reader);

        $this->get(route('articles.show', $article))
            ->assertOk()
            ->assertSee('Текст комментария до кэширования.');
        $this->assertTrue(Cache::has("articles.show.{$article->id}.page.1"));

        $comment->update(['body' => 'Изменённый текст комментария.']);
        $this->get(route('articles.show', $article))
            ->assertOk()
            ->assertSee('Текст комментария до кэширования.')
            ->assertDontSee('Изменённый текст комментария.');

        $this->post(route('articles.comments.store', $article), [
            'body' => 'Новый комментарий на проверке.',
        ])->assertRedirect();
        $this->assertFalse(Cache::has("articles.show.{$article->id}.page.1"));

        Sanctum::actingAs($moderator);
        $pendingComment = Comment::query()->where('body', 'Новый комментарий на проверке.')->firstOrFail();
        $this->post(route('moderation.comments.approve', $pendingComment))->assertRedirect();
        $this->assertFalse(Cache::has("articles.show.{$article->id}.page.1"));

        Sanctum::actingAs($reader);
        $this->get(route('articles.show', $article))
            ->assertOk()
            ->assertSee('Новый комментарий на проверке.');
    }

    public function test_article_update_and_delete_flush_the_cache(): void
    {
        $moderator = $this->userWithRole('moderator');
        $article = Article::factory()->create();
        Sanctum::actingAs($moderator);

        Cache::put('cache-fixture', 'cached');
        $this->put(route('articles.update', $article), [
            'title' => 'Обновлённая статья с очисткой кэша',
            'content' => 'Содержимое обновлённой статьи длиннее десяти символов.',
        ])->assertRedirect();
        $this->assertFalse(Cache::has('cache-fixture'));

        Cache::put('cache-fixture', 'cached');
        $this->delete(route('articles.destroy', $article))
            ->assertRedirect(route('articles.index'));
        $this->assertFalse(Cache::has('cache-fixture'));
    }

    private function userWithRole(string $slug): User
    {
        $role = Role::query()->where('slug', $slug)->firstOrFail();

        return User::factory()->create(['role_id' => $role->id]);
    }
}
