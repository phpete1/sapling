<?php

declare(strict_types=1);

use Modules\VerseJournal\Enums\Book;
use Modules\VerseJournal\Models\Verse;

it('orders verses by the book\'s position in the Bible, not alphabetically', function (): void {
    Verse::factory()
        ->count(5)
        ->sequence(
            ['book' => Book::Revelation],
            ['book' => Book::FirstJohn],
            ['book' => Book::Genesis],
            ['book' => Book::SongOfSolomon],
            ['book' => Book::Exodus],
        )
        ->create();

    $books = Verse::query()->inBibleOrder()->pluck('book')->all();

    expect($books)->toBe([
        Book::Genesis,
        Book::Exodus,
        Book::SongOfSolomon,
        Book::FirstJohn,
        Book::Revelation,
    ]);
});
