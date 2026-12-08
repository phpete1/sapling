<?php

declare(strict_types=1);

use Modules\VerseJournal\Console\Commands\ListVersesCommand;
use Modules\VerseJournal\Enums\Book;
use Modules\VerseJournal\Models\Verse;

beforeEach(function (): void {
    config(['esv.copyright' => 'ESV copyright notice.']);
});

it('lists saved verses in Bible order, followed by the ESV notice', function (): void {
    $john = Verse::factory()->create(['book' => Book::John, 'chapter' => 3, 'verse' => 16, 'text' => 'For God so loved the world']);
    $genesis = Verse::factory()->create(['book' => Book::Genesis, 'chapter' => 1, 'verse' => 1, 'text' => 'In the beginning']);

    $this->artisan('verse:list')
        ->expectsTable(['ID', 'Reference', 'Text (ESV)'], [
            [$genesis->id, 'Genesis 1:1', 'In the beginning'],
            [$john->id, 'John 3:16', 'For God so loved the world'],
        ])
        ->expectsOutput('ESV copyright notice.')
        ->assertSuccessful();
});

it('says when no verses are saved yet', function (): void {
    $this->artisan('verse:list')
        ->expectsOutput('No verses saved yet.')
        ->doesntExpectOutput('ESV copyright notice.')
        ->assertSuccessful();
});

it('lists a verse whose text was not pulled with a placeholder', function (): void {
    $verse = Verse::factory()->withoutText()->create(['book' => Book::John, 'chapter' => 3, 'verse' => 16]);

    $this->artisan('verse:list')
        ->expectsTable(['ID', 'Reference', 'Text (ESV)'], [
            [$verse->id, 'John 3:16', 'Text not pulled yet. Set an ESV API key, then save this verse again.'],
        ])
        ->assertSuccessful();
});

it('describes itself from the lang file', function (): void {
    expect(resolve(ListVersesCommand::class)->getDescription())->toBe('List saved verses in Bible order');
});
