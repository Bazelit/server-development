@extends('layouts.app')

@section('title', 'Изменить комментарий')

@section('content')
<div class="glass-card">
    <h1>Редактирование комментария</h1>
    <form method="POST" action="{{ route('articles.comments.update', [$article, $comment]) }}">
        @csrf
        @method('PUT')
        @include('comments.form')
    </form>
</div>
@endsection
