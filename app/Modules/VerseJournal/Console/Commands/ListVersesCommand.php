<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Console\Commands;

use Illuminate\Console\Command;
use Modules\VerseJournal\Models\Verse;
use Modules\VerseJournal\Queries\SavedVersesQuery;
use Override;

final class ListVersesCommand extends Command
{
    /**
     * @var string
     */
    #[Override]
    protected $signature = 'verse:list';

    /**
     * @var string
     */
    #[Override]
    protected $description = 'List saved verses in Bible order';

    public function handle(SavedVersesQuery $savedVerses): int
    {
        $verses = $savedVerses->handle();

        if ($verses->isEmpty()) {
            $this->info('No verses saved yet.');

            return self::SUCCESS;
        }

        $this->table(
            ['ID', 'Reference', 'Text (ESV)'],
            $verses->map(fn (Verse $verse): array => [
                $verse->id,
                $verse->book->reference($verse->chapter, $verse->verse),
                $verse->text ?? __('verse-journal::messages.text_missing'),
            ])->all(),
        );

        $this->newLine();
        $this->line(config()->string('esv.copyright'));

        return self::SUCCESS;
    }
}
