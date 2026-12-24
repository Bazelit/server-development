@extends('layouts.app')

@section('title', 'Главная страница')

@section('content')
<div class="glass-card">
    <h1>Добро пожаловать!</h1>
    <p>Читайте статьи и оставляйте к ним комментарии.</p>
    <a href="{{ route('articles.index') }}">Перейти к статьям</a>
</div>
@endsection
