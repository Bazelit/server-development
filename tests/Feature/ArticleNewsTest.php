<?php

namespace Tests\Feature;

use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleNewsTest extends TestCase
{
    use RefreshDatabase;

    public function test_news_page_displays_published_articles_from_the_database(): void
    {
        Article::factory()->create([
            'title' => 'Новость из базы',
            'content' => 'Текст новости',
            'published_at' => now(),
        ]);

        $this->get(route('articles.index'))
            ->assertOk()
            ->assertSee('Новость из базы')
            ->assertSee('Текст новости');
    }

    public function test_database_seeder_creates_fake_articles(): void
    {
        $this->seed();

        $this->assertSame(10, Article::query()->count());
        $this->get(route('articles.index'))->assertOk();
    }
}
