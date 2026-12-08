<?php

declare(strict_types=1);

use Modules\VerseJournal\Enums\Book;
use Modules\VerseJournal\Models\Verse;
use Modules\VerseJournal\Queries\SavedVersesQuery;

it('returns every saved verse in Bible order, then by chapter, then by verse', function (): void {
    Verse::factory()
        ->count(5)
        ->sequence(
            ['book' => Book::John, 'chapter' => 3, 'verse' => 16],
            ['book' => Book::Romans, 'chapter' => 8, 'verse' => 28],
            ['book' => Book::John, 'chapter' => 3, 'verse' => 2],
            ['book' => Book::John, 'chapter' => 1, 'verse' => 14],
            ['book' => Book::Genesis, 'chapter' => 50, 'verse' => 20],
        )
        ->create();

    $references = resolve(SavedVersesQuery::class)->handle()
        ->map(fn (Verse $verse): string => $verse->book->reference($verse->chapter, $verse->verse))
        ->all();

    expect($references)->toBe([
        'Genesis 50:20',
        'John 1:14',
        'John 3:2',
        'John 3:16',
        'Romans 8:28',
    ]);
});
