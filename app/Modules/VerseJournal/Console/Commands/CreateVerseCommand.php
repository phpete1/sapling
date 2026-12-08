<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Console\Commands;

use Illuminate\Console\Command;
use Modules\VerseJournal\Actions\CreateVerseAction;
use Modules\VerseJournal\Enums\Book;
use Modules\VerseJournal\Rulesets\CreateVerseRuleset;

final class CreateVerseCommand extends Command
{
    /**
     * @var string
     */
    public $signature = 'verse:create
        {book : %1$s}
        {chapter : %2$s}
        {verse : %3$s}';

    public function __construct()
    {
        $this->signature = sprintf(
            $this->signature,
            (string) __('verse-journal::commands.arguments.book'),
            (string) __('verse-journal::commands.arguments.chapter'),
            (string) __('verse-journal::commands.arguments.verse'),
        );

        parent::__construct();

        $this->setDescription((string) __('verse-journal::commands.create.description'));
    }

    public function handle(CreateVerseAction $createVerse): int
    {
        $bookName = (string) $this->argument('book');
        $book = Book::tryFromLabel($bookName);

        $validator = validator(
            [...$this->arguments(), 'book' => $book instanceof Book ? $book->value : $bookName],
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
}
