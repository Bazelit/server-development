<?php

namespace Tests\Feature;

use App\Jobs\VeryLongJob;
use App\Mail\ArticleCreated;
use App\Models\Article;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolesSeeder;
use Illuminate\Broadcasting\BroadcastEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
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

    public function test_notification_job_is_queued_after_a_new_article_is_saved(): void
    {
        config(['queue.default' => 'database']);
        Mail::fake();

        $moderator = $this->userWithRole('moderator', [
            'email' => 'moderator@example.com',
        ]);
        Sanctum::actingAs($moderator);

        $this->post(route('articles.store'), [
            'title' => 'Статья для уведомления',
            'content' => 'Содержимое новой статьи, о которой уведомим модератора.',
        ])->assertRedirect();

        $this->assertDatabaseCount('jobs', 2);
        $jobClasses = DB::table('jobs')
            ->pluck('payload')
            ->map(fn (string $payload): string => json_decode($payload, true, flags: JSON_THROW_ON_ERROR)['data']['commandName'])
            ->all();

        $this->assertContains(VeryLongJob::class, $jobClasses);
        $this->assertContains(BroadcastEvent::class, $jobClasses);
        Mail::assertNothingSent();
    }

    public function test_notification_job_sends_the_article_email_when_processed(): void
    {
        Mail::fake();

        $moderator = $this->userWithRole('moderator', [
            'email' => 'moderator@example.com',
        ]);
        $article = Article::factory()->create([
            'title' => 'Статья для уведомления',
            'content' => 'Содержимое новой статьи, о которой уведомим модератора.',
        ]);

        (new VeryLongJob($article))->handle();

        Mail::assertSent(ArticleCreated::class, function (ArticleCreated $mail) use ($moderator, $article): bool {
            return $mail->hasTo($moderator->email)
                && $mail->article->is($article)
                && str_contains($mail->render(), $article->title)
                && str_contains($mail->render(), $article->content);
        });
    }

    public function test_database_worker_processes_the_job_and_sends_email(): void
    {
        config(['queue.default' => 'database']);
        Mail::fake();
        $moderator = $this->userWithRole('moderator');
        $article = Article::factory()->create();

        VeryLongJob::dispatch($article);
        $this->assertDatabaseCount('jobs', 1);
        Mail::assertNothingSent();

        $this->artisan('queue:work', [
            'connection' => 'database',
            '--once' => true,
            '--tries' => 1,
        ])->assertSuccessful();

        $this->assertDatabaseCount('jobs', 0);
        $this->assertDatabaseCount('failed_jobs', 0);
        Mail::assertSent(ArticleCreated::class, fn (ArticleCreated $mail) => $mail->hasTo($moderator->email) && $mail->article->is($article));
    }

    public function test_no_email_is_sent_when_article_validation_fails(): void
    {
        config(['queue.default' => 'database']);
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

        $this->assertDatabaseCount('jobs', 0);
        Mail::assertNothingSent();
    }

    private function userWithRole(string $slug, array $attributes = []): User
    {
        $role = Role::query()->where('slug', $slug)->firstOrFail();

        return User::factory()->create([...$attributes, 'role_id' => $role->id]);
    }
}
