<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laravel App')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --primary: #6c5ce7;
            --secondary: #a29bfe;
            --bg-color: #0f172a;
            --text-color: #f8fafc;
            --card-bg: rgba(255, 255, 255, 0.05);
            --card-border: rgba(255, 255, 255, 0.1);
        }

        body {
            margin: 0;
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        header {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--card-border);
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
            text-decoration: none;
            background: linear-gradient(to right, #6c5ce7, #00cec9);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .menu a {
            color: var(--text-color);
            text-decoration: none;
            margin-left: 1.5rem;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .menu a:hover {
            color: var(--secondary);
        }

        .notification-dropdown {
            position: relative;
            display: inline-block;
        }

        .notification-dropdown summary {
            cursor: pointer;
            list-style: none;
        }

        .notification-count {
            display: inline-block;
            min-width: 1.4rem;
            padding: 0.1rem 0.35rem;
            text-align: center;
            background: var(--primary);
            border-radius: 999px;
        }

        .notification-list {
            position: absolute;
            top: calc(100% + 0.75rem);
            right: 0;
            z-index: 200;
            width: min(20rem, 80vw);
            padding: 0.5rem;
            background: #1e293b;
            border: 1px solid var(--card-border);
            border-radius: 0.75rem;
            box-shadow: 0 12px 32px rgb(15 23 42 / 35%);
        }

        .notification-list a,
        .notification-empty {
            display: block;
            padding: 0.65rem 0.75rem;
            margin: 0;
            border-radius: 0.5rem;
        }

        .notification-list a:hover {
            background: rgb(255 255 255 / 8%);
        }

        main {
            flex: 1;
            padding: 2rem;
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
            box-sizing: border-box;
        }

        footer {
            background: rgba(15, 23, 42, 0.9);
            border-top: 1px solid var(--card-border);
            text-align: center;
            padding: 1.5rem;
            margin-top: auto;
        }

        h1 {
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
            color: var(--text-color);
        }

        p {
            line-height: 1.6;
            color: #cbd5e1;
        }

        .glass-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 16px;
            padding: 2rem;
            backdrop-filter: blur(10px);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .glass-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <a href="/" class="logo">MyPremiumApp</a>
            <div class="menu">
                <a href="/">Главная</a>
                <a href="{{ route('articles.index') }}">Новости</a>
                @can('create', \App\Models\Article::class)
                    <a href="{{ route('articles.create') }}">Создать новость</a>
                @endcan
                <a href="/about">О нас</a>
                <a href="/contacts">Контакты</a>
                @auth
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
                    @can('moderate-comments')
                        <a href="{{ route('moderation.comments.index') }}">Модерация комментариев</a>
                    @endcan
                    <span>{{ auth()->user()->name }} — {{ auth()->user()->role?->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline">
                        @csrf
                        <button type="submit">Выйти</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Войти</a>
                    <a href="{{ route('register') }}">Регистрация</a>
                @endauth
            </div>
        </nav>
    </header>

    <div id="app"></div>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>&copy; {{ date('Y') }} Гумашян Давид Артакович, Группа 251-3210</p>
    </footer>
</body>
</html>
