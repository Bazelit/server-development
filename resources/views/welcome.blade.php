@extends('layouts.app')

@section('title', 'Главная')

@section('content')
<section class="home-intro">
    <h1>Новости сайта</h1>
    <p>Читайте статьи, оставляйте комментарии и следите за обновлениями.</p>

    <div class="action-row">
        @guest
            <a class="button" href="{{ route('login', ['email' => 'moderator@example.com']) }}">Войти как модератор</a>
            <a class="button button-secondary" href="{{ route('register') }}">Регистрация читателя</a>
        @else
            <a class="button" href="{{ route('articles.index') }}">Все новости</a>
            @can('create', \App\Models\Article::class)
                <a class="button button-secondary" href="{{ route('articles.create') }}">Добавить статью</a>
            @endcan
            @can('moderate-comments')
                <a class="button button-secondary" href="{{ route('moderation.comments.index') }}">Модерация комментариев</a>
            @endcan
        @endguest
    </div>
</section>

@if(isset($news) && count($news) > 0)
    <section aria-labelledby="gallery-heading">
        <div class="section-heading">
            <div>
                <h2 id="gallery-heading">Материалы сайта</h2>
                <p>Фотографии и публикации.</p>
            </div>
            <a class="text-link" href="{{ url('/galery') }}">Открыть галерею</a>
        </div>

        <div class="news-grid">
            @foreach($news as $item)
                <article class="glass-card news-card">
                    <a href="/galery?image={{ urlencode($item['full_image']) }}">
                        <img class="news-image" src="{{ asset($item['preview_image']) }}" alt="{{ $item['title'] }}">
                    </a>
                    <h2>{{ $item['title'] }}</h2>
                    <p>{{ $item['content'] }}</p>
                </article>
            @endforeach
        </div>
    </section>
@endif
@endsection
