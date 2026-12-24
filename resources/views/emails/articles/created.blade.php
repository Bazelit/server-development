<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавлена новая статья</title>
</head>
<body>
    <h1>Добавлена новая статья</h1>
    <h2>{{ $article->title }}</h2>
    <p>{{ $article->content }}</p>
    <p>Дата публикации: {{ $article->published_at?->format('d.m.Y H:i') ?? 'не указана' }}</p>
</body>
</html>
