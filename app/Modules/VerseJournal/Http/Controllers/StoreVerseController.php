<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Modules\VerseJournal\Actions\CreateVerseAction;
use Modules\VerseJournal\Http\Requests\StoreVerseRequest;

final class StoreVerseController
{
    public function __invoke(StoreVerseRequest $request, CreateVerseAction $createVerse): RedirectResponse
    {
        $createVerse->handle($request->toData());

        return to_route('verses.index')->with('status', __('verse-journal::messages.saved'));
    }
}
