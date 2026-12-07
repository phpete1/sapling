<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Http\Controllers;

use Illuminate\Contracts\View\View;
use Modules\VerseJournal\Http\Requests\IndexVerseRequest;
use Modules\VerseJournal\Queries\SavedVersesQuery;

final class IndexVerseController
{
    public function __invoke(IndexVerseRequest $request, SavedVersesQuery $savedVerses): View
    {
        return view('verse-journal::index', [
            'verses' => $savedVerses->handle(),
            'copyright' => config()->string('esv.copyright'),
        ]);
    }
}
