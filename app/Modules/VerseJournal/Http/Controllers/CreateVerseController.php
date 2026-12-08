<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Http\Controllers;

use Illuminate\Contracts\View\View;
use Modules\VerseJournal\Enums\Book;

final class CreateVerseController
{
    public function __invoke(): View
    {
        return view('verse-journal::create', [
            'books' => Book::cases(),
        ]);
    }
}
