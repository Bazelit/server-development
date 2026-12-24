@extends('layouts.app')

@section('title', 'Комментарии')

@section('content')
<h1>Комментарии к новости «{{ $article->title }}»</h1>

@forelse ($comments as $comment)
    <article class="glass-card" style="margin-bottom: 1rem">
        <h2>{{ $comment->user->name }}</h2>
        <p>{{ $comment->body }}</p>
        <a href="{{ route('articles.comments.show', [$article, $comment]) }}">Открыть</a>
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
    </article>
@empty
    <p>Комментариев пока нет.</p>
@endforelse

{{ $comments->links('pagination::simple-tailwind') }}
@endsection
