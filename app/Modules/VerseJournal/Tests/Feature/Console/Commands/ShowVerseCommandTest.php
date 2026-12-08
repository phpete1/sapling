<?php

declare(strict_types=1);

use Modules\VerseJournal\Console\Commands\ShowVerseCommand;
use Modules\VerseJournal\Enums\Book;
use Modules\VerseJournal\Models\Verse;

beforeEach(function (): void {
    config(['esv.copyright' => 'ESV copyright notice.']);
});

it('shows the saved verse marked as ESV, followed by the notice', function (): void {
    $verse = Verse::factory()->create(['book' => Book::Psalms, 'chapter' => 23, 'verse' => 1, 'text' => 'The LORD is my shepherd']);

    $this->artisan('verse:show', ['id' => $verse->id])
        ->expectsOutput('Psalms 23:1 (ESV)')
        ->expectsOutput('The LORD is my shepherd')
        ->expectsOutput('ESV copyright notice.')
        ->assertSuccessful();
});

it('fails for a verse that does not exist', function (): void {
    $this->artisan('verse:show', ['id' => 999])
        ->expectsOutput('No verse found with that ID.')
        ->assertFailed();
});

it('shows the reference and a placeholder when the text was not pulled', function (): void {
    $verse = Verse::factory()->withoutText()->create(['book' => Book::John, 'chapter' => 3, 'verse' => 16]);

    $this->artisan('verse:show', ['id' => $verse->id])
        ->expectsOutput('John 3:16')
        ->expectsOutput('Text not pulled yet. Set an ESV API key, then save this verse again.')
        ->doesntExpectOutput('ESV copyright notice.')
        ->assertSuccessful();
});

it('describes itself and its argument from the lang file', function (): void {
    $command = resolve(ShowVerseCommand::class);

    expect($command->getDescription())->toBe('Show a saved verse')
        ->and($command->getDefinition()->getArgument('id')->getDescription())->toBe('The ID of the saved verse');
});
