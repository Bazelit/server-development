<?php

namespace App\Console\Commands;

use App\Mail\DailyUsageReport;
use App\Models\ArticleView;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendDailyUsageReport extends Command
{
    protected $signature = 'usage:send-daily-report';

    protected $description = 'Send moderators today\'s article and comment statistics';

    public function handle(): int
    {
        $date = now(config('usage.timezone'))->startOfDay();
        // Convert local day boundaries to the timezone used by stored timestamps.
        $start = $date->copy()->setTimezone(config('app.timezone'));
        $end = $date->copy()->addDay()->setTimezone(config('app.timezone'));
        $articleViews = ArticleView::query()
            ->where('created_at', '>=', $start)->where('created_at', '<', $end)->count();
        $newComments = Comment::query()
            ->where('created_at', '>=', $start)->where('created_at', '<', $end)->count();
        $moderators = User::query()
            ->whereHas('role', fn ($query) => $query->where('slug', 'moderator'))
            ->get();

        if ($moderators->isEmpty()) {
            $this->error('Не найдены пользователи с ролью moderator.');

            return self::FAILURE;
        }

        foreach ($moderators as $moderator) {
            Mail::to($moderator->email)->send(new DailyUsageReport(
                $date->toDateString(),
                $articleViews,
                $newComments,
            ));
        }

        $this->info("Статистика за {$date->toDateString()}");
        $this->line("Просмотры новостей: {$articleViews}");
        $this->line("Новые комментарии: {$newComments}");

        return self::SUCCESS;
    }
}
