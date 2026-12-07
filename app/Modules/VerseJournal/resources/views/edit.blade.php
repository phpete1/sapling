@extends('verse-journal::layout')

@section('title', 'Edit '.$verse->book->label().' '.$verse->chapter.':'.$verse->verse)

@section('content')
    <h1 class="page-title">Edit {{ $verse->book->label() }} {{ $verse->chapter }}:{{ $verse->verse }}</h1>

    <div class="current-verse">
        <p class="current-verse__label">Current text</p>
        @if ($verse->text === null)
            <p class="current-verse__missing">{{ __('verse-journal::messages.text_missing') }}</p>
        @else
            <blockquote class="current-verse__text">
                <p>{{ $verse->text }} (<a class="esv-mark" href="https://www.esv.org">ESV</a>)</p>
            </blockquote>
        @endif
    </div>

    <form class="edit-form" method="POST" action="{{ route('verses.update', $verse->id) }}">
        @csrf
        @method('PUT')

        @include('verse-journal::partials.verse-fields', ['selectedBook' => $verse->book->value, 'chapter' => $verse->chapter, 'verseNumber' => $verse->verse])

        <p class="edit-form__hint">Changing the reference fetches the new text from the ESV API.</p>

        <div class="edit-form__actions">
            <button class="button button--primary" type="submit">Update verse</button>
            <a class="button button--secondary" href="{{ route('verses.show', $verse->id) }}">Cancel</a>
        </div>
    </form>

    @include('verse-journal::partials.esv-notice')
@endsection
