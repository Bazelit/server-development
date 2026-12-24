@extends('layouts.app')

@section('title', 'Редактировать новость')

@section('content')
<div class="glass-card">
    <h1>Редактировать новость</h1>
    <form method="POST" action="{{ route('articles.update', $article) }}">
        @csrf
        @method('PUT')
        @include('articles.form')
    </form>
    <p><a href="{{ route('articles.show', $article) }}">Отмена</a></p>
</div>
@endsection
