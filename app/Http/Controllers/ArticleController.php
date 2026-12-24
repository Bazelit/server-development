<?php

namespace App\Http\Controllers;

use App\Http\Requests\ArticleRequest;
use App\Mail\ArticleCreated;
use App\Models\Article;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

class ArticleController extends Controller
{
    use AuthorizesRequests;

    public function index(): View
    {
        $this->authorize('viewAny', Article::class);

        $articles = Article::query()
            ->withCount([
                'comments' => fn ($query) => $query->where('is_approved', true),
            ])
            ->latest('published_at')
            ->paginate(10)
            ->withQueryString();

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

        $data = $request->validated();
        $data['published_at'] ??= now();

        $article = Article::query()->create($data);
        $moderators = User::query()
            ->whereHas('role', fn ($query) => $query->where('slug', 'moderator'))
            ->get();

        if ($moderators->isEmpty()) {
            throw (new ModelNotFoundException)->setModel(User::class);
        }

        Mail::to($moderators)->send(new ArticleCreated($article));

        return redirect()->route('articles.show', $article)
            ->with('status', 'Новость создана.');
    }

    public function show(Article $article): View
    {
        $this->authorize('view', $article);
        $comments = $article->comments()
            ->where('is_approved', true)
            ->with('user')
            ->latest()
            ->paginate(10);

        return view('articles.show', compact('article', 'comments'));
    }

    public function edit(Article $article): View
    {
        $this->authorize('update', $article);

        return view('articles.edit', compact('article'));
    }

    public function update(ArticleRequest $request, Article $article): RedirectResponse
    {
        $this->authorize('update', $article);

        $article->update($request->validated());

        return redirect()->route('articles.show', $article)
            ->with('status', 'Новость обновлена.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $this->authorize('delete', $article);

        $article->delete();

        return redirect()->route('articles.index')
            ->with('status', 'Новость удалена.');
    }
}
