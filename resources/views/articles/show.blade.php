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
    @can('update', $article)
        <p><a href="{{ route('articles.edit', $article) }}">Редактировать</a></p>
    @endcan
    @can('delete', $article)
        <form method="POST" action="{{ route('articles.destroy', $article) }}">
            @csrf
            @method('DELETE')
            <button type="submit">Удалить новость</button>
        </form>
    @endcan
    <p><a href="{{ route('articles.index') }}">К списку новостей</a></p>
</article>

<section>
    <h2>Комментарии</h2>
    @can('create', [\App\Models\Comment::class, $article])
        <p><a href="{{ route('articles.comments.create', $article) }}">Добавить комментарий</a></p>
    @endcan

    @forelse ($comments as $comment)
        <article class="glass-card" style="margin-bottom: 1rem">
            <h3>{{ $comment->author }}</h3>
            <p>{{ $comment->body }}</p>
            <a href="{{ route('articles.comments.show', [$article, $comment]) }}">Открыть</a>
            @can('update', $comment)
                <a href="{{ route('articles.comments.edit', [$article, $comment]) }}">Изменить</a>
            @endcan
            @can('delete', $comment)
                <form method="POST" action="{{ route('articles.comments.destroy', [$article, $comment]) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Удалить комментарий</button>
                </form>
            @endcan
        </article>
    @empty
        <p>Комментариев пока нет.</p>
    @endforelse
    {{ $comments->links('pagination::simple-tailwind') }}
</section>
@endsection
