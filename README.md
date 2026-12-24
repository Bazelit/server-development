# Лабораторная работа №15 — Backend REST API

REST API подключён через `routes/api.php`; обработчики находятся в
`app/Http/Controllers/API`. Ответы API — JSON. Для совместимости с предыдущими
лабораторными браузерные маршруты в `routes/web.php` сохранены.

## Настройка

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

Для SQLite требуется включённый PHP-модуль `pdo_sqlite`. Для отправки писем при
создании статьи настройте SMTP в `.env` и запустите `php artisan queue:work`.

## Запросы в Postman

Базовый адрес: `http://127.0.0.1:8000`. Для запросов с JSON задайте заголовок
`Accept: application/json` и используйте `Body > raw > JSON`.

1. `POST /api/register` — поля `name`, `email`, `password`,
   `password_confirmation`; возвращает созданного читателя.
2. `POST /api/login` — поля `email`, `password`; в ответе вернётся `access_token`.
3. Для защищённых запросов задайте `Authorization: Bearer <access_token>`.
4. `GET /api/news` и `GET /api/news/{id}` — список и просмотр новостей.
5. Для создания, изменения и удаления используйте токен модератора:
   `POST /api/news`, `PUT /api/news/{id}`, `DELETE /api/news/{id}`.
6. `POST /api/logout` отзывает текущий токен.

При создании статьи API возвращает JSON-объект статьи и сообщение, а также
сохраняет существующие побочные эффекты: уведомление читателям и задание очереди.
Тесты запускаются командой `php artisan test`.
