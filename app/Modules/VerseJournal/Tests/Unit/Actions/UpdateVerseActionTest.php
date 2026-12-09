<?php

declare(strict_types=1);

use Illuminate\Http\Client\Request;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Modules\VerseJournal\Actions\UpdateVerseAction;
use Modules\VerseJournal\Data\UpdateVerseData;
use Modules\VerseJournal\Enums\Book;
use Modules\VerseJournal\Models\Verse;

beforeEach(function (): void {
    config(['esv.url' => 'https://api.esv.org/v3', 'esv.key' => 'secret', 'esv.retries' => 1]);
});

it('refetches the text when any part of the reference changes', function (Book $book, int $chapter, int $verseNumber, string $reference): void {
    $verse = Verse::factory()->create(['book' => Book::John, 'chapter' => 3, 'verse' => 16, 'text' => 'Old text']);
    Http::fake(['api.esv.org/v3/passage/text/*' => Http::response(['passages' => ["New text\n"]])]);

    resolve(UpdateVerseAction::class)->handle($verse, new UpdateVerseData(book: $book, chapter: $chapter, verse: $verseNumber));

    Http::assertSent(fn (Request $request): bool => $request['q'] === $reference);
    $this->assertDatabaseHas('verses', [
        'id' => $verse->id,
        'book' => $book->value,
        'chapter' => $chapter,
        'verse' => $verseNumber,
        'text' => 'New text',
    ]);
})->with([
    'book' => [Book::FirstJohn, 3, 16, '1 John 3:16'],
    'chapter' => [Book::John, 4, 16, 'John 4:16'],
    'verse' => [Book::John, 3, 17, 'John 3:17'],
]);

it('keeps the saved text and skips the API when the reference is unchanged', function (): void {
    $verse = Verse::factory()->create(['book' => Book::John, 'chapter' => 3, 'verse' => 16, 'text' => 'Saved text']);

    resolve(UpdateVerseAction::class)->handle($verse, new UpdateVerseData(book: Book::John, chapter: 3, verse: 16));

    $this->assertDatabaseHas('verses', ['id' => $verse->id, 'text' => 'Saved text']);
});

it('leaves the verse unchanged when the ESV API fails', function (): void {
    $verse = Verse::factory()->create(['book' => Book::John, 'chapter' => 3, 'verse' => 16, 'text' => 'Saved text']);
    Http::fake(['api.esv.org/v3/passage/text/*' => Http::response(status: 500)]);

    expect(fn () => resolve(UpdateVerseAction::class)->handle($verse, new UpdateVerseData(book: Book::Romans, chapter: 8, verse: 28)))
        ->toThrow(RequestException::class);

    $this->assertDatabaseHas('verses', ['id' => $verse->id, 'book' => Book::John->value, 'chapter' => 3, 'verse' => 16, 'text' => 'Saved text']);
});

it('leaves the verse unchanged when the reference changes with no ESV API key set', function (): void {
    config(['esv.key' => '']);
    $verse = Verse::factory()->create(['book' => Book::John, 'chapter' => 3, 'verse' => 16, 'text' => 'For God so loved the world']);
    Http::fake();

    expect(fn () => resolve(UpdateVerseAction::class)->handle($verse, new UpdateVerseData(book: Book::Romans, chapter: 8, verse: 28)))
        ->toThrow(RuntimeException::class);

    Http::assertNothingSent();
    $this->assertDatabaseHas('verses', ['id' => $verse->id, 'book' => Book::John->value, 'chapter' => 3, 'verse' => 16, 'text' => 'For God so loved the world']);
});

it('fills in missing text on re-save, even with the same reference', function (): void {
    $verse = Verse::factory()->withoutText()->create(['book' => Book::John, 'chapter' => 3, 'verse' => 16]);
    Http::fake(['api.esv.org/v3/passage/text/*' => Http::response(['passages' => ["For God so loved the world\n"]])]);

    resolve(UpdateVerseAction::class)->handle($verse, new UpdateVerseData(book: Book::John, chapter: 3, verse: 16));

    Http::assertSent(fn (Request $request): bool => $request['q'] === 'John 3:16');
    $this->assertDatabaseHas('verses', ['id' => $verse->id, 'text' => 'For God so loved the world']);
});

it('throws instead of re-saving missing text while no ESV API key is set', function (): void {
    config(['esv.key' => '']);
    $verse = Verse::factory()->withoutText()->create(['book' => Book::John, 'chapter' => 3, 'verse' => 16]);
    Http::fake();

    expect(fn () => resolve(UpdateVerseAction::class)->handle($verse, new UpdateVerseData(book: Book::John, chapter: 3, verse: 16)))
        ->toThrow(RuntimeException::class);

    Http::assertNothingSent();
    $this->assertDatabaseHas('verses', ['id' => $verse->id, 'text' => null]);
});
