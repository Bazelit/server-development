@extends('layouts.app')

@section('title', 'Главная страница')

@section('content')
<style>
    .news-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 2rem;
        margin-top: 2rem;
    }

    .news-item {
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    .news-item img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 12px;
        margin-bottom: 1rem;
        transition: transform 0.3s ease;
    }

    .news-item a {
        display: block;
        overflow: hidden;
        border-radius: 12px;
        margin-bottom: 1rem;
    }

    .news-item a:hover img {
        transform: scale(1.05);
    }

    .news-item h2 {
        font-size: 1.5rem;
        margin-top: 0;
        margin-bottom: 0.5rem;
        color: var(--primary);
    }

    .news-item p {
        flex: 1;
        margin-bottom: 1rem;
    }
</style>

<h1>Добро пожаловать!</h1>
<p>Это главная страница нашего нового приложения. Здесь представлены последние новости:</p>

@if(isset($news) && count($news) > 0)
    <div class="news-grid">
        @foreach($news as $item)
            <div class="glass-card news-item">
                <a href="/galery?image={{ urlencode($item['full_image']) }}">
                    <img src="{{ asset($item['preview_image']) }}" alt="{{ $item['title'] }}">
                </a>
                <h2>{{ $item['title'] }}</h2>
                <p>{{ $item['content'] }}</p>
            </div>
        @endforeach
    </div>
@else
    <p>Новостей пока нет.</p>
@endif
@endsection
