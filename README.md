# Лабораторная работа №10 — очередь отправки уведомлений

После создания статьи уведомление модератору ставится в очередь database. Задание
`VeryLongJob` отправляет письмо, когда его обработает worker. Миграция `jobs` создаёт
таблицы очереди и не требует отдельного пакета.

## Запуск

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File -Path database\database.sqlite
php artisan migrate --seed
php artisan serve
```

Для SQLite требуется включённый PHP-модуль `pdo_sqlite`. В `.env` задайте
`QUEUE_CONNECTION=database` и SMTP-параметры (`MAIL_HOST`, `MAIL_PORT`,
`MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`).

В отдельном терминале из каталога проекта запустите обработчик очереди:

```powershell
php artisan queue:work
```

Создайте статью в приложении. Сначала задание появится в таблице `jobs`, затем worker
обработает его и отправит письмо модератору. Тесты запускаются командой
`php artisan test`.
