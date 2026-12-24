@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
<div class="auth-shell">
    <div class="glass-card auth-card">
        <h1>Регистрация</h1>

        @if ($errors->any())
            <div class="form-errors" role="alert">
                <p>Проверьте введённые данные:</p>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            <p>
                <label for="name">Имя</label>
                <input id="name" name="name" value="{{ old('name') }}" required minlength="2" maxlength="255">
            </p>
            <p>
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="255">
            </p>
            <p>
                <label for="password">Пароль</label>
                <input id="password" name="password" type="password" required minlength="8">
            </p>
            <p>
                <label for="password_confirmation">Повторите пароль</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8">
            </p>
            <button class="button" type="submit">Зарегистрироваться</button>
        </form>

        <p><a class="text-link" href="{{ route('login') }}">Уже есть аккаунт? Войти</a></p>
    </div>
</div>
@endsection
