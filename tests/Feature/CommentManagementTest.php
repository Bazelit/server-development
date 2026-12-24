<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_comment_can_be_created_updated_shown_and_deleted(): void
    {
        $article = Article::factory()->create();

        $this->get(route('articles.index'))->assertOk();
        $this->get(route('articles.show', $article))->assertOk();
        $this->get(route('articles.comments.index', $article))->assertOk();
        $this->get(route('articles.comments.create', $article))->assertOk();

        $this->post(route('articles.comments.store', $article), [
            'author' => 'Иван',
            'body' => 'Первый комментарий',
        ])->assertRedirect(route('articles.show', $article));

        $comment = $article->comments()->firstOrFail();

        $this->get(route('articles.comments.show', [$article, $comment]))
            ->assertOk()
            ->assertSee('Первый комментарий');

        $this->put(route('articles.comments.update', [$article, $comment]), [
            'author' => 'Иван',
            'body' => 'Обновлённый комментарий',
        ])->assertRedirect(route('articles.show', $article));

        $this->assertDatabaseHas('comments', [
            'id' => $comment->id,
            'body' => 'Обновлённый комментарий',
        ]);

        $this->delete(route('articles.comments.destroy', [$article, $comment]))
            ->assertRedirect(route('articles.show', $article));

        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }

    public function test_database_seeder_creates_an_article_with_comments(): void
    {
        $this->seed();

        $this->assertDatabaseHas('articles', ['title' => 'Первая статья']);
        $this->assertDatabaseCount('comments', 2);
    }

    public function test_deleting_article_also_deletes_its_comments(): void
    {
        $article = Article::factory()->has(Comment::factory()->count(2))->create();

        $article->delete();

        $this->assertDatabaseMissing('comments', ['article_id' => $article->id]);
    }

    public function test_comment_cannot_be_accessed_through_another_article(): void
    {
        $article = Article::factory()->create();
        $otherArticle = Article::factory()->has(Comment::factory())->create();
        $comment = $otherArticle->comments()->firstOrFail();

        $this->get(route('articles.comments.show', [$article, $comment]))
            ->assertNotFound();
    }

    public function test_comment_validation_rejects_empty_fields(): void
    {
        $article = Article::factory()->create();

        $this->from(route('articles.comments.create', $article))
            ->post(route('articles.comments.store', $article), [
                'author' => '',
                'body' => '',
            ])
            ->assertRedirect(route('articles.comments.create', $article))
            ->assertSessionHasErrors(['author', 'body']);

        $this->assertDatabaseCount('comments', 0);
    }
}
