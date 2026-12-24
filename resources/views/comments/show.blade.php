@extends('layouts.app')

@section('title', 'Комментарий')

@section('content')
<article class="glass-card">
    <h1>Комментарий к статье «{{ $article->title }}»</h1>
    <h2>{{ $comment->author }}</h2>
    <p>{{ $comment->body }}</p>
    <a href="{{ route('articles.comments.edit', [$article, $comment]) }}">Изменить</a>
    <form method="POST" action="{{ route('articles.comments.destroy', [$article, $comment]) }}" style="display: inline">
        @csrf
        @method('DELETE')
        <button type="submit">Удалить</button>
    </form>
    <a href="{{ route('articles.show', $article) }}">К статье</a>
</article>
@endsection
