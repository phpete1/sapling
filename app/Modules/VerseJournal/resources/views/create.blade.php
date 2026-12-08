@extends('verse-journal::layout')

@section('title', __('verse-journal::views.create.title'))

@section('content')
    <h1 class="page-title">{{ __('verse-journal::views.create.title') }}</h1>
    <p class="page-intro">{{ __('verse-journal::views.create.intro') }}</p>

    <form class="create-form" method="POST" action="{{ route('verses.store') }}">
        @csrf

        @include('verse-journal::partials.verse-fields', ['selectedBook' => null, 'chapter' => null, 'verseNumber' => null])

        <div class="create-form__actions">
            <button class="button button--primary" type="submit">{{ __('verse-journal::views.create.save') }}</button>
        </div>
    </form>

    <a class="back-link" href="{{ route('verses.index') }}">← {{ __('verse-journal::views.back_to_index') }}</a>
@endsection
