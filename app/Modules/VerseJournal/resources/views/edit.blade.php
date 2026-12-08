@extends('verse-journal::layout')

@section('title', __('verse-journal::views.edit.title', ['reference' => $verse->book->label().' '.$verse->chapter.':'.$verse->verse]))

@section('content')
    <h1 class="page-title">{{ __('verse-journal::views.edit.title', ['reference' => $verse->book->label().' '.$verse->chapter.':'.$verse->verse]) }}</h1>

    <div class="current-verse">
        <p class="current-verse__label">{{ __('verse-journal::views.edit.current_text') }}</p>
        @if ($verse->text === null)
            <p class="current-verse__missing">{{ __('verse-journal::messages.text_missing') }}</p>
        @else
            <blockquote class="current-verse__text">
                <p>{{ $verse->text }} (<a class="esv-mark" href="https://www.esv.org">{{ __('verse-journal::views.esv.label') }}</a>)</p>
            </blockquote>
        @endif
    </div>

    <form class="edit-form" method="POST" action="{{ route('verses.update', $verse->id) }}">
        @csrf
        @method('PUT')

        @include('verse-journal::partials.verse-fields', ['selectedBook' => $verse->book->value, 'chapter' => $verse->chapter, 'verseNumber' => $verse->verse])

        <p class="edit-form__hint">{{ __('verse-journal::views.edit.hint') }}</p>

        <div class="edit-form__actions">
            <button class="button button--primary" type="submit">{{ __('verse-journal::views.edit.update') }}</button>
            <a class="button button--secondary" href="{{ route('verses.show', $verse->id) }}">{{ __('verse-journal::views.edit.cancel') }}</a>
        </div>
    </form>

    @include('verse-journal::partials.esv-notice')
@endsection
