<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\VerseJournal\Actions\UpdateVerseAction;
use Modules\VerseJournal\Enums\Book;
use Modules\VerseJournal\Queries\VerseByIdQuery;
use Modules\VerseJournal\Rulesets\UpdateVerseRuleset;
use Symfony\Component\Console\Input\InputArgument;

final class UpdateVerseCommand extends Command
{
    /**
     * @var string
     */
    public $signature = 'verse:update {id} {book} {chapter} {verse}';

    public function __construct()
    {
        parent::__construct();

        $this->setDescription((string) __('verse-journal::commands.update.description'));

        $this->getDefinition()->setArguments([
            new InputArgument('id', InputArgument::REQUIRED, (string) __('verse-journal::commands.arguments.id')),
            new InputArgument('book', InputArgument::REQUIRED, (string) __('verse-journal::commands.arguments.book')),
            new InputArgument('chapter', InputArgument::REQUIRED, (string) __('verse-journal::commands.arguments.chapter')),
            new InputArgument('verse', InputArgument::REQUIRED, (string) __('verse-journal::commands.arguments.verse')),
        ]);
    }

    public function handle(VerseByIdQuery $verseById, UpdateVerseAction $updateVerse): int
    {
        try {
            $verse = $verseById->handle((int) $this->argument('id'));
        } catch (ModelNotFoundException) {
            $this->error((string) __('verse-journal::commands.not_found'));

            return self::FAILURE;
        }

        $validator = validator(
            [...$this->arguments(), 'book' => $this->bookPosition()],
            resolve(UpdateVerseRuleset::class)->handle(),
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $validated = $validator->safe();

        $updateVerse->handle($verse, [
            'book' => Book::from($validated->integer('book')),
            'chapter' => $validated->integer('chapter'),
            'verse' => $validated->integer('verse'),
        ]);

        if ($verse->text === null) {
            $this->warn(__('verse-journal::messages.saved_without_text'));

            return self::SUCCESS;
        }

        $this->info(__('verse-journal::messages.updated'));

        return self::SUCCESS;
    }

    /**
     * The command takes the book's English name in any case, for example
     * "John" or "john", whatever the app locale, so validate its position.
     * Anything that isn't a book name, including a number such as "43",
     * becomes 0, which no book has, so it fails as an unknown book.
     */
    private function bookPosition(): int
    {
        return Book::tryFromEsvName((string) $this->argument('book'))->value ?? 0;
    }
}
