<?php

declare(strict_types=1);

use Modules\VerseJournal\Console\Commands\DeleteVerseCommand;
use Modules\VerseJournal\Enums\Book;
use Modules\VerseJournal\Models\Verse;

it('deletes the verse once confirmed', function (): void {
    $verse = Verse::factory()->create(['book' => Book::John, 'chapter' => 3, 'verse' => 16]);

    $this->artisan('verse:delete', ['id' => $verse->id])
        ->expectsConfirmation('Delete John 3:16?', 'yes')
        ->expectsOutput('Deleted John 3:16.')
        ->assertSuccessful();

    $this->assertModelMissing($verse);
});

it('keeps the verse when the deletion is not confirmed', function (): void {
    $verse = Verse::factory()->create(['book' => Book::John, 'chapter' => 3, 'verse' => 16]);

    $this->artisan('verse:delete', ['id' => $verse->id])
        ->expectsConfirmation('Delete John 3:16?', 'no')
        ->expectsOutput('Nothing deleted.')
        ->assertSuccessful();

    $this->assertModelExists($verse);
});

it('deletes without asking when forced', function (): void {
    $verse = Verse::factory()->create(['book' => Book::John, 'chapter' => 3, 'verse' => 16]);

    $this->artisan('verse:delete', ['id' => $verse->id, '--force' => true])
        ->expectsOutput('Deleted John 3:16.')
        ->assertSuccessful();

    $this->assertModelMissing($verse);
});

it('fails for a verse that does not exist', function (): void {
    $this->artisan('verse:delete', ['id' => 999, '--force' => true])
        ->expectsOutput('No verse found with that ID.')
        ->assertFailed();
});

it('describes itself, its argument and its option from the lang file', function (): void {
    $command = resolve(DeleteVerseCommand::class);
    $definition = $command->getDefinition();

    expect($command->getDescription())->toBe('Delete a saved verse')
        ->and($definition->getArgument('id')->getDescription())->toBe('The ID of the saved verse')
        ->and($definition->getOption('force')->getDescription())->toBe('Delete without asking for confirmation');
});
