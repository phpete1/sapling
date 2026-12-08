<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Console\Commands;

use Illuminate\Console\Command;
use Modules\VerseJournal\Actions\CreateVerseAction;
use Modules\VerseJournal\Enums\Book;
use Modules\VerseJournal\Rulesets\CreateVerseRuleset;
use Symfony\Component\Console\Input\InputArgument;

final class CreateVerseCommand extends Command
{
    /**
     * @var string
     */
    public $signature = 'verse:create {book} {chapter} {verse}';

    public function __construct()
    {
        parent::__construct();

        $this->setDescription((string) __('verse-journal::commands.create.description'));

        $this->getDefinition()->setArguments([
            new InputArgument('book', InputArgument::REQUIRED, (string) __('verse-journal::commands.arguments.book')),
            new InputArgument('chapter', InputArgument::REQUIRED, (string) __('verse-journal::commands.arguments.chapter')),
            new InputArgument('verse', InputArgument::REQUIRED, (string) __('verse-journal::commands.arguments.verse')),
        ]);
    }

    public function handle(CreateVerseAction $createVerse): int
    {
        $validator = validator(
            [...$this->arguments(), 'book' => $this->bookPosition()],
            resolve(CreateVerseRuleset::class)->handle(),
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $validated = $validator->safe();

        $verse = $createVerse->handle([
            'book' => Book::from($validated->integer('book')),
            'chapter' => $validated->integer('chapter'),
            'verse' => $validated->integer('verse'),
        ]);

        if ($verse->text === null) {
            $this->warn(__('verse-journal::messages.saved_without_text'));

            return self::SUCCESS;
        }

        $this->info(__('verse-journal::messages.saved'));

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
