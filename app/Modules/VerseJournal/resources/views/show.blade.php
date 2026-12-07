@extends('verse-journal::layout')

@section('title', $verse->book->label().' '.$verse->chapter.':'.$verse->verse)

@section('content')
    <article class="verse">
        <h1 class="verse__reference">{{ $verse->book->label() }} {{ $verse->chapter }}:{{ $verse->verse }}</h1>
        @if ($verse->text === null)
            <p class="verse__missing">{{ __('verse-journal::messages.text_missing') }}</p>
        @else
            <blockquote class="verse__text">
                <p>{{ $verse->text }} (<a class="esv-mark" href="https://www.esv.org">ESV</a>)</p>
            </blockquote>
        @endif
    </article>

    <div class="verse-actions">
        <a class="button button--secondary" href="{{ route('verses.edit', $verse->id) }}">Edit</a>

        <form class="verse-actions__form" method="POST" action="{{ route('verses.destroy', $verse->id) }}">
            @csrf
            @method('DELETE')
            <button class="button button--danger" type="submit">Delete</button>
        </form>
    </div>

    <a class="back-link" href="{{ route('verses.index') }}">← Back to saved verses</a>

    @include('verse-journal::partials.esv-notice')
@endsection
