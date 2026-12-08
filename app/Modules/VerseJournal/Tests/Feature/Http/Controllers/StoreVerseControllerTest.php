<?php

declare(strict_types=1);

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Modules\VerseJournal\Enums\Book;
use Modules\VerseJournal\Models\Verse;

beforeEach(function (): void {
    config(['esv.url' => 'https://api.esv.org/v3', 'esv.key' => 'secret', 'esv.retries' => 1]);
});

it('fetches the verse from the ESV API, saves it and returns to the list', function (): void {
    Http::fake(['api.esv.org/v3/passage/text/*' => Http::response(['passages' => ["Love is patient and kind\n"]])]);

    $response = $this->post(route('verses.store'), ['book' => Book::FirstCorinthians->value, 'chapter' => '13', 'verse' => '4']);

    $response->assertRedirectToRoute('verses.index')->assertSessionHas('status', 'Verse saved.');
    Http::assertSent(fn (Request $request): bool => $request['q'] === '1 Corinthians 13:4');
    $this->assertDatabaseHas('verses', [
        'book' => Book::FirstCorinthians->value,
        'chapter' => 13,
        'verse' => 4,
        'text' => 'Love is patient and kind',
    ]);
});

it('saves nothing and calls no API when the input is invalid', function (): void {
    $response = $this->post(route('verses.store'), ['book' => 'Hezekiah', 'chapter' => '1', 'verse' => '1']);

    $response->assertSessionHasErrors(['book' => "That book doesn't exist."]);
    expect(Verse::query()->count())->toBe(0);
});

it('still saves the verse without text, and says why, when no ESV API key is set', function (): void {
    config(['esv.key' => '']);

    $response = $this->post(route('verses.store'), ['book' => Book::John->value, 'chapter' => '3', 'verse' => '16']);

    $response->assertRedirectToRoute('verses.index')
        ->assertSessionHas('warning', "Verse saved, but its text wasn't pulled because no ESV API key is set.")
        ->assertSessionMissing('status');
    $this->assertDatabaseHas('verses', ['book' => Book::John->value, 'chapter' => 3, 'verse' => 16, 'text' => null]);
});
