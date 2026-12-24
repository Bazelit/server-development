<?php

namespace App\Http\Controllers;

use App\Http\Requests\ArticleRequest;
use App\Models\Article;
use App\Services\ArticleService;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class ArticleController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private readonly ArticleService $articles) {}

    public function index(): View
    {
        $this->authorize('viewAny', Article::class);

        $articles = $this->articles->paginateCachedIndex(LengthAwarePaginator::resolveCurrentPage());

        return view('articles.index', compact('articles'));
    }

    public function create(): View
    {
        $this->authorize('create', Article::class);

        return view('articles.create');
    }

    public function store(ArticleRequest $request): RedirectResponse
    {
        $this->authorize('create', Article::class);

        $article = $this->articles->publish($request->validated(), $request->user());

        return redirect()->route('articles.show', $article)
            ->with('status', 'Новость создана.');
    }

    public function show(Request $request, Article $article): View
    {
        $this->authorize('view', $article);
        $this->articles->markNotificationRead($request->user(), $article, $request->query('notification'));

        return view(
            'articles.show',
            $this->articles->getCachedShowData($article, LengthAwarePaginator::resolveCurrentPage()),
        );
    }

    public function edit(Article $article): View
    {
        $this->authorize('update', $article);

        return view('articles.edit', compact('article'));
    }

    public function update(ArticleRequest $request, Article $article): RedirectResponse
    {
        $this->authorize('update', $article);

        $this->articles->update($article, $request->validated());

        return redirect()->route('articles.show', $article)
            ->with('status', 'Новость обновлена.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $this->authorize('delete', $article);

        $this->articles->delete($article);

        return redirect()->route('articles.index')
            ->with('status', 'Новость удалена.');
    }
}
