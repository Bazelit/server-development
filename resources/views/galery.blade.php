@extends('layouts.app')

@section('title', 'Галерея')

@section('content')
<style>
    .gallery-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-top: 2rem;
    }
    .gallery-container img {
        max-width: 100%;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    }
    .back-link {
        margin-top: 2rem;
        color: var(--primary);
        text-decoration: none;
        font-weight: bold;
        transition: color 0.3s ease;
    }
    .back-link:hover {
        color: var(--primary-hover);
    }
</style>

<div class="gallery-container">
    <h1>Просмотр изображения</h1>
    @if(!empty($image))
        <img src="{{ asset($image) }}" alt="Полное изображение">
    @else
        <p>Изображение не найдено.</p>
    @endif
    <a href="/" class="back-link">← Вернуться на главную</a>
</div>
@endsection
