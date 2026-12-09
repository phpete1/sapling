<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Modules\VerseJournal\Actions\UpdateVerseAction;
use Modules\VerseJournal\Http\Requests\UpdateVerseRequest;
use Modules\VerseJournal\Queries\VerseByIdQuery;

final class UpdateVerseController
{
    public function __invoke(UpdateVerseRequest $request, VerseByIdQuery $verseById, UpdateVerseAction $updateVerse, int $id): RedirectResponse
    {
        $verse = $verseById->handle($id);

        $updateVerse->handle($verse, $request->toData());

        return to_route('verses.show', $id)->with('status', __('verse-journal::messages.updated'));
    }
}
