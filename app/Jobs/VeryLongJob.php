<?php

namespace App\Jobs;

use App\Mail\ArticleCreated;
use App\Models\Article;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class VeryLongJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Article $article) {}

    public function handle(): void
    {
        $moderators = User::query()
            ->whereHas('role', fn ($query) => $query->where('slug', 'moderator'))
            ->get();

        if ($moderators->isEmpty()) {
            throw (new ModelNotFoundException)->setModel(User::class);
        }

        Mail::to($moderators)->send(new ArticleCreated($this->article));
    }
}
