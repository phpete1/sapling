<?php

declare(strict_types=1);

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Lang;
use Modules\VerseJournal\Console\Commands\CreateVerseCommand;
use Modules\VerseJournal\Enums\Book;
use Modules\VerseJournal\Models\Verse;

beforeEach(function (): void {
    config(['esv.url' => 'https://api.esv.org/v3', 'esv.key' => 'secret', 'esv.retries' => 1]);
});

it('fetches the verse from the ESV API and saves it', function (): void {
    Http::fake(['api.esv.org/v3/passage/text/*' => Http::response(['passages' => ["Love is patient and kind\n"]])]);

    $this->artisan('verse:create', ['book' => '1 Corinthians', 'chapter' => '13', 'verse' => '4'])
        ->expectsOutput('Verse saved.')
        ->assertSuccessful();

    Http::assertSent(fn (Request $request): bool => $request['q'] === '1 Corinthians 13:4');
    $this->assertDatabaseHas('verses', ['book' => Book::FirstCorinthians->value, 'chapter' => 13, 'verse' => 4, 'text' => 'Love is patient and kind']);
});

it('takes the book by its English name in any case, whatever the app locale', function (): void {
    Lang::addLines(['books.labels.John' => 'Johannes'], 'de', 'verse-journal');
    app()->setLocale('de');
    Http::fake(['api.esv.org/v3/passage/text/*' => Http::response(['passages' => ["For God so loved\n"]])]);

    $this->artisan('verse:create', ['book' => 'Johannes', 'chapter' => '3', 'verse' => '16'])->assertFailed();
    $this->artisan('verse:create', ['book' => 'john', 'chapter' => '3', 'verse' => '16'])->assertSuccessful();

    Http::assertSent(fn (Request $request): bool => $request['q'] === 'John 3:16');
    $this->assertDatabaseHas('verses', ['book' => Book::John->value, 'chapter' => 3, 'verse' => 16]);
});

it('prints every validation error and saves nothing', function (): void {
    $this->artisan('verse:create', ['book' => 'Hezekiah', 'chapter' => '0', 'verse' => 'one'])
        ->expectsOutput("That book doesn't exist.")
        ->expectsOutput('The chapter field must be at least 1.')
        ->expectsOutput('The verse field must be an integer.')
        ->assertFailed();

    expect(Verse::query()->count())->toBe(0);
});

it('only accepts the book by name', function (string $book): void {
    $this->artisan('verse:create', ['book' => $book, 'chapter' => '3', 'verse' => '16'])
        ->expectsOutput("That book doesn't exist.")
        ->assertFailed();

    expect(Verse::query()->count())->toBe(0);
})->with([
    'its position' => ['43'],
    'its abbreviation' => ['Matt'],
]);

it('still saves the verse without text, and warns why, when no ESV API key is set', function (): void {
    config(['esv.key' => '']);

    $this->artisan('verse:create', ['book' => 'John', 'chapter' => '3', 'verse' => '16'])
        ->expectsOutput("Verse saved, but its text wasn't pulled because no ESV API key is set.")
        ->doesntExpectOutput('Verse saved.')
        ->assertSuccessful();

    $this->assertDatabaseHas('verses', ['book' => Book::John->value, 'chapter' => 3, 'verse' => 16, 'text' => null]);
});

it('describes itself and its arguments from the lang file', function (): void {
    $command = resolve(CreateVerseCommand::class);
    $definition = $command->getDefinition();

    expect($command->getDescription())->toBe('Fetch a verse from the ESV API and save it')
        ->and($definition->getArgument('book')->getDescription())->toBe('The book, for example "John" or "1 Corinthians"')
        ->and($definition->getArgument('chapter')->getDescription())->toBe('The chapter number')
        ->and($definition->getArgument('verse')->getDescription())->toBe('The verse number');
});
