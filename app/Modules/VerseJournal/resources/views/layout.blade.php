<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="color-scheme" content="light">

        <title>@yield('title') · {{ __('verse-journal::views.layout.brand') }}</title>

        @vite('app/Modules/VerseJournal/resources/css/verse-journal.css')
    </head>
    <body class="page">
        <header class="site-header">
            <div class="site-header__inner">
                <a class="site-header__brand" href="{{ route('verses.index') }}">
                    <span class="site-header__logo" aria-hidden="true">🌱</span>
                    {{ __('verse-journal::views.layout.brand') }}
                </a>
                <a class="site-header__action" href="{{ route('verses.create') }}">{{ __('verse-journal::views.layout.add_verse') }}</a>
            </div>
        </header>

        @if (session('status'))
            <div class="flash">
                <p class="flash__message" role="status">{{ session('status') }}</p>
            </div>
        @endif

        @if (session('warning'))
            <div class="flash">
                <p class="flash__message flash__message--warning" role="status">{{ session('warning') }}</p>
            </div>
        @endif

        <main class="page__main">
            @yield('content')
        </main>
    </body>
</html>
