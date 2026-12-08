@extends('verse-journal::layout')

@section('title', __('verse-journal::views.index.title'))

@section('content')
    <h1 class="page-title">{{ __('verse-journal::views.index.title') }}</h1>

    @if ($verses->isEmpty())
        <div class="empty-state">
            <p class="empty-state__title">{{ __('verse-journal::views.index.empty_title') }}</p>
            <p class="empty-state__body">{{ __('verse-journal::views.index.empty_body') }}</p>
            <a class="button button--primary" href="{{ route('verses.create') }}">{{ __('verse-journal::views.index.add_first') }}</a>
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
                            <p>{{ $verse->text }} (<a class="esv-mark" href="https://www.esv.org">{{ __('verse-journal::views.esv.label') }}</a>)</p>
                        </blockquote>
                    @endif
                </article>
            @endforeach
        </div>
    @endif

    @include('verse-journal::partials.esv-notice')
@endsection
