@extends('layouts.app')

@section('title', 'Комментарий')

@section('content')
<article class="glass-card">
    @if (session('status'))
        <p role="status">{{ session('status') }}</p>
    @endif
    <h1>Комментарий к новости «{{ $article->title }}»</h1>
    <h2>{{ $comment->user->name }}</h2>
    <p>{{ $comment->body }}</p>
    @can('update', $comment)
        <a href="{{ route('articles.comments.edit', [$article, $comment]) }}">Изменить</a>
    @endcan
    @can('delete', $comment)
        <form method="POST" action="{{ route('articles.comments.destroy', [$article, $comment]) }}" style="display: inline">
            @csrf
            @method('DELETE')
            <button type="submit">Удалить</button>
        </form>
    @endcan
    <a href="{{ route('articles.show', $article) }}">К новости</a>
</article>
@endsection
