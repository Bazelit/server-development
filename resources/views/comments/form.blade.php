@if ($errors->any())
    <div role="alert">
        <p>Проверьте введённые данные:</p>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<label for="author">Имя</label>
<input id="author" name="author" value="{{ old('author', $comment?->author) }}" required minlength="2" maxlength="100">

<label for="body">Комментарий</label>
<textarea id="body" name="body" required maxlength="5000">{{ old('body', $comment?->body) }}</textarea>

<button type="submit">Сохранить</button>
