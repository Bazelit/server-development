@extends('layouts.app')

@section('title', 'Новости')

@section('content')
<div class="page-heading">
    <div>
        <h1>Новости</h1>
    </div>
    @can('create', \App\Models\Article::class)
        <a class="button" href="{{ route('articles.create') }}">+ Добавить статью</a>
    @endcan
</div>

@if (session('status'))
    <p class="status-message" role="status">{{ session('status') }}</p>
@endif

<div class="stack">
    @forelse ($articles as $article)
        <article class="glass-card news-card">
            <h2><a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a></h2>
            <p>{{ \Illuminate\Support\Str::limit($article->content, 250) }}</p>
            <div class="page-heading">
                @if ($article->published_at)
                    <span class="news-meta">Опубликовано: {{ $article->published_at->format('d.m.Y H:i') }}</span>
                @endif
                <div class="action-row">
                    @can('update', $article)
                        <a class="button button-small button-secondary" href="{{ route('articles.edit', $article) }}">Редактировать</a>
                    @endcan
                    @can('delete', $article)
                        <form method="POST" action="{{ route('articles.destroy', $article) }}">
                            @csrf
                            @method('DELETE')
                            <button class="button button-small button-quiet" type="submit">Удалить</button>
                        </form>
                    @endcan
                </div>
            </div>
        </article>
    @empty
        <div class="glass-card">
            <h2>Пока нет публикаций</h2>
            <p>Новые статьи появятся здесь.</p>
            @can('create', \App\Models\Article::class)
                <a class="button" href="{{ route('articles.create') }}">Создать первую статью</a>
            @endcan
        </div>
    @endforelse
</div>

<div class="pagination">
    {{ $articles->links('pagination::simple-tailwind') }}
</div>
@endsection
