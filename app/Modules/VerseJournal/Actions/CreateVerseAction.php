<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Actions;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Modules\VerseJournal\Enums\Book;
use Modules\VerseJournal\Integrations\FetchEsvPassageIntegration;
use Modules\VerseJournal\Models\Verse;

final readonly class CreateVerseAction
{
    public function __construct(private FetchEsvPassageIntegration $fetchEsvPassage) {}

    /**
     * Fetches the text before the transaction opens, so no database
     * transaction is held open while waiting on the ESV API.
     *
     * With no ESV API key set, the verse is still saved, without text.
     * Returns the verse so the caller can tell the user when that happened.
     *
     * @param  array{book: Book, chapter: int, verse: int}  $attributes
     */
    public function handle(array $attributes): Verse
    {
        $text = $this->fetchText($attributes['book']->reference($attributes['chapter'], $attributes['verse']));

        return DB::transaction(fn (): Verse => Verse::query()->create([...$attributes, 'text' => $text]));
    }

    private function fetchText(string $reference): ?string
    {
        if (blank(config('esv.key'))) {
            return null;
        }

        return mb_trim(Arr::string($this->fetchEsvPassage->handle($reference), 'passages.0'));
    }
}
