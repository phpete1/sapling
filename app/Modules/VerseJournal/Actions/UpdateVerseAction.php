<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Actions;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Modules\VerseJournal\Enums\Book;
use Modules\VerseJournal\Integrations\FetchEsvPassageIntegration;
use Modules\VerseJournal\Models\Verse;

final readonly class UpdateVerseAction
{
    public function __construct(private FetchEsvPassageIntegration $fetchEsvPassage) {}

    /**
     * Fetches the text when the reference changes, or when the verse has no
     * text yet, so re-saving fills it in once an API key is set. The fetch
     * happens before the transaction opens, as in CreateVerseAction.
     *
     * With no ESV API key set, a changed reference clears the old text
     * rather than keeping text from a different verse.
     *
     * @param  array{book: Book, chapter: int, verse: int}  $attributes
     */
    public function handle(Verse $verse, array $attributes): void
    {
        $verse->fill($attributes);

        if ($verse->isDirty(['book', 'chapter', 'verse']) || $verse->text === null) {
            $verse->text = $this->fetchText($verse->book->reference($verse->chapter, $verse->verse));
        }

        DB::transaction(function () use ($verse): void {
            $verse->save();
        });
    }

    private function fetchText(string $reference): ?string
    {
        if (blank(config('esv.key'))) {
            return null;
        }

        return mb_trim(Arr::string($this->fetchEsvPassage->handle($reference), 'passages.0'));
    }
}
