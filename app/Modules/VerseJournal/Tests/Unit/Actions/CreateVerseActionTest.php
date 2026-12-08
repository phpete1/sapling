<?php

declare(strict_types=1);

use Illuminate\Http\Client\Request;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Modules\VerseJournal\Actions\CreateVerseAction;
use Modules\VerseJournal\Enums\Book;
use Modules\VerseJournal\Models\Verse;

beforeEach(function (): void {
    config(['esv.url' => 'https://api.esv.org/v3', 'esv.key' => 'secret', 'esv.retries' => 1]);
});

it('fetches the verse text from the ESV API and saves it, trimmed', function (): void {
    Http::fake(['api.esv.org/v3/passage/text/*' => Http::response(['passages' => ["  For God so loved the world\n\n"]])]);

    $verse = resolve(CreateVerseAction::class)->handle(['book' => Book::John, 'chapter' => 3, 'verse' => 16]);

    expect($verse->text)->toBe('For God so loved the world');
    Http::assertSent(fn (Request $request): bool => $request['q'] === 'John 3:16');
    $this->assertDatabaseHas('verses', [
        'book' => Book::John->value,
        'chapter' => 3,
        'verse' => 16,
        'text' => 'For God so loved the world',
    ]);
});

it('saves nothing when the ESV API fails', function (): void {
    Http::fake(['api.esv.org/v3/passage/text/*' => Http::response(status: 500)]);

    expect(fn () => resolve(CreateVerseAction::class)->handle(['book' => Book::John, 'chapter' => 3, 'verse' => 16]))
        ->toThrow(RequestException::class);

    expect(Verse::query()->count())->toBe(0);
});

it('saves nothing when the ESV API returns no passage', function (): void {
    Http::fake(['api.esv.org/v3/passage/text/*' => Http::response(['passages' => []])]);

    expect(fn () => resolve(CreateVerseAction::class)->handle(['book' => Book::John, 'chapter' => 3, 'verse' => 99]))
        ->toThrow(InvalidArgumentException::class);

    expect(Verse::query()->count())->toBe(0);
});

it('still saves the verse, without text, when no ESV API key is set', function (?string $key): void {
    config(['esv.key' => $key]);
    Http::fake(['api.esv.org/*' => Http::response(['passages' => ['For God so loved the world']])]);

    $verse = resolve(CreateVerseAction::class)->handle(['book' => Book::John, 'chapter' => 3, 'verse' => 16]);

    expect($verse->text)->toBeNull();
    Http::assertNothingSent();
    $this->assertDatabaseHas('verses', ['book' => Book::John->value, 'chapter' => 3, 'verse' => 16, 'text' => null]);
})->with([
    'empty key' => [''],
    'unset key' => [null],
]);
