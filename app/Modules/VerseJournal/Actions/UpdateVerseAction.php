<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Actions;

use Illuminate\Support\Arr;
use Modules\VerseJournal\Enums\Book;
use Modules\VerseJournal\Integrations\FetchEsvPassageIntegration;
use Modules\VerseJournal\Models\Verse;

final readonly class UpdateVerseAction
{
    public function __construct(private FetchEsvPassageIntegration $fetchEsvPassage) {}

    /**
     * Fetches the text when the reference changes, or when the verse has no
     * text yet, so re-saving fills in text that was never fetched.
     *
     * @param  array{book: Book, chapter: int, verse: int}  $attributes
     */
    public function handle(Verse $verse, array $attributes): void
    {
        $verse->fill($attributes);

        if ($verse->isDirty(['book', 'chapter', 'verse']) || $verse->text === null) {
            $passage = $this->fetchEsvPassage->handle($verse->book->reference($verse->chapter, $verse->verse));

            $verse->text = mb_trim(Arr::string($passage, 'passages.0'));
        }

        $verse->save();
    }
}
