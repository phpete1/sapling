@extends('verse-journal::layout')

@section('title', $verse->book->label().' '.$verse->chapter.':'.$verse->verse)

@section('content')
    <article class="verse">
        <h1 class="verse__reference">{{ $verse->book->label() }} {{ $verse->chapter }}:{{ $verse->verse }}</h1>
        @if ($verse->text === null)
            <p class="verse__missing">{{ __('verse-journal::messages.text_missing') }}</p>
        @else
            <blockquote class="verse__text">
                <p>{{ $verse->text }} (<a class="esv-mark" href="https://www.esv.org">{{ __('verse-journal::views.esv.label') }}</a>)</p>
            </blockquote>
        @endif
    </article>

    <div class="verse-actions">
        <a class="button button--secondary" href="{{ route('verses.edit', $verse->id) }}">{{ __('verse-journal::views.show.edit') }}</a>

        <form class="verse-actions__form" method="POST" action="{{ route('verses.destroy', $verse->id) }}">
            @csrf
            @method('DELETE')
            <button class="button button--danger" type="submit">{{ __('verse-journal::views.show.delete') }}</button>
        </form>
    </div>

    <a class="back-link" href="{{ route('verses.index') }}">← {{ __('verse-journal::views.back_to_index') }}</a>

    @include('verse-journal::partials.esv-notice')
@endsection
