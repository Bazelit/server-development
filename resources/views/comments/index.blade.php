@extends('layouts.app')

@section('title', 'Комментарии')

@section('content')
<h1>Комментарии к статье «{{ $article->title }}»</h1>
<p><a href="{{ route('articles.comments.create', $article) }}">Добавить комментарий</a></p>

@forelse ($comments as $comment)
    <article class="glass-card" style="margin-bottom: 1rem">
        <h2>{{ $comment->author }}</h2>
        <p>{{ $comment->body }}</p>
        <a href="{{ route('articles.comments.show', [$article, $comment]) }}">Открыть</a>
        <a href="{{ route('articles.comments.edit', [$article, $comment]) }}">Изменить</a>
        <form method="POST" action="{{ route('articles.comments.destroy', [$article, $comment]) }}" style="display: inline">
            @csrf
            @method('DELETE')
            <button type="submit">Удалить</button>
        </form>
    </article>
@empty
    <p>Комментариев пока нет.</p>
@endforelse

{{ $comments->links() }}
@endsection
