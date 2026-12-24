@extends('layouts.app')

@section('title', 'Статьи')

@section('content')
<h1>Статьи</h1>

@forelse ($articles as $article)
    <article class="glass-card" style="margin-bottom: 1rem">
        <h2><a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a></h2>
        <p>{{ \Illuminate\Support\Str::limit($article->body, 200) }}</p>
    </article>
@empty
    <p>Статей пока нет. Создайте их через фабрику или добавьте в базу данных.</p>
@endforelse

{{ $articles->links() }}
@endsection
