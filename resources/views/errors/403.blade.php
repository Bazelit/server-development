@extends('layouts.app')

@section('title', 'Доступ запрещён')

@section('content')
<div class="glass-card" role="alert">
    <h1>Доступ запрещён</h1>
    <p>{{ $message }}</p>
    <a href="{{ route('articles.index') }}">Вернуться к новостям</a>
</div>
@endsection
