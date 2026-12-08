<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\VerseJournal\Actions\DestroyVerseAction;
use Modules\VerseJournal\Queries\VerseByIdQuery;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputOption;

final class DeleteVerseCommand extends Command
{
    /**
     * @var string
     */
    public $signature = 'verse:delete {id} {--force}';

    public function __construct()
    {
        parent::__construct();

        $this->setDescription((string) __('verse-journal::commands.delete.description'));

        $this->getDefinition()->setArguments([
            new InputArgument('id', InputArgument::REQUIRED, (string) __('verse-journal::commands.arguments.id')),
        ]);

        $this->getDefinition()->setOptions([
            new InputOption('force', null, InputOption::VALUE_NONE, (string) __('verse-journal::commands.delete.force')),
        ]);
    }

    public function handle(VerseByIdQuery $verseById, DestroyVerseAction $destroyVerse): int
    {
        try {
            $verse = $verseById->handle((int) $this->argument('id'));
        } catch (ModelNotFoundException) {
            $this->error((string) __('verse-journal::commands.not_found'));

            return self::FAILURE;
        }

        $reference = sprintf('%s %d:%d', $verse->book->label(), $verse->chapter, $verse->verse);

        if (! $this->option('force') && ! $this->confirm((string) __('verse-journal::commands.delete.confirm', ['reference' => $reference]))) {
            $this->info((string) __('verse-journal::commands.delete.cancelled'));

            return self::SUCCESS;
        }

        $destroyVerse->handle($verse);

        $this->info((string) __('verse-journal::commands.delete.deleted', ['reference' => $reference]));

        return self::SUCCESS;
    }
}
