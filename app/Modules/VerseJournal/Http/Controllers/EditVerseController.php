<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Http\Controllers;

use Illuminate\Contracts\View\View;
use Modules\VerseJournal\Enums\Book;
use Modules\VerseJournal\Http\Requests\EditVerseRequest;
use Modules\VerseJournal\Queries\VerseByIdQuery;

final class EditVerseController
{
    public function __invoke(EditVerseRequest $request, VerseByIdQuery $verseById, int $id): View
    {
        return view('verse-journal::edit', [
            'verse' => $verseById->handle($id),
            'books' => Book::cases(),
            'copyright' => config()->string('esv.copyright'),
        ]);
    }
}
