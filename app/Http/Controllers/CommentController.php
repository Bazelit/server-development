<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CommentController extends Controller
{
    use AuthorizesRequests;

    public function index(Article $article): View
    {
        $this->authorize('viewAny', [Comment::class, $article]);
        $comments = $article->comments()
            ->where('is_approved', true)
            ->with('user')
            ->latest()
            ->paginate(10);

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
            'body' => $data['body'],
            'is_approved' => false,
        ]);
        Cache::flush();

        return redirect()->route('articles.show', $article)
            ->with('status', 'Комментарий отправлен и ожидает модерации.');
    }

    public function show(Article $article, Comment $comment): View
    {
        $this->authorize('view', $comment);
        abort_unless($comment->is_approved, 404);

        return view('comments.show', compact('article', 'comment'));
    }

    public function moderationIndex(): View
    {
        $this->authorize('moderate-comments');

        $comments = Comment::query()
            ->where('is_approved', false)
            ->with(['article', 'user'])
            ->latest()
            ->paginate(20);

        return view('comments.moderation', compact('comments'));
    }

    public function approve(Comment $comment): RedirectResponse
    {
        $this->authorize('moderate-comments');

        $comment->is_approved = true;
        $comment->save();
        Cache::flush();

        return redirect()->route('moderation.comments.index')
            ->with('status', 'Комментарий опубликован.');
    }

    public function reject(Comment $comment): RedirectResponse
    {
        $this->authorize('moderate-comments');
        $comment->delete();
        Cache::flush();

        return redirect()->route('moderation.comments.index')
            ->with('status', 'Комментарий отклонён и удалён.');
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
        Cache::flush();

        return redirect()->route('articles.comments.show', [$article, $comment])
            ->with('status', 'Комментарий обновлён.');
    }

    public function destroy(Article $article, Comment $comment): RedirectResponse
    {
        $this->authorize('delete', $comment);
        $comment->delete();
        Cache::flush();

        return redirect()->route('articles.show', $article)
            ->with('status', 'Комментарий удалён.');
    }
}
