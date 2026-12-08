<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\VerseJournal\Actions\UpdateVerseAction;
use Modules\VerseJournal\Enums\Book;
use Modules\VerseJournal\Queries\VerseByIdQuery;
use Modules\VerseJournal\Rulesets\UpdateVerseRuleset;

final class UpdateVerseCommand extends Command
{
    /**
     * @var string
     */
    public $signature = 'verse:update
        {id : %1$s}
        {book : %2$s}
        {chapter : %3$s}
        {verse : %4$s}';

    public function __construct()
    {
        $this->signature = sprintf(
            $this->signature,
            (string) __('verse-journal::commands.arguments.id'),
            (string) __('verse-journal::commands.arguments.book'),
            (string) __('verse-journal::commands.arguments.chapter'),
            (string) __('verse-journal::commands.arguments.verse'),
        );

        parent::__construct();

        $this->setDescription((string) __('verse-journal::commands.update.description'));
    }

    public function handle(VerseByIdQuery $verseById, UpdateVerseAction $updateVerse): int
    {
        try {
            $verse = $verseById->handle((int) $this->argument('id'));
        } catch (ModelNotFoundException) {
            $this->error((string) __('verse-journal::commands.not_found'));

            return self::FAILURE;
        }

        $bookName = (string) $this->argument('book');
        $book = Book::tryFromLabel($bookName);

        $validator = validator(
            [...$this->arguments(), 'book' => $book instanceof Book ? $book->value : $bookName],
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
}
