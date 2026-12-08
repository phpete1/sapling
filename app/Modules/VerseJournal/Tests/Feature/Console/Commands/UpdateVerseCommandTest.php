<?php

declare(strict_types=1);

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Lang;
use Modules\VerseJournal\Console\Commands\UpdateVerseCommand;
use Modules\VerseJournal\Enums\Book;
use Modules\VerseJournal\Models\Verse;

beforeEach(function (): void {
    config(['esv.url' => 'https://api.esv.org/v3', 'esv.key' => 'secret', 'esv.retries' => 1]);
});

it('saves the new reference with refetched text', function (): void {
    $verse = Verse::factory()->create(['book' => Book::John, 'chapter' => 3, 'verse' => 16, 'text' => 'Old text']);
    Http::fake(['api.esv.org/v3/passage/text/*' => Http::response(['passages' => ["And we know\n"]])]);

    $this->artisan('verse:update', ['id' => $verse->id, 'book' => 'Romans', 'chapter' => '8', 'verse' => '28'])
        ->expectsOutput('Verse updated.')
        ->assertSuccessful();

    Http::assertSent(fn (Request $request): bool => $request['q'] === 'Romans 8:28');
    $this->assertDatabaseHas('verses', ['id' => $verse->id, 'book' => Book::Romans->value, 'chapter' => 8, 'verse' => 28, 'text' => 'And we know']);
});

it('takes the book by its English name in any case, whatever the app locale', function (): void {
    Lang::addLines(['books.labels.Romans' => 'Römer'], 'de', 'verse-journal');
    app()->setLocale('de');
    $verse = Verse::factory()->create(['book' => Book::John, 'chapter' => 3, 'verse' => 16, 'text' => 'Old text']);
    Http::fake(['api.esv.org/v3/passage/text/*' => Http::response(['passages' => ["And we know\n"]])]);

    $this->artisan('verse:update', ['id' => $verse->id, 'book' => 'Römer', 'chapter' => '8', 'verse' => '28'])->assertFailed();
    $this->artisan('verse:update', ['id' => $verse->id, 'book' => 'ROMANS', 'chapter' => '8', 'verse' => '28'])->assertSuccessful();

    Http::assertSent(fn (Request $request): bool => $request['q'] === 'Romans 8:28');
    $this->assertDatabaseHas('verses', ['id' => $verse->id, 'book' => Book::Romans->value, 'chapter' => 8, 'verse' => 28]);
});

it('prints the validation errors and leaves the verse unchanged', function (): void {
    $verse = Verse::factory()->create(['book' => Book::John, 'chapter' => 3, 'verse' => 16, 'text' => 'Saved text']);

    $this->artisan('verse:update', ['id' => $verse->id, 'book' => 'John', 'chapter' => '22', 'verse' => '1'])
        ->expectsOutput('John only has 21 chapters.')
        ->assertFailed();

    $this->assertDatabaseHas('verses', ['id' => $verse->id, 'book' => Book::John->value, 'chapter' => 3, 'verse' => 16, 'text' => 'Saved text']);
});

it('only accepts the book by name', function (string $book): void {
    $verse = Verse::factory()->create(['book' => Book::Romans, 'chapter' => 8, 'verse' => 28, 'text' => 'Saved text']);

    $this->artisan('verse:update', ['id' => $verse->id, 'book' => $book, 'chapter' => '3', 'verse' => '16'])
        ->expectsOutput("That book doesn't exist.")
        ->assertFailed();

    $this->assertDatabaseHas('verses', ['id' => $verse->id, 'book' => Book::Romans->value, 'chapter' => 8, 'verse' => 28]);
})->with([
    'its position' => ['43'],
    'its abbreviation' => ['Matt'],
]);

it('fails for a verse that does not exist', function (): void {
    $this->artisan('verse:update', ['id' => 999, 'book' => 'John', 'chapter' => '3', 'verse' => '16'])
        ->expectsOutput('No verse found with that ID.')
        ->assertFailed();
});

it('saves the new reference without text, and warns why, when no ESV API key is set', function (): void {
    config(['esv.key' => '']);
    $verse = Verse::factory()->create(['book' => Book::John, 'chapter' => 3, 'verse' => 16, 'text' => 'Old text']);

    $this->artisan('verse:update', ['id' => $verse->id, 'book' => 'Romans', 'chapter' => '8', 'verse' => '28'])
        ->expectsOutput("Verse saved, but its text wasn't pulled because no ESV API key is set.")
        ->doesntExpectOutput('Verse updated.')
        ->assertSuccessful();

    $this->assertDatabaseHas('verses', ['id' => $verse->id, 'book' => Book::Romans->value, 'chapter' => 8, 'verse' => 28, 'text' => null]);
});

it('describes itself and its arguments from the lang file', function (): void {
    $command = resolve(UpdateVerseCommand::class);
    $definition = $command->getDefinition();

    expect($command->getDescription())->toBe('Change a saved verse, refetching its text if the reference changes')
        ->and($definition->getArgument('id')->getDescription())->toBe('The ID of the saved verse')
        ->and($definition->getArgument('book')->getDescription())->toBe('The book, for example "John" or "1 Corinthians"')
        ->and($definition->getArgument('chapter')->getDescription())->toBe('The chapter number')
        ->and($definition->getArgument('verse')->getDescription())->toBe('The verse number');
});
