<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Modules\VerseJournal\Actions\DestroyVerseAction;
use Modules\VerseJournal\Http\Requests\DestroyVerseRequest;
use Modules\VerseJournal\Queries\VerseByIdQuery;

final class DestroyVerseController
{
    public function __invoke(DestroyVerseRequest $request, VerseByIdQuery $verseById, DestroyVerseAction $destroyVerse, int $id): RedirectResponse
    {
        $destroyVerse->handle($verseById->handle($id));

        return to_route('verses.index')->with('status', __('verse-journal::messages.deleted'));
    }
}
