<?php

declare(strict_types=1);

use Modules\VerseJournal\Builders\VerseBuilder;
use Modules\VerseJournal\Enums\Book;
use Modules\VerseJournal\Models\Verse;

it('casts the book to the Book enum and the chapter and verse to integers', function (): void {
    $verse = Verse::factory()->create(['book' => Book::John->value, 'chapter' => '3', 'verse' => '16']);

    $fresh = $verse->fresh();

    expect($fresh?->book)->toBe(Book::John)
        ->and($fresh?->chapter)->toBe(3)
        ->and($fresh?->verse)->toBe(16);
});

it('queries through the VerseBuilder', function (): void {
    expect(Verse::query())->toBeInstanceOf(VerseBuilder::class);
});
