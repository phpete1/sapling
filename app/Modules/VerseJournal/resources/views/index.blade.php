@extends('verse-journal::layout')

@section('title', 'Saved verses')

@section('content')
    <h1 class="page-title">Saved verses</h1>

    @if ($verses->isEmpty())
        <div class="empty-state">
            <p class="empty-state__title">No verses saved yet.</p>
            <p class="empty-state__body">Add a book, chapter and verse to start your journal.</p>
            <a class="button button--primary" href="{{ route('verses.create') }}">Add your first verse</a>
        </div>
    @else
        <div class="verse-list">
            @foreach ($verses as $verse)
                <article class="verse-card">
                    <a class="verse-card__reference" href="{{ route('verses.show', $verse->id) }}">{{ $verse->book->label() }} {{ $verse->chapter }}:{{ $verse->verse }}</a>
                    @if ($verse->text === null)
                        <p class="verse-card__missing">{{ __('verse-journal::messages.text_missing') }}</p>
                    @else
                        <blockquote class="verse-card__text">
                            <p>{{ $verse->text }} (<a class="esv-mark" href="https://www.esv.org">ESV</a>)</p>
                        </blockquote>
                    @endif
                </article>
            @endforeach
        </div>
    @endif

    @include('verse-journal::partials.esv-notice')
@endsection
