<?php

declare(strict_types=1);

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Modules\VerseJournal\Enums\Book;
use Modules\VerseJournal\Models\Verse;

beforeEach(function (): void {
    config(['esv.url' => 'https://api.esv.org/v3', 'esv.key' => 'secret', 'esv.retries' => 1]);
});

it('saves the new reference with refetched text and returns to the verse', function (): void {
    $verse = Verse::factory()->create(['book' => Book::John, 'chapter' => 3, 'verse' => 16, 'text' => 'Old text']);
    Http::fake(['api.esv.org/v3/passage/text/*' => Http::response(['passages' => ["And we know\n"]])]);

    $response = $this->put(route('verses.update', $verse->id), ['book' => Book::Romans->value, 'chapter' => '8', 'verse' => '28']);

    $response->assertRedirectToRoute('verses.show', $verse->id)->assertSessionHas('status', 'Verse updated.');
    Http::assertSent(fn (Request $request): bool => $request['q'] === 'Romans 8:28');
    $this->assertDatabaseHas('verses', ['id' => $verse->id, 'book' => Book::Romans->value, 'chapter' => 8, 'verse' => 28, 'text' => 'And we know']);
});

it('leaves the verse unchanged when the input is invalid', function (): void {
    $verse = Verse::factory()->create(['book' => Book::John, 'chapter' => 3, 'verse' => 16, 'text' => 'Saved text']);

    $response = $this->put(route('verses.update', $verse->id), ['book' => Book::John->value, 'chapter' => '22', 'verse' => '1']);

    $response->assertSessionHasErrors(['chapter' => 'John only has 21 chapters.']);
    $this->assertDatabaseHas('verses', ['id' => $verse->id, 'book' => Book::John->value, 'chapter' => 3, 'verse' => 16, 'text' => 'Saved text']);
});

it('returns 404 for a verse that does not exist', function (): void {
    $this->put(route('verses.update', 999), ['book' => Book::John->value, 'chapter' => '3', 'verse' => '16'])->assertNotFound();
});

it('saves the new reference without text, and says why, when no ESV API key is set', function (): void {
    config(['esv.key' => '']);
    $verse = Verse::factory()->create(['book' => Book::John, 'chapter' => 3, 'verse' => 16, 'text' => 'Old text']);

    $response = $this->put(route('verses.update', $verse->id), ['book' => Book::Romans->value, 'chapter' => '8', 'verse' => '28']);

    $response->assertRedirectToRoute('verses.show', $verse->id)
        ->assertSessionHas('warning', "Verse saved, but its text wasn't pulled because no ESV API key is set.")
        ->assertSessionMissing('status');
    $this->assertDatabaseHas('verses', ['id' => $verse->id, 'book' => Book::Romans->value, 'chapter' => 8, 'verse' => 28, 'text' => null]);
});
