@if ($errors->any())
    <div role="alert">
        <p>Исправьте ошибки в форме:</p>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<p>
    <label for="title">Заголовок</label><br>
    <input id="title" name="title" value="{{ old('title', $article?->title) }}" required minlength="3" maxlength="255">
</p>

<p>
    <label for="content">Текст новости</label><br>
    <textarea id="content" name="content" rows="8" required minlength="10" maxlength="10000">{{ old('content', $article?->content) }}</textarea>
</p>

<p>
    <label for="published_at">Дата публикации</label><br>
    <input
        id="published_at"
        name="published_at"
        type="datetime-local"
        value="{{ old('published_at', $article?->published_at?->format('Y-m-d\TH:i')) }}"
    >
</p>

<button type="submit">Сохранить</button>
