@extends('layouts.app')

@section('title', 'Добавить новость')

@section('content')
<div class="glass-card">
    <h1>Добавить новость</h1>
    <form method="POST" action="{{ route('articles.store') }}">
        @csrf
        @include('articles.form', ['article' => null])
    </form>
    <p><a href="{{ route('articles.index') }}">К списку новостей</a></p>
</div>
@endsection
