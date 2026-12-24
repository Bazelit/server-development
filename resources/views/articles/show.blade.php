@extends('layouts.app')

@section('title', $article->title)

@section('content')
<article class="glass-card">
    <h1>{{ $article->title }}</h1>
    <p>{{ $article->body }}</p>
</article>

<section>
    <h2>Комментарии</h2>
    @if (session('status'))
        <p role="status">{{ session('status') }}</p>
    @endif
    <p><a href="{{ route('articles.comments.index', $article) }}">Все комментарии</a></p>
    <p><a href="{{ route('articles.comments.create', $article) }}">Добавить комментарий</a></p>

    @forelse ($comments as $comment)
        <article class="glass-card" style="margin-bottom: 1rem">
            <h3>{{ $comment->author }}</h3>
            <p>{{ $comment->body }}</p>
            <a href="{{ route('articles.comments.show', [$article, $comment]) }}">Открыть</a>
            <a href="{{ route('articles.comments.edit', [$article, $comment]) }}">Изменить</a>
            <form method="POST" action="{{ route('articles.comments.destroy', [$article, $comment]) }}">
                @csrf
                @method('DELETE')
                <button type="submit">Удалить</button>
            </form>
        </article>
    @empty
        <p>Комментариев пока нет.</p>
    @endforelse

    {{ $comments->links() }}
</section>
@endsection
