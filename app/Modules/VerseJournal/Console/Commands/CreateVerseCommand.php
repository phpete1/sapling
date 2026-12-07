<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Console\Commands;

use Illuminate\Console\Command;
use Modules\VerseJournal\Actions\CreateVerseAction;
use Modules\VerseJournal\Enums\Book;
use Modules\VerseJournal\Rulesets\CreateVerseRuleset;
use Override;

final class CreateVerseCommand extends Command
{
    /**
     * @var string
     */
    #[Override]
    protected $signature = 'verse:create
        {book : The book, for example "John" or "1 Corinthians"}
        {chapter : The chapter number}
        {verse : The verse number}';

    /**
     * @var string
     */
    #[Override]
    protected $description = 'Fetch a verse from the ESV API and save it';

    public function handle(CreateVerseAction $createVerse): int
    {
        $validator = validator(
            $this->arguments(),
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
            'book' => Book::from($validated->string('book')->toString()),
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
