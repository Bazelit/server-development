@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
<div class="glass-card">
    <h1>Регистрация</h1>

    @if ($errors->any())
        <div role="alert">
            <p>Проверьте введённые данные:</p>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('auth.registration') }}">
        @csrf
        <p>
            <label for="name">Имя</label><br>
            <input id="name" name="name" value="{{ old('name') }}" required maxlength="255">
        </p>

        <p>
            <label for="email">Email</label><br>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="255">
        </p>

        <p>
            <label for="password">Пароль</label><br>
            <input id="password" name="password" type="password" required minlength="8">
        </p>

        <button type="submit">Отправить</button>
    </form>
</div>
@endsection
