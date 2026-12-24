<?php

namespace Tests\Feature;

use App\Mail\ArticleCreated;
use App\Models\Article;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ArticleMailTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesSeeder::class);
    }

    public function test_moderator_receives_email_after_a_new_article_is_saved(): void
    {
        Mail::fake();

        $moderator = $this->userWithRole('moderator', [
            'email' => 'moderator@example.com',
        ]);
        Sanctum::actingAs($moderator);

        $this->post(route('articles.store'), [
            'title' => 'Статья для уведомления',
            'content' => 'Содержимое новой статьи, о которой уведомим модератора.',
        ])->assertRedirect();

        $article = Article::query()->where('title', 'Статья для уведомления')->firstOrFail();

        Mail::assertSent(ArticleCreated::class, function (ArticleCreated $mail) use ($moderator, $article): bool {
            return $mail->hasTo($moderator->email)
                && $mail->article->is($article)
                && str_contains($mail->render(), $article->title)
                && str_contains($mail->render(), $article->content);
        });
    }

    public function test_no_email_is_sent_when_article_validation_fails(): void
    {
        Mail::fake();

        $moderator = $this->userWithRole('moderator');
        Sanctum::actingAs($moderator);

        $this->from(route('articles.create'))
            ->post(route('articles.store'), [
                'title' => '',
                'content' => 'invalid',
            ])
            ->assertRedirect(route('articles.create'))
            ->assertSessionHasErrors(['title', 'content']);

        Mail::assertNothingSent();
    }

    private function userWithRole(string $slug, array $attributes = []): User
    {
        $role = Role::query()->where('slug', $slug)->firstOrFail();

        return User::factory()->create([...$attributes, 'role_id' => $role->id]);
    }
}
