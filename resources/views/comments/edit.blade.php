@extends('layouts.app')

@section('title', 'Редактировать комментарий')

@section('content')
<div class="glass-card">
    <h1>Редактировать комментарий</h1>
    <form method="POST" action="{{ route('articles.comments.update', [$article, $comment]) }}">
        @csrf
        @method('PUT')
        @include('comments.form')
    </form>
</div>
@endsection
