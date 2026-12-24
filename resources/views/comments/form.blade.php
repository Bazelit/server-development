@if ($errors->any())
    <div role="alert">
        <p>Исправьте ошибки:</p>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<p>
    <label for="body">Комментарий</label><br>
    <textarea id="body" name="body" rows="5" required minlength="2" maxlength="5000">{{ old('body', $comment?->body) }}</textarea>
</p>
<button type="submit">Сохранить</button>
