<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Role;
use App\Models\User;
use App\Notifications\NewArticleNotification;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ArticleNotificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesSeeder::class);
    }

    public function test_new_articles_create_database_notifications_for_readers_only(): void
    {
        Queue::fake();

        $moderator = $this->userWithRole('moderator');
        $reader = $this->userWithRole('reader');
        $anotherReader = $this->userWithRole('reader');
        $anotherModerator = $this->userWithRole('moderator');
        Sanctum::actingAs($moderator);

        $this->post(route('articles.store'), [
            'title' => 'Статья с уведомлением читателей',
            'content' => 'Читатели получат уведомление о появлении этой статьи.',
        ])->assertRedirect();

        $article = Article::query()->where('title', 'Статья с уведомлением читателей')->firstOrFail();
        $this->assertDatabaseCount('notifications', 2);

        foreach ([$reader, $anotherReader] as $recipient) {
            $notification = $recipient->notifications()->firstOrFail();

            $this->assertSame(NewArticleNotification::class, $notification->type);
            $this->assertSame($article->id, $notification->data['article_id']);
            $this->assertSame($article->title, $notification->data['article_title']);
        }

        $this->assertSame(0, $moderator->notifications()->count());
        $this->assertSame(0, $anotherModerator->notifications()->count());
        $this->assertSame(2, DB::table('notifications')->whereNull('read_at')->count());
    }

    public function test_authenticated_reader_does_not_receive_its_own_article_notification(): void
    {
        Queue::fake();
        Gate::before(fn (): bool => true);

        $author = $this->userWithRole('reader');
        $anotherReader = $this->userWithRole('reader');
        Sanctum::actingAs($author);

        $this->post(route('articles.store'), [
            'title' => 'Статья автора-читателя',
            'content' => 'Сам автор не должен получить уведомление об этой статье.',
        ])->assertRedirect();

        $this->assertSame(0, $author->notifications()->count());
        $this->assertSame(1, $anotherReader->notifications()->count());
    }

    public function test_notification_dropdown_opens_article_and_marks_only_the_owner_notification_read(): void
    {
        $article = Article::factory()->create();
        $reader = $this->userWithRole('reader');
        $anotherReader = $this->userWithRole('reader');
        $reader->notify(new NewArticleNotification($article));
        $notification = $reader->notifications()->firstOrFail();

        $notificationUrl = route('articles.show', [
            'article' => $article,
            'notification' => $notification->id,
        ]);

        Sanctum::actingAs($anotherReader);
        $this->get($notificationUrl)->assertOk();
        $this->assertNull($reader->notifications()->findOrFail($notification->id)->read_at);

        Sanctum::actingAs($reader);
        $this->get(route('articles.index'))
            ->assertOk()
            ->assertSee('Уведомления')
            ->assertSee('<span class="notification-count">1</span>', false)
            ->assertSee($notificationUrl, false)
            ->assertSee($article->title);

        $this->get($notificationUrl)->assertOk();
        $this->assertNotNull($reader->notifications()->findOrFail($notification->id)->read_at);
        $this->get(route('articles.index'))
            ->assertOk()
            ->assertSee('<span class="notification-count">0</span>', false)
            ->assertDontSee($notificationUrl, false);
    }

    private function userWithRole(string $slug): User
    {
        $role = Role::query()->where('slug', $slug)->firstOrFail();

        return User::factory()->create(['role_id' => $role->id]);
    }
}
