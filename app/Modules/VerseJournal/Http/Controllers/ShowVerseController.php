<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Http\Controllers;

use Illuminate\Contracts\View\View;
use Modules\VerseJournal\Http\Requests\ShowVerseRequest;
use Modules\VerseJournal\Queries\VerseByIdQuery;

final class ShowVerseController
{
    public function __invoke(ShowVerseRequest $request, VerseByIdQuery $verseById, int $id): View
    {
        return view('verse-journal::show', [
            'verse' => $verseById->handle($id),
            'copyright' => config()->string('esv.copyright'),
        ]);
    }
}
