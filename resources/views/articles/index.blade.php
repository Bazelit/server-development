@extends('layouts.app')

@section('title', 'Новости')

@section('content')
<h1>Новости</h1>

@if (session('status'))
    <p role="status">{{ session('status') }}</p>
@endif

@can('create', \App\Models\Article::class)
    <p><a href="{{ route('articles.create') }}">Добавить новость</a></p>
@endcan

@forelse ($articles as $article)
    <article class="glass-card" style="margin-bottom: 1rem">
        <h2><a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a></h2>
        <p>{{ \Illuminate\Support\Str::limit($article->content, 250) }}</p>
        @if ($article->published_at)
            <small>Опубликовано: {{ $article->published_at->format('d.m.Y H:i') }}</small>
        @endif
        @can('update', $article)
            <p><a href="{{ route('articles.edit', $article) }}">Редактировать</a></p>
        @endcan
        @can('delete', $article)
            <form method="POST" action="{{ route('articles.destroy', $article) }}">
                @csrf
                @method('DELETE')
                <button type="submit">Удалить</button>
            </form>
        @endcan
    </article>
@empty
    <p>Новостей пока нет.</p>
@endforelse

{{ $articles->links('pagination::simple-tailwind') }}
@endsection
