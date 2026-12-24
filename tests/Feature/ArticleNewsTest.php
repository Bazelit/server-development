<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ArticleNewsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesSeeder::class);
        $reader = Role::query()->where('slug', 'reader')->firstOrFail();
        Sanctum::actingAs(User::factory()->create(['role_id' => $reader->id]));
    }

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

    public function test_news_page_is_paginated(): void
    {
        Article::factory()->count(21)->create();

        $this->get(route('articles.index'))
            ->assertOk()
            ->assertSee('page=2', false);

        $this->get(route('articles.index', ['page' => 2]))
            ->assertOk();
    }

    public function test_article_crud_and_validation(): void
    {
        $moderator = Role::query()->where('slug', 'moderator')->firstOrFail();
        Sanctum::actingAs(User::factory()->create(['role_id' => $moderator->id]));

        $this->get(route('articles.create'))
            ->assertOk()
            ->assertSee('_token', false);

        $this->from(route('articles.create'))
            ->post(route('articles.store'), ['title' => '', 'content' => 'short'])
            ->assertRedirect(route('articles.create'))
            ->assertSessionHasErrors(['title', 'content']);

        $this->post(route('articles.store'), [
            'title' => 'Новая статья',
            'content' => 'Содержимое новой статьи длиннее десяти символов.',
        ])->assertRedirect();

        $article = Article::query()->where('title', 'Новая статья')->firstOrFail();

        $this->get(route('articles.show', $article))
            ->assertOk()
            ->assertSee('Содержимое новой статьи');

        $this->get(route('articles.edit', $article))->assertOk();

        $this->put(route('articles.update', $article), [
            'title' => 'Отредактированная статья',
            'content' => 'Обновлённое содержимое статьи длиннее десяти символов.',
            'published_at' => now()->format('Y-m-d H:i:s'),
        ])->assertRedirect(route('articles.show', $article));

        $this->assertDatabaseHas('articles', [
            'id' => $article->id,
            'title' => 'Отредактированная статья',
        ]);

        $this->put(route('articles.update', $article), [
            'title' => '',
            'content' => 'short',
        ])->assertSessionHasErrors(['title', 'content']);

        $this->delete(route('articles.destroy', $article))
            ->assertRedirect(route('articles.index'));

        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    }

    public function test_database_seeder_creates_fake_articles(): void
    {
        $this->seed();

        $this->assertSame(10, Article::query()->count());
        $this->get(route('articles.index'))->assertOk();
    }
}
