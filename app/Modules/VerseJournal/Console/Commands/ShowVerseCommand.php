<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\VerseJournal\Queries\VerseByIdQuery;
use Symfony\Component\Console\Input\InputArgument;

final class ShowVerseCommand extends Command
{
    /**
     * @var string
     */
    public $signature = 'verse:show {id}';

    public function __construct()
    {
        parent::__construct();

        $this->setDescription((string) __('verse-journal::commands.show.description'));

        $this->getDefinition()->setArguments([
            new InputArgument('id', InputArgument::REQUIRED, (string) __('verse-journal::commands.arguments.id')),
        ]);
    }

    public function handle(VerseByIdQuery $verseById): int
    {
        try {
            $verse = $verseById->handle((int) $this->argument('id'));
        } catch (ModelNotFoundException) {
            $this->error((string) __('verse-journal::commands.not_found'));

            return self::FAILURE;
        }

        $reference = sprintf('%s %d:%d', $verse->book->label(), $verse->chapter, $verse->verse);

        if ($verse->text === null) {
            $this->info($reference);
            $this->warn(__('verse-journal::messages.text_missing'));

            return self::SUCCESS;
        }

        $this->info((string) __('verse-journal::commands.show.reference', ['reference' => $reference]));
        $this->line($verse->text);
        $this->newLine();
        $this->line(config()->string('esv.copyright'));

        return self::SUCCESS;
    }
}
