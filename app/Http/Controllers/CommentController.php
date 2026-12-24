<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    use AuthorizesRequests;

    public function index(Article $article): View
    {
        $this->authorize('viewAny', [Comment::class, $article]);
        $comments = $article->comments()->with('user')->latest()->paginate(10);

        return view('comments.index', compact('article', 'comments'));
    }

    public function create(Article $article): View
    {
        $this->authorize('create', [Comment::class, $article]);

        return view('comments.create', compact('article'));
    }

    public function store(Request $request, Article $article): RedirectResponse
    {
        $this->authorize('create', [Comment::class, $article]);
        $data = $request->validate([
            'body' => ['required', 'string', 'min:2', 'max:5000'],
        ]);

        $article->comments()->create([
            'user_id' => $request->user()->id,
            'author' => $request->user()->name,
            'body' => $data['body'],
        ]);

        return redirect()->route('articles.show', $article)
            ->with('status', 'Комментарий добавлен.');
    }

    public function show(Article $article, Comment $comment): View
    {
        $this->authorize('view', $comment);

        return view('comments.show', compact('article', 'comment'));
    }

    public function edit(Article $article, Comment $comment): View
    {
        $this->authorize('update', $comment);

        return view('comments.edit', compact('article', 'comment'));
    }

    public function update(Request $request, Article $article, Comment $comment): RedirectResponse
    {
        $this->authorize('update', $comment);
        $data = $request->validate([
            'body' => ['required', 'string', 'min:2', 'max:5000'],
        ]);

        $comment->update($data);

        return redirect()->route('articles.comments.show', [$article, $comment])
            ->with('status', 'Комментарий обновлён.');
    }

    public function destroy(Article $article, Comment $comment): RedirectResponse
    {
        $this->authorize('delete', $comment);
        $comment->delete();

        return redirect()->route('articles.show', $article)
            ->with('status', 'Комментарий удалён.');
    }
}
