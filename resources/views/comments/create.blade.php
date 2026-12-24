@extends('layouts.app')

@section('title', 'Новый комментарий')

@section('content')
<div class="glass-card">
    <h1>Комментарий к статье «{{ $article->title }}»</h1>
    <form method="POST" action="{{ route('articles.comments.store', $article) }}">
        @csrf
        @include('comments.form', ['comment' => null])
    </form>
</div>
@endsection
