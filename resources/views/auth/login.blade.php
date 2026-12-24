@extends('layouts.app')

@section('title', 'Вход')

@section('content')
<div class="auth-shell">
    <div class="glass-card auth-card">
        <h1>Вход</h1>
        <p>Введите email и пароль.</p>

        @if (session('status'))
            <p class="status-message" role="status">{{ session('status') }}</p>
        @endif

        @if ($errors->any())
            <div class="form-errors" role="alert">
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
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', request('email')) }}" autocomplete="username" required>
            </p>
            <p>
                <label for="password">Пароль</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
            </p>
            <button class="button" type="submit">Войти</button>
        </form>

        <p>Ещё нет аккаунта? <a class="text-link" href="{{ route('register') }}">Зарегистрироваться</a></p>
    </div>
</div>
@endsection
