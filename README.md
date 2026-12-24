# Лабораторная работа №14 — планировщик задач

Middleware `RecordArticleView` сохраняет URL успешного запроса на просмотр новости
в таблицу `article_views`. Команда `usage:send-daily-report` считает просмотры новостей
и новые комментарии за текущий день и отправляет отчёт всем модераторам. Команда
зарегистрирована в планировщике с частотой `everyMinute()`.

## Настройка и запуск

```powershell
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File -Path database\database.sqlite
php artisan migrate --seed
php artisan config:clear
npm run build
php artisan serve
```

Для SQLite требуется включённый PHP-модуль `pdo_sqlite`. Настройте `MAIL_HOST`,
`MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_SCHEME` и `MAIL_FROM_ADDRESS`
в локальном `.env`, чтобы отправлять письма через ваш SMTP-сервер. Не публикуйте `.env`.

Откройте несколько новостей, затем выполните команду отчёта вручную:

```powershell
php artisan usage:send-daily-report
```

Планировщик зарегистрирован в `routes/console.php`. Проверьте расписание командой
`php artisan schedule:list`; для однократного запуска готовых заданий используйте
`php artisan schedule:run`. В Laravel 13 для этого проекта используется `routes/console.php`,
а не `app/Console/Kernel.php`.

Тесты запускаются командой `php artisan test`.
