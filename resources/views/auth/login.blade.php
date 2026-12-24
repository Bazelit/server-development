@extends('layouts.app')

@section('title', 'Вход')

@section('content')
<div class="glass-card">
    <h1>Вход</h1>

    @if (session('status'))
        <p role="status">{{ session('status') }}</p>
    @endif

    @if ($errors->any())
        <div role="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <p>
            <label for="email">Email</label><br>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required>
        </p>
        <p>
            <label for="password">Пароль</label><br>
            <input id="password" name="password" type="password" required>
        </p>
        <button type="submit">Войти</button>
    </form>

    <p><a href="{{ route('register') }}">Создать аккаунт</a></p>
</div>
@endsection
