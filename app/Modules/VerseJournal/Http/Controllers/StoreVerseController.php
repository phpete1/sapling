<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Modules\VerseJournal\Actions\CreateVerseAction;
use Modules\VerseJournal\Enums\Book;
use Modules\VerseJournal\Http\Requests\StoreVerseRequest;

final class StoreVerseController
{
    public function __invoke(StoreVerseRequest $request, CreateVerseAction $createVerse): RedirectResponse
    {
        $verse = $createVerse->handle([
            'book' => Book::from($request->string('book')->toString()),
            'chapter' => $request->integer('chapter'),
            'verse' => $request->integer('verse'),
        ]);

        if ($verse->text === null) {
            return to_route('verses.index')->with('warning', __('verse-journal::messages.saved_without_text'));
        }

        return to_route('verses.index')->with('status', __('verse-journal::messages.saved'));
    }
}
