<?php

namespace Tests\Feature\Api;

use App\Events\NewArticleEvent;
use App\Jobs\VeryLongJob;
use App\Models\Article;
use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
use App\Notifications\NewArticleNotification;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiArticleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesSeeder::class);
    }

    public function test_reader_can_list_and_view_articles_as_json(): void
    {
        $reader = $this->userWithRole('reader');
        $article = Article::factory()->create(['title' => 'REST API новость']);
        Comment::factory()->create([
            'article_id' => $article->id,
            'user_id' => $reader->id,
            'body' => 'Комментарий к API новости.',
            'is_approved' => true,
        ]);
        Sanctum::actingAs($reader);

        $this->getJson('/api/news')
            ->assertOk()
            ->assertJsonPath('data.0.title', 'REST API новость');

        $this->getJson(route('api.news.show', $article))
            ->assertOk()
            ->assertJsonPath('article.title', 'REST API новость')
            ->assertJsonPath('comments.data.0.body', 'Комментарий к API новости.');

        $this->assertDatabaseHas('article_views', [
            'url' => route('api.news.show', $article),
        ]);

        $this->assertTrue(Cache::has('articles.index.page.1'));
        $this->assertTrue(Cache::has("articles.show.{$article->id}.page.1"));
    }

    public function test_moderator_can_create_update_and_delete_articles_through_json(): void
    {
        Queue::fake();
        Event::fake([NewArticleEvent::class]);
        Notification::fake();

        $moderator = $this->userWithRole('moderator');
        $reader = $this->userWithRole('reader');
        Sanctum::actingAs($moderator);

        $this->postJson('/api/news', [
            'title' => 'Создано через API',
            'content' => 'Содержимое статьи, созданной через API.',
        ])
            ->assertCreated()
            ->assertJsonPath('message', 'Новость создана.')
            ->assertJsonPath('article.title', 'Создано через API');

        $article = Article::query()->where('title', 'Создано через API')->firstOrFail();
        Queue::assertPushed(VeryLongJob::class);
        Event::assertDispatched(NewArticleEvent::class);
        Notification::assertSentTo($reader, NewArticleNotification::class);

        $this->putJson(route('api.news.update', $article), [
            'title' => 'Обновлено через API',
            'content' => 'Содержимое статьи было обновлено через API.',
        ])
            ->assertOk()
            ->assertJsonPath('article.title', 'Обновлено через API');

        $this->deleteJson(route('api.news.destroy', $article))
            ->assertOk()
            ->assertJsonPath('message', 'Новость удалена.');

        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    }

    public function test_patch_updates_only_supplied_fields(): void
    {
        Sanctum::actingAs($this->userWithRole('moderator'));
        $article = Article::factory()->create();

        $this->patchJson(route('api.news.update', $article), [
            'title' => 'Частично обновлённый заголовок',
        ])->assertOk()
            ->assertJsonPath('article.title', 'Частично обновлённый заголовок')
            ->assertJsonPath('article.content', $article->content);

        $this->patchJson(route('api.news.update', $article), ['content' => 'short'])
            ->assertUnprocessable()->assertJsonValidationErrors('content');
        $this->assertSame($article->content, $article->fresh()->content);
    }

    public function test_reader_cannot_create_articles_and_validation_is_json(): void
    {
        Sanctum::actingAs($this->userWithRole('reader'));

        $this->postJson('/api/news', [
            'title' => 'Не должно создаться',
            'content' => 'Читатель не может создавать статьи.',
        ])
            ->assertForbidden()
            ->assertJsonPath('error', 'forbidden');

        Sanctum::actingAs($this->userWithRole('moderator'));

        $this->postJson('/api/news', ['title' => '', 'content' => 'short'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['title', 'content']);
    }

    private function userWithRole(string $slug): User
    {
        $role = Role::query()->where('slug', $slug)->firstOrFail();

        return User::factory()->create(['role_id' => $role->id]);
    }
}
