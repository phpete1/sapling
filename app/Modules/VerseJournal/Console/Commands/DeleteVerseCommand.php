<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\VerseJournal\Actions\DestroyVerseAction;
use Modules\VerseJournal\Queries\VerseByIdQuery;
use Override;

final class DeleteVerseCommand extends Command
{
    /**
     * @var string
     */
    #[Override]
    protected $signature = 'verse:delete
        {id : The ID of the saved verse}
        {--force : Delete without asking for confirmation}';

    /**
     * @var string
     */
    #[Override]
    protected $description = 'Delete a saved verse';

    public function handle(VerseByIdQuery $verseById, DestroyVerseAction $destroyVerse): int
    {
        try {
            $verse = $verseById->handle((int) $this->argument('id'));
        } catch (ModelNotFoundException) {
            $this->error('No verse found with that ID.');

            return self::FAILURE;
        }

        $reference = $verse->book->reference($verse->chapter, $verse->verse);

        if (! $this->option('force') && ! $this->confirm(sprintf('Delete %s?', $reference))) {
            $this->info('Nothing deleted.');

            return self::SUCCESS;
        }

        $destroyVerse->handle($verse);

        $this->info(sprintf('Deleted %s.', $reference));

        return self::SUCCESS;
    }
}
