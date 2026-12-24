<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RoleAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesSeeder::class);
    }

    public function test_roles_seeder_and_user_role_relationship(): void
    {
        $this->seed();

        $moderator = User::query()->where('email', 'moderator@example.com')->firstOrFail();

        $this->assertSame('moderator', $moderator->role->slug);
        $this->assertSame('Модератор', $moderator->role->name);
        $this->assertTrue($moderator->isModerator());
        $this->assertSame(2, Role::query()->count());
    }

    public function test_reader_can_view_news_and_add_a_comment_but_cannot_manage_articles(): void
    {
        $reader = $this->userWithRole('reader');
        $article = Article::factory()->create();
        Sanctum::actingAs($reader);

        $this->get(route('articles.index'))
            ->assertOk()
            ->assertDontSee('Создать новость')
            ->assertDontSee('Добавить новость');

        $gateResponse = Gate::forUser($reader)->inspect('manage-articles');
        $this->assertTrue($gateResponse->denied());
        $this->assertSame('Управлять новостями может только модератор.', $gateResponse->message());

        $this->get(route('articles.show', $article))
            ->assertOk()
            ->assertSee('Добавить комментарий')
            ->assertDontSee('Редактировать');

        $this->post(route('articles.comments.store', $article), [
            'body' => 'Комментарий читателя.',
        ])->assertRedirect(route('articles.show', $article));

        $this->assertDatabaseHas('comments', [
            'article_id' => $article->id,
            'user_id' => $reader->id,
            'body' => 'Комментарий читателя.',
        ]);

        $this->get(route('articles.create'))
            ->assertForbidden()
            ->assertSee('Создавать новости может только модератор.');

        $this->postJson(route('articles.store'), [
            'title' => 'Попытка читателя',
            'content' => 'Читатель не может создавать статьи.',
        ])->assertForbidden()
            ->assertJsonPath('error', 'forbidden')
            ->assertJsonPath('message', 'Создавать новости может только модератор.');
    }

    public function test_reader_cannot_edit_or_delete_comments(): void
    {
        $reader = $this->userWithRole('reader');
        $author = $this->userWithRole('reader');
        $article = Article::factory()->create();
        $comment = Comment::factory()->create([
            'article_id' => $article->id,
            'user_id' => $author->id,
        ]);
        Sanctum::actingAs($reader);

        $this->get(route('articles.comments.edit', [$article, $comment]))
            ->assertForbidden()
            ->assertSee('Изменять комментарий может только его автор или модератор.');

        $this->delete(route('articles.comments.destroy', [$article, $comment]))
            ->assertForbidden()
            ->assertSee('Удалять комментарий может только его автор или модератор.');

        $this->assertDatabaseHas('comments', ['id' => $comment->id]);
    }

    public function test_moderator_can_manage_articles_and_comments(): void
    {
        $moderator = $this->userWithRole('moderator');
        $article = Article::factory()->create();
        $comment = Comment::factory()->create([
            'article_id' => $article->id,
            'user_id' => $moderator->id,
        ]);
        Sanctum::actingAs($moderator);

        $this->get(route('articles.index'))
            ->assertOk()
            ->assertSee('Создать новость');
        $this->get(route('articles.create'))->assertOk();
        $this->get(route('articles.edit', $article))->assertOk();
        $this->put(route('articles.update', $article), [
            'title' => 'Обновлённая новость',
            'content' => 'Текст новости обновлён модератором.',
        ])->assertRedirect(route('articles.show', $article));

        $this->get(route('articles.comments.edit', [$article, $comment]))->assertOk();
        $this->put(route('articles.comments.update', [$article, $comment]), [
            'body' => 'Изменённый модератором комментарий.',
        ])->assertRedirect(route('articles.comments.show', [$article, $comment]));

        $this->delete(route('articles.comments.destroy', [$article, $comment]))
            ->assertRedirect(route('articles.show', $article));
        $this->delete(route('articles.destroy', $article))
            ->assertRedirect(route('articles.index'));

        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    }

    public function test_gate_before_grants_moderator_access_before_other_gate_callbacks(): void
    {
        $moderator = $this->userWithRole('moderator');
        Gate::define('example-restricted-action', fn (): bool => false);

        $this->assertTrue(Gate::forUser($moderator)->allows('example-restricted-action'));
    }

    private function userWithRole(string $slug): User
    {
        $role = Role::query()->where('slug', $slug)->firstOrFail();

        return User::factory()->create(['role_id' => $role->id]);
    }
}
