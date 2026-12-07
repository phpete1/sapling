@if ($errors->any())
    <div class="form-errors" role="alert">
        <ul class="form-errors__list">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="field">
    <label class="field__label" for="book">Book</label>
    <select class="field__control" id="book" name="book" required>
        <option value="">Choose a book</option>
        @foreach ($books as $book)
            <option value="{{ $book->value }}" @selected(old('book', $selectedBook) === $book->value)>{{ $book->label() }}</option>
        @endforeach
    </select>
</div>

<div class="field-row">
    <div class="field">
        <label class="field__label" for="chapter">Chapter</label>
        <input class="field__control" id="chapter" name="chapter" type="number" inputmode="numeric" min="1" step="1" value="{{ old('chapter', $chapter) }}" required>
    </div>

    <div class="field">
        <label class="field__label" for="verse">Verse</label>
        <input class="field__control" id="verse" name="verse" type="number" inputmode="numeric" min="1" step="1" value="{{ old('verse', $verseNumber) }}" required>
    </div>
</div>
