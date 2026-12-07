@extends('verse-journal::layout')

@section('title', 'Add a verse')

@section('content')
    <h1 class="page-title">Add a verse</h1>
    <p class="page-intro">The text is fetched from the ESV API and saved with the reference.</p>

    <form class="create-form" method="POST" action="{{ route('verses.store') }}">
        @csrf

        @include('verse-journal::partials.verse-fields', ['selectedBook' => null, 'chapter' => null, 'verseNumber' => null])

        <div class="create-form__actions">
            <button class="button button--primary" type="submit">Save verse</button>
        </div>
    </form>

    <a class="back-link" href="{{ route('verses.index') }}">← Back to saved verses</a>
@endsection
