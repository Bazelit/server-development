# Лабораторная работа №8 — e-mail рассылка

При создании статьи модератору отправляется письмо с заголовком, текстом и датой
публикации статьи. Отправка выполняется только после сохранения статьи в БД.

## Настройка SMTP

1. Создайте файл `.env` из `.env.example`.
2. Укажите адрес модератора в `MODERATOR_EMAIL`. Это адрес также используется для
   учётной записи модератора при заполнении БД.
3. Укажите в `MAIL_USERNAME` почтовый адрес Mail.ru, а в `MAIL_PASSWORD` — пароль
   для внешнего приложения, созданный в настройках учётной записи Mail.ru.
4. Не публикуйте и не добавляйте `.env` с паролем в систему контроля версий.

Для SMTP уже указаны `smtp.mail.ru`, порт `465`, TLS-схема `smtps` и
`MAIL_ENCRYPTION=ssl`. `MAIL_FROM_ADDRESS` задан как `test@mospolytech.ru` согласно
условию задания; почтовый сервис должен разрешать отправку с этого адреса.

## Запуск

```powershell
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File -Path database\database.sqlite
php artisan migrate --seed
php artisan serve
```

Для SQLite требуется включённый PHP-модуль `pdo_sqlite`. Тесты запускаются командой
`php artisan test`.
