<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\VerseJournal\Actions\UpdateVerseAction;
use Modules\VerseJournal\Enums\Book;
use Modules\VerseJournal\Queries\VerseByIdQuery;
use Modules\VerseJournal\Rulesets\UpdateVerseRuleset;
use Override;

final class UpdateVerseCommand extends Command
{
    /**
     * @var string
     */
    #[Override]
    protected $signature = 'verse:update
        {id : The ID of the saved verse}
        {book : The book, for example "John" or "1 Corinthians"}
        {chapter : The chapter number}
        {verse : The verse number}';

    /**
     * @var string
     */
    #[Override]
    protected $description = 'Change a saved verse, refetching its text if the reference changes';

    public function handle(VerseByIdQuery $verseById, UpdateVerseAction $updateVerse): int
    {
        try {
            $verse = $verseById->handle((int) $this->argument('id'));
        } catch (ModelNotFoundException) {
            $this->error('No verse found with that ID.');

            return self::FAILURE;
        }

        $validator = validator(
            $this->arguments(),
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
            'book' => Book::from($validated->string('book')->toString()),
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
