<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0a1020">
    <title>@yield('title', 'Новостной портал')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header">
        <nav class="site-nav" aria-label="Основная навигация">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand-mark" aria-hidden="true">Н</span>
                <span>Новости сайта</span>
            </a>

            <div class="menu">
                <a href="{{ route('home') }}">Главная</a>
                <a href="{{ route('articles.index') }}">Новости</a>
                <a href="{{ url('/about') }}">О проекте</a>
                <a href="{{ url('/contacts') }}">Контакты</a>

                @auth
                    @can('create', \App\Models\Article::class)
                        <a class="button button-small" href="{{ route('articles.create') }}">Создать новость</a>
                    @endcan

                    @can('moderate-comments')
                        <a class="button button-small button-quiet" href="{{ route('moderation.comments.index') }}">Модерация комментариев</a>
                    @endcan

                    @php
                        $unreadNotifications = auth()->user()->unreadArticleNotifications();
                        $unreadNotificationCount = auth()->user()->unreadArticleNotificationsCount();
                    @endphp
                    <details class="notification-dropdown">
                        <summary>
                            Уведомления
                            <span class="notification-count">{{ $unreadNotificationCount }}</span>
                        </summary>
                        <div class="notification-list">
                            @forelse($unreadNotifications as $notification)
                                @if(isset($notification->data['article_id'], $notification->data['article_title']))
                                    <a href="{{ route('articles.show', ['article' => $notification->data['article_id'], 'notification' => $notification->id]) }}">
                                        {{ $notification->data['article_title'] }}
                                    </a>
                                @endif
                            @empty
                                <span class="notification-empty">Непрочитанных уведомлений нет.</span>
                            @endforelse
                        </div>
                    </details>

                    <span class="user-label">{{ auth()->user()->name }} · {{ auth()->user()->role?->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="logout-form">
                        @csrf
                        <button class="button button-small button-secondary" type="submit">Выйти</button>
                    </form>
                @else
                    <a class="button button-small button-secondary" href="{{ route('login', ['email' => 'moderator@example.com']) }}">Войти как модератор</a>
                    <a class="button button-small" href="{{ route('register') }}">Регистрация</a>
                @endauth
            </div>
        </nav>
    </header>

    <div id="app"></div>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>&copy; {{ date('Y') }} Гумашян Давид Артакович, Группа 251-3210 · Новостной портал</p>
    </footer>
</body>
</html>
