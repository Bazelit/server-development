<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index(Article $article): View
    {
        $comments = $article->comments()->latest()->paginate(10);

        return view('comments.index', compact('article', 'comments'));
    }

    public function create(Article $article): View
    {
        return view('comments.create', compact('article'));
    }

    public function store(Request $request, Article $article): RedirectResponse
    {
        $data = $request->validate([
            'author' => ['required', 'string', 'min:2', 'max:100'],
            'body' => ['required', 'string', 'max:5000'],
        ]);

        $article->comments()->create($data);

        return redirect()->route('articles.show', $article)
            ->with('status', 'Комментарий добавлен.');
    }

    public function show(Article $article, Comment $comment): View
    {
        return view('comments.show', compact('article', 'comment'));
    }

    public function edit(Article $article, Comment $comment): View
    {
        return view('comments.edit', compact('article', 'comment'));
    }

    public function update(Request $request, Article $article, Comment $comment): RedirectResponse
    {
        $data = $request->validate([
            'author' => ['required', 'string', 'min:2', 'max:100'],
            'body' => ['required', 'string', 'max:5000'],
        ]);

        $comment->update($data);

        return redirect()->route('articles.show', $article)
            ->with('status', 'Комментарий обновлён.');
    }

    public function destroy(Article $article, Comment $comment): RedirectResponse
    {
        $comment->delete();

        return redirect()->route('articles.show', $article)
            ->with('status', 'Комментарий удалён.');
    }
}
