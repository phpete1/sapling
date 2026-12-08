<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Console\Commands;

use Illuminate\Console\Command;
use Modules\VerseJournal\Models\Verse;
use Modules\VerseJournal\Queries\SavedVersesQuery;

final class ListVersesCommand extends Command
{
    /**
     * @var string
     */
    public $signature = 'verse:list';

    public function __construct()
    {
        parent::__construct();

        $this->setDescription((string) __('verse-journal::commands.list.description'));
    }

    public function handle(SavedVersesQuery $savedVerses): int
    {
        $verses = $savedVerses->handle();

        if ($verses->isEmpty()) {
            $this->info((string) __('verse-journal::commands.list.empty'));

            return self::SUCCESS;
        }

        $this->table(
            (array) __('verse-journal::commands.list.headers'),
            $verses->map(fn (Verse $verse): array => [
                $verse->id,
                sprintf('%s %d:%d', $verse->book->label(), $verse->chapter, $verse->verse),
                $verse->text ?? __('verse-journal::messages.text_missing'),
            ])->all(),
        );

        $this->newLine();
        $this->line((string) __('verse-journal::messages.esv_copyright'));

        return self::SUCCESS;
    }
}
