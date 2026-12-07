<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\VerseJournal\Queries\VerseByIdQuery;
use Override;

final class ShowVerseCommand extends Command
{
    /**
     * @var string
     */
    #[Override]
    protected $signature = 'verse:show {id : The ID of the saved verse}';

    /**
     * @var string
     */
    #[Override]
    protected $description = 'Show a saved verse';

    public function handle(VerseByIdQuery $verseById): int
    {
        try {
            $verse = $verseById->handle((int) $this->argument('id'));
        } catch (ModelNotFoundException) {
            $this->error('No verse found with that ID.');

            return self::FAILURE;
        }

        if ($verse->text === null) {
            $this->info($verse->book->reference($verse->chapter, $verse->verse));
            $this->warn(__('verse-journal::messages.text_missing'));

            return self::SUCCESS;
        }

        $this->info($verse->book->reference($verse->chapter, $verse->verse).' (ESV)');
        $this->line($verse->text);
        $this->newLine();
        $this->line(config()->string('esv.copyright'));

        return self::SUCCESS;
    }
}
