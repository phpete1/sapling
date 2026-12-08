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
     * @param  array{book: Book, chapter: int, verse: int}  $attributes
     */
    public function handle(array $attributes): void
    {
        $passage = $this->fetchEsvPassage->handle($attributes['book']->reference($attributes['chapter'], $attributes['verse']));

        Verse::query()->create([...$attributes, 'text' => mb_trim(Arr::string($passage, 'passages.0'))]);
    }
}
