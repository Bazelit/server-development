@extends('layouts.app')

@section('title', $article->title)

@section('content')
<article class="glass-card">
    @if (session('status'))
        <p role="status">{{ session('status') }}</p>
    @endif
    <h1>{{ $article->title }}</h1>
    <p>{{ $article->content }}</p>
    @if ($article->published_at)
        <small>Опубликовано: {{ $article->published_at->format('d.m.Y H:i') }}</small>
    @endif
    <p><a href="{{ route('articles.edit', $article) }}">Редактировать</a></p>
    <form method="POST" action="{{ route('articles.destroy', $article) }}">
        @csrf
        @method('DELETE')
        <button type="submit">Удалить новость</button>
    </form>
    <p><a href="{{ route('articles.index') }}">К списку новостей</a></p>
</article>
@endsection
