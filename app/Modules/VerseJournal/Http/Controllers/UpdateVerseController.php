<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Modules\VerseJournal\Actions\UpdateVerseAction;
use Modules\VerseJournal\Enums\Book;
use Modules\VerseJournal\Http\Requests\UpdateVerseRequest;
use Modules\VerseJournal\Queries\VerseByIdQuery;

final class UpdateVerseController
{
    public function __invoke(UpdateVerseRequest $request, VerseByIdQuery $verseById, UpdateVerseAction $updateVerse, int $id): RedirectResponse
    {
        $verse = $verseById->handle($id);

        $updateVerse->handle($verse, [
            'book' => Book::from($request->string('book')->toString()),
            'chapter' => $request->integer('chapter'),
            'verse' => $request->integer('verse'),
        ]);

        if ($verse->text === null) {
            return to_route('verses.show', $id)->with('warning', __('verse-journal::messages.saved_without_text'));
        }

        return to_route('verses.show', $id)->with('status', __('verse-journal::messages.updated'));
    }
}
