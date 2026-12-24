<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\ArticleRequest;
use App\Models\Article;
use App\Services\ArticleService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class ArticleController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private readonly ArticleService $articles) {}

    public function index(): JsonResponse
    {
        $this->authorize('viewAny', Article::class);

        return response()->json(
            $this->articles->paginateCachedIndex(LengthAwarePaginator::resolveCurrentPage()),
        );
    }

    public function store(ArticleRequest $request): JsonResponse
    {
        $this->authorize('create', Article::class);

        $article = $this->articles->publish($request->validated(), $request->user());

        return response()->json([
            'message' => 'Новость создана.',
            'article' => $article,
        ], 201);
    }

    public function show(Request $request, Article $article): JsonResponse
    {
        $this->authorize('view', $article);
        $this->articles->markNotificationRead($request->user(), $article, $request->query('notification'));

        return response()->json(
            $this->articles->getCachedShowData($article, LengthAwarePaginator::resolveCurrentPage()),
        );
    }

    public function update(ArticleRequest $request, Article $article): JsonResponse
    {
        $this->authorize('update', $article);

        $updated = $this->articles->update($article, $request->validated());

        return response()->json([
            'message' => 'Новость обновлена.',
            'article' => $updated,
        ]);
    }

    public function destroy(Article $article): JsonResponse
    {
        $this->authorize('delete', $article);

        $this->articles->delete($article);

        return response()->json(['message' => 'Новость удалена.']);
    }
}
