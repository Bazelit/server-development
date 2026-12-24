@extends('layouts.app')

@section('title', 'Новости')

@section('content')
<h1>Новости</h1>

@forelse ($articles as $article)
    <article class="glass-card" style="margin-bottom: 1rem">
        <h2>{{ $article->title }}</h2>
        <p>{{ $article->content }}</p>
        @if ($article->published_at)
            <small>Опубликовано: {{ $article->published_at->format('d.m.Y H:i') }}</small>
        @endif
    </article>
@empty
    <p>Новостей пока нет.</p>
@endforelse

{{ $articles->links() }}
@endsection
