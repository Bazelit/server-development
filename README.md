# Лабораторная работа №11 — широковещательные уведомления

После добавления статьи событие `NewArticleEvent` ставится в database queue и
публикуется через Pusher в публичный канал `articles`. Vue-компонент на страницах сайта
принимает событие Laravel Echo и показывает всплывающее уведомление. Задание `VeryLongJob`
также отправляет письмо модератору.

## Настройка и запуск

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File -Path database\database.sqlite
php artisan migrate --seed
npm install
```

В `.env` укажите `QUEUE_CONNECTION=database`, `BROADCAST_CONNECTION=pusher`, а также
учётные данные приложения из панели Pusher: `PUSHER_APP_ID`, `PUSHER_APP_KEY`,
`PUSHER_APP_SECRET` и `PUSHER_APP_CLUSTER=eu`. Значения `VITE_PUSHER_APP_KEY` и
`VITE_PUSHER_APP_CLUSTER` должны соответствовать Pusher-приложению. Не публикуйте `.env`.
Для сохранения отправки письма из предыдущей лабораторной настройте SMTP-параметры
`MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD` и `MAIL_FROM_ADDRESS`.

Для SQLite требуется включённый PHP-модуль `pdo_sqlite`. После изменения настроек
выполните:

```powershell
php artisan config:clear
npm run build
php artisan serve
```

В отдельном терминале из каталога проекта запустите обработчик очереди:

```powershell
php artisan queue:work
```

Откройте сайт в двух браузерах, авторизуйтесь модератором и создайте статью. Открытые
страницы получат онлайн-уведомление; worker обработает отправку письма модератору.
Тесты запускаются командой `php artisan test`.
