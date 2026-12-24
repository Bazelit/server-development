<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Contracts\View\View;

class ArticleController extends Controller
{
    public function index(): View
    {
        $articles = Article::query()
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->paginate(10);

        return view('articles.index', compact('articles'));
    }
}
