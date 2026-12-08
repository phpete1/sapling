<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Actions;

use Illuminate\Support\Arr;
use Modules\VerseJournal\Enums\Book;
use Modules\VerseJournal\Integrations\FetchEsvPassageIntegration;
use Modules\VerseJournal\Models\Verse;

final readonly class CreateVerseAction
{
    public function __construct(private FetchEsvPassageIntegration $fetchEsvPassage) {}

    /**
     * With no ESV API key set, the verse is still saved, without text.
     * Returns the verse so the caller can tell the user when that happened.
     *
     * @param  array{book: Book, chapter: int, verse: int}  $attributes
     */
    public function handle(array $attributes): Verse
    {
        $text = $this->fetchText($attributes['book']->reference($attributes['chapter'], $attributes['verse']));

        return Verse::query()->create([...$attributes, 'text' => $text]);
    }

    private function fetchText(string $reference): ?string
    {
        if (blank(config('esv.key'))) {
            return null;
        }

        return mb_trim(Arr::string($this->fetchEsvPassage->handle($reference), 'passages.0'));
    }
}
