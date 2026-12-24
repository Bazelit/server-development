<?php

namespace Tests\Feature;

use App\Mail\DailyUsageReport;
use App\Models\Article;
use App\Models\ArticleView;
use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolesSeeder;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class DailyUsageReportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesSeeder::class);
    }

    public function test_command_emails_daily_counts_to_every_moderator(): void
    {
        Mail::fake();
        Carbon::setTestNow('2026-11-15 12:00:00');

        try {
            $moderator = $this->userWithRole('moderator');
            $secondModerator = $this->userWithRole('moderator');
            $reader = $this->userWithRole('reader');
            $article = Article::factory()->create();

            ArticleView::query()->create(['url' => '/news/1']);
            ArticleView::query()->create(['url' => '/news/2']);
            $oldView = ArticleView::query()->create(['url' => '/news/old']);
            $oldView->forceFill(['created_at' => now()->subDay()])->save();

            Comment::factory()->create([
                'article_id' => $article->id,
                'user_id' => $reader->id,
            ]);
            $oldComment = Comment::factory()->create([
                'article_id' => $article->id,
                'user_id' => $reader->id,
            ]);
            $oldComment->forceFill(['created_at' => now()->subDay()])->save();

            $this->artisan('usage:send-daily-report')
                ->expectsOutputToContain('Просмотры новостей: 2')
                ->expectsOutputToContain('Новые комментарии: 1')
                ->assertSuccessful();

            Mail::assertSent(DailyUsageReport::class, fn (DailyUsageReport $mail) => $mail->hasTo($moderator->email)
                && $mail->reportDate === '2026-11-15'
                && $mail->articleViews === 2
                && $mail->newComments === 1
                && str_contains($mail->render(), 'Просмотры новостей: 2')
                && str_contains($mail->render(), 'Новые комментарии: 1'));
            Mail::assertSent(DailyUsageReport::class, fn (DailyUsageReport $mail) => $mail->hasTo($secondModerator->email)
                && $mail->articleViews === 2
                && $mail->newComments === 1);
            Mail::assertSentCount(2);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_report_uses_the_local_day_at_the_utc_date_boundary(): void
    {
        Mail::fake();
        config(['usage.timezone' => 'Europe/Moscow']);
        Carbon::setTestNow(Carbon::parse('2026-11-15 21:30:00', 'UTC'));

        try {
            $moderator = $this->userWithRole('moderator');
            $reader = $this->userWithRole('reader');
            $article = Article::factory()->create();
            foreach (['20:59:59', '21:00:00', '21:30:00'] as $time) {
                $timestamp = '2026-11-15 '.$time;
                $view = ArticleView::query()->create(['url' => '/news/'.$article->id]);
                $view->forceFill(['created_at' => $timestamp])->save();
                Comment::factory()->create([
                    'article_id' => $article->id,
                    'user_id' => $reader->id,
                    'created_at' => $timestamp,
                ]);
            }

            $this->artisan('usage:send-daily-report')->assertSuccessful();

            Mail::assertSent(DailyUsageReport::class, fn (DailyUsageReport $mail) => $mail->hasTo($moderator->email)
                && $mail->reportDate === '2026-11-16'
                && $mail->articleViews === 2
                && $mail->newComments === 2);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_command_fails_explicitly_when_no_moderators_exist(): void
    {
        Mail::fake();

        $this->artisan('usage:send-daily-report')
            ->expectsOutputToContain('Не найдены пользователи с ролью moderator.')
            ->assertExitCode(1);

        Mail::assertNothingSent();
    }

    public function test_daily_usage_report_is_scheduled_every_minute(): void
    {
        $events = collect(app(Schedule::class)->events())
            ->filter(fn ($event) => str_contains((string) $event->command, 'usage:send-daily-report'));

        $this->assertCount(1, $events);
        $this->assertSame('* * * * *', $events->first()->expression);
    }

    private function userWithRole(string $slug): User
    {
        $role = Role::query()->where('slug', $slug)->firstOrFail();

        return User::factory()->create(['role_id' => $role->id]);
    }
}
