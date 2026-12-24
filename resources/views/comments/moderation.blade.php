@extends('layouts.app')

@section('title', 'Модерация комментариев')

@section('content')
<h1>Модерация комментариев</h1>

@if (session('status'))
    <p role="status">{{ session('status') }}</p>
@endif

@forelse ($comments as $comment)
    <article class="glass-card" style="margin-bottom: 1rem">
        <h2>{{ $comment->article->title }}</h2>
        <p><strong>Автор:</strong> {{ $comment->user->name }}</p>
        <p>{{ $comment->body }}</p>
        <form method="POST" action="{{ route('moderation.comments.approve', $comment) }}" style="display: inline">
            @csrf
            <button type="submit">Принять</button>
        </form>
        <form method="POST" action="{{ route('moderation.comments.reject', $comment) }}" style="display: inline">
            @csrf
            @method('DELETE')
            <button type="submit">Отклонить и удалить</button>
        </form>
    </article>
@empty
    <p>Нет комментариев, ожидающих модерации.</p>
@endforelse

{{ $comments->links('pagination::simple-tailwind') }}
@endsection
