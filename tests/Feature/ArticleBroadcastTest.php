<?php

namespace Tests\Feature;

use App\Events\NewArticleEvent;
use App\Models\Article;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolesSeeder;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ArticleBroadcastTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_article_event_broadcasts_article_details_on_public_channel(): void
    {
        $article = Article::factory()->create([
            'title' => 'Статья для онлайн-оповещения',
        ]);
        $event = new NewArticleEvent($article);

        $this->assertInstanceOf(ShouldBroadcast::class, $event);
        $this->assertInstanceOf(Channel::class, $event->broadcastOn());
        $this->assertSame('articles', $event->broadcastOn()->name);
        $this->assertSame('NewArticleEvent', $event->broadcastAs());
        $this->assertSame([
            'article' => [
                'id' => $article->id,
                'title' => $article->title,
                'url' => route('articles.show', $article, false),
            ],
        ], $event->broadcastWith());
    }

    public function test_creating_article_dispatches_broadcast_event(): void
    {
        $this->seed(RolesSeeder::class);
        Queue::fake();
        Event::fake([NewArticleEvent::class]);

        $moderatorRole = Role::query()->where('slug', 'moderator')->firstOrFail();
        $moderator = User::factory()->create(['role_id' => $moderatorRole->id]);
        Sanctum::actingAs($moderator);

        $this->post(route('articles.store'), [
            'title' => 'Новость для вещания',
            'content' => 'Содержимое новости для проверки широковещательного события.',
        ])->assertRedirect();

        Event::assertDispatched(NewArticleEvent::class, fn (NewArticleEvent $event) => $event->article->title === 'Новость для вещания');
    }
}
