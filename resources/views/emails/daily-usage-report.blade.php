<!DOCTYPE html>
<html lang="ru">
<body>
    <h1>Ежедневная статистика сайта</h1>
    <p>Дата: {{ $reportDate }}</p>
    <ul>
        <li>Просмотры новостей: {{ $articleViews }}</li>
        <li>Новые комментарии: {{ $newComments }}</li>
    </ul>
</body>
</html>
