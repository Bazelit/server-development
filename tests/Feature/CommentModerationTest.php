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

class CommentModerationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesSeeder::class);
    }

    public function test_new_comments_wait_for_moderation_and_are_hidden_until_approved(): void
    {
        $reader = $this->userWithRole('reader');
        $article = Article::factory()->create();
        Sanctum::actingAs($reader);

        $this->post(route('articles.comments.store', $article), [
            'body' => 'Новый комментарий на проверку.',
        ])->assertRedirect(route('articles.show', $article))
            ->assertSessionHas('status', 'Комментарий отправлен и ожидает модерации.');

        $comment = Comment::query()->where('body', 'Новый комментарий на проверку.')->firstOrFail();
        $this->assertFalse($comment->is_approved);

        $this->get(route('articles.show', $article))
            ->assertOk()
            ->assertDontSee('Новый комментарий на проверку.')
            ->assertDontSee('Модерация комментариев')
            ->assertSee('Комментарий отправлен и ожидает модерации.');

        $this->get(route('articles.comments.show', [$article, $comment]))->assertNotFound();
        $this->get(route('articles.comments.index', $article))
            ->assertOk()
            ->assertDontSee('Новый комментарий на проверку.');
    }

    public function test_moderator_can_approve_or_reject_pending_comments(): void
    {
        $moderator = $this->userWithRole('moderator');
        $article = Article::factory()->create();
        $approved = Comment::factory()->pending()->create([
            'article_id' => $article->id,
            'body' => 'Комментарий для принятия.',
        ]);
        $rejected = Comment::factory()->pending()->create([
            'article_id' => $article->id,
            'body' => 'Комментарий для отклонения.',
        ]);
        Sanctum::actingAs($moderator);

        $this->get(route('articles.show', $article))
            ->assertOk()
            ->assertDontSee('Комментарий для принятия.')
            ->assertSee('Модерация комментариев');

        $this->get(route('moderation.comments.index'))
            ->assertOk()
            ->assertSee('Комментарий для принятия.')
            ->assertSee('Комментарий для отклонения.')
            ->assertSee('Принять')
            ->assertSee('Отклонить и удалить');

        $this->post(route('moderation.comments.approve', $approved))
            ->assertRedirect(route('moderation.comments.index'));
        $this->assertDatabaseHas('comments', [
            'id' => $approved->id,
            'is_approved' => true,
        ]);

        $this->delete(route('moderation.comments.reject', $rejected))
            ->assertRedirect(route('moderation.comments.index'));
        $this->assertDatabaseMissing('comments', ['id' => $rejected->id]);

        $this->get(route('articles.show', $article))
            ->assertOk()
            ->assertSee('Комментарий для принятия.')
            ->assertDontSee('Комментарий для отклонения.');
    }

    public function test_reader_cannot_open_moderation_queue_or_change_moderation_status(): void
    {
        $reader = $this->userWithRole('reader');
        $article = Article::factory()->create();
        $comment = Comment::factory()->pending()->create(['article_id' => $article->id]);
        Sanctum::actingAs($reader);

        $this->get(route('moderation.comments.index'))
            ->assertForbidden()
            ->assertSee('Модерировать комментарии может только модератор.');

        $this->post(route('moderation.comments.approve', $comment))->assertForbidden();
        $this->delete(route('moderation.comments.reject', $comment))->assertForbidden();

        $this->assertDatabaseHas('comments', [
            'id' => $comment->id,
            'is_approved' => false,
        ]);
    }

    private function userWithRole(string $slug): User
    {
        $role = Role::query()->where('slug', $slug)->firstOrFail();

        return User::factory()->create(['role_id' => $role->id]);
    }
}
