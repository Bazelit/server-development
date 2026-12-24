<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CommentAuthorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesSeeder::class);
    }

    public function test_reader_can_view_articles_and_create_a_comment_with_their_author_name(): void
    {
        $reader = $this->userWithRole('reader', ['name' => 'Мария Иванова']);
        $article = Article::factory()->create();
        Sanctum::actingAs($reader);

        $this->get(route('articles.index'))->assertOk();
        $this->get(route('articles.show', $article))
            ->assertOk()
            ->assertSee('Добавить комментарий');

        $this->post(route('articles.comments.store', $article), [
            'body' => 'Мой комментарий к статье.',
        ])->assertRedirect(route('articles.show', $article));

        $this->assertDatabaseHas('comments', [
            'article_id' => $article->id,
            'user_id' => $reader->id,
            'author' => 'Мария Иванова',
            'body' => 'Мой комментарий к статье.',
        ]);
    }

    public function test_comment_author_can_edit_and_delete_their_comment(): void
    {
        $author = $this->userWithRole('reader');
        $article = Article::factory()->create();
        $comment = Comment::factory()->create([
            'article_id' => $article->id,
            'user_id' => $author->id,
            'author' => $author->name,
        ]);
        Sanctum::actingAs($author);

        $this->get(route('articles.show', $article))
            ->assertOk()
            ->assertSee(route('articles.comments.edit', [$article, $comment]), false)
            ->assertSee('Удалить комментарий');

        $this->get(route('articles.comments.edit', [$article, $comment]))->assertOk();
        $this->put(route('articles.comments.update', [$article, $comment]), [
            'body' => 'Обновлённый комментарий автора.',
        ])->assertRedirect(route('articles.comments.show', [$article, $comment]));

        $this->assertDatabaseHas('comments', [
            'id' => $comment->id,
            'body' => 'Обновлённый комментарий автора.',
            'author' => $author->name,
        ]);

        $this->delete(route('articles.comments.destroy', [$article, $comment]))
            ->assertRedirect(route('articles.show', $article));
        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }

    public function test_other_reader_cannot_edit_or_delete_comment_or_see_management_controls(): void
    {
        $author = $this->userWithRole('reader');
        $otherReader = $this->userWithRole('reader');
        $article = Article::factory()->create();
        $comment = Comment::factory()->create([
            'article_id' => $article->id,
            'user_id' => $author->id,
            'author' => $author->name,
        ]);
        Sanctum::actingAs($otherReader);

        $this->get(route('articles.show', $article))
            ->assertOk()
            ->assertDontSee(route('articles.comments.edit', [$article, $comment]), false)
            ->assertDontSee('Удалить комментарий');

        $this->get(route('articles.comments.edit', [$article, $comment]))
            ->assertForbidden()
            ->assertSee('Изменять комментарий может только его автор или модератор.');

        $this->delete(route('articles.comments.destroy', [$article, $comment]))
            ->assertForbidden()
            ->assertSee('Удалять комментарий может только его автор или модератор.');

        $this->assertDatabaseHas('comments', ['id' => $comment->id]);
    }

    public function test_moderator_can_manage_another_users_comment(): void
    {
        $author = $this->userWithRole('reader');
        $moderator = $this->userWithRole('moderator');
        $article = Article::factory()->create();
        $comment = Comment::factory()->create([
            'article_id' => $article->id,
            'user_id' => $author->id,
            'author' => $author->name,
        ]);
        Sanctum::actingAs($moderator);

        $this->get(route('articles.comments.edit', [$article, $comment]))->assertOk();
        $this->put(route('articles.comments.update', [$article, $comment]), [
            'body' => 'Изменено модератором.',
        ])->assertRedirect(route('articles.comments.show', [$article, $comment]));

        $this->delete(route('articles.comments.destroy', [$article, $comment]))
            ->assertRedirect(route('articles.show', $article));
        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }

    private function userWithRole(string $slug, array $attributes = []): User
    {
        $role = Role::query()->where('slug', $slug)->firstOrFail();

        return User::factory()->create([...$attributes, 'role_id' => $role->id]);
    }
}
