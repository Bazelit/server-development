<?php

namespace App\Services;

use App\Events\NewArticleEvent;
use App\Jobs\VeryLongJob;
use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use App\Notifications\NewArticleNotification;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Notification;

class ArticleService
{
    private const PER_PAGE = 10;

    private const INDEX_CACHE_PREFIX = 'articles.index.page.';

    private const INDEX_CACHE_PAGES_KEY = 'articles.index.cached_pages';

    public function paginateCachedIndex(int $page): LengthAwarePaginator
    {
        $cacheKey = self::INDEX_CACHE_PREFIX.$page;
        $cachedPage = Cache::remember($cacheKey, now()->addMinutes(10), function () use ($page): array {
            $articles = Article::query()
                ->withCount([
                    'comments' => fn ($query) => $query->where('is_approved', true),
                ])
                ->latest('published_at')
                ->paginate(self::PER_PAGE, ['*'], 'page', $page);

            return [
                'items' => $articles->getCollection()
                    ->map(fn (Article $article) => $article->getAttributes())
                    ->all(),
                'total' => $articles->total(),
            ];
        });

        $cachedPages = Cache::get(self::INDEX_CACHE_PAGES_KEY, []);

        if (! in_array($page, $cachedPages, true)) {
            $cachedPages[] = $page;
        }

        // The registry must outlive every page, including pages recreated after expiry.
        Cache::put(self::INDEX_CACHE_PAGES_KEY, $cachedPages, now()->addMinutes(10));

        $items = array_map(
            static fn (array $attributes): Article => (new Article)->newFromBuilder($attributes),
            $cachedPage['items'],
        );

        return $this->makePaginator($items, $cachedPage['total'], $page)->withQueryString();
    }

    /**
     * @param  array{title: string, content: string, published_at?: mixed}  $data
     */
    public function publish(array $data, User $author): Article
    {
        $data['published_at'] ??= now();

        $article = Article::query()->create($data);
        $this->forgetIndexCache();

        NewArticleEvent::dispatch($article);
        VeryLongJob::dispatch($article);

        $readers = User::query()
            ->whereHas('role', fn ($query) => $query->where('slug', 'reader'))
            ->whereKeyNot($author->getKey())
            ->get();

        Notification::send($readers, new NewArticleNotification($article));

        return $article;
    }

    /**
     * @return array{article: Article, comments: LengthAwarePaginator}
     */
    public function getCachedShowData(Article $article, int $page): array
    {
        $cacheKey = "articles.show.{$article->getKey()}.page.{$page}";
        $cachedPage = Cache::rememberForever($cacheKey, function () use ($article, $page): array {
            $article->loadCount([
                'comments' => fn ($query) => $query->where('is_approved', true),
            ]);

            $comments = $article->comments()
                ->where('is_approved', true)
                ->with('user:id,name')
                ->latest()
                ->paginate(self::PER_PAGE, ['*'], 'page', $page);

            return [
                'article' => $article->getAttributes(),
                'comments' => $comments->getCollection()
                    ->map(fn (Comment $comment) => [
                        'attributes' => $comment->getAttributes(),
                        'user' => $comment->user?->getAttributes(),
                    ])
                    ->all(),
                'total' => $comments->total(),
            ];
        });

        $comments = array_map(static function (array $data): Comment {
            $comment = (new Comment)->newFromBuilder($data['attributes']);

            if (is_array($data['user'])) {
                $comment->setRelation('user', (new User)->newFromBuilder($data['user']));
            }

            return $comment;
        }, $cachedPage['comments']);

        return [
            'article' => (new Article)->newFromBuilder($cachedPage['article']),
            'comments' => $this->makePaginator($comments, $cachedPage['total'], $page),
        ];
    }

    public function markNotificationRead(User $user, Article $article, mixed $notificationId): void
    {
        if (! is_string($notificationId) || $notificationId === '') {
            return;
        }

        $notification = $user->unreadNotifications()
            ->where('type', NewArticleNotification::class)
            ->whereKey($notificationId)
            ->first();

        if ($notification !== null && (int) ($notification->data['article_id'] ?? 0) === $article->id) {
            $notification->markAsRead();
        }
    }

    /**
     * @param  array{title?: string, content?: string, published_at?: mixed}  $data
     */
    public function update(Article $article, array $data): Article
    {
        $article->update($data);
        Cache::flush();

        return $article->fresh();
    }

    public function delete(Article $article): void
    {
        $article->delete();
        Cache::flush();
    }

    private function forgetIndexCache(): void
    {
        foreach (Cache::pull(self::INDEX_CACHE_PAGES_KEY, []) as $page) {
            if (is_int($page) && $page > 0) {
                Cache::forget(self::INDEX_CACHE_PREFIX.$page);
            }
        }
    }

    /**
     * @param  array<int, mixed>  $items
     */
    private function makePaginator(array $items, int $total, int $page): LengthAwarePaginator
    {
        return new LengthAwarePaginator(
            $items,
            $total,
            self::PER_PAGE,
            $page,
            ['path' => LengthAwarePaginator::resolveCurrentPath()],
        );
    }
}
