<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Contracts\View\View;

class ArticleController extends Controller
{
    public function index(): View
    {
        $articles = Article::query()->latest()->paginate(10);

        return view('articles.index', compact('articles'));
    }

    public function show(Article $article): View
    {
        $comments = $article->comments()->latest()->paginate(10);

        return view('articles.show', compact('article', 'comments'));
    }
}
