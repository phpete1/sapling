<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Lang;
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

it('has a reference made of the book label, chapter and verse', function (): void {
    $verse = Verse::factory()->make(['book' => Book::FirstCorinthians, 'chapter' => 13, 'verse' => 4]);

    expect($verse->reference())->toBe('1 Corinthians 13:4');
});

it('has a reference in the app locale', function (): void {
    Lang::addLines([
        'books.labels.John' => 'Johannes',
        'messages.reference' => ':book :chapter,:verse',
    ], 'de', 'verse-journal');
    app()->setLocale('de');

    $verse = Verse::factory()->make(['book' => Book::John, 'chapter' => 3, 'verse' => 16]);

    expect($verse->reference())->toBe('Johannes 3,16');
});

it('queries through the VerseBuilder', function (): void {
    expect(Verse::query())->toBeInstanceOf(VerseBuilder::class);
});
