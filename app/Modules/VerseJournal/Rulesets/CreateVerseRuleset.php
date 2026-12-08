<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Rulesets;

use Illuminate\Validation\Rule;
use Modules\VerseJournal\Enums\Book;
use Modules\VerseJournal\Rules\ChapterExistsInBookRule;

final readonly class CreateVerseRuleset
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function handle(): array
    {
        return [
            'book' => ['required', Rule::enum(Book::class)],
            'chapter' => ['required', 'integer', 'min:1', new ChapterExistsInBookRule()],
            'verse' => ['required', 'integer', 'min:1'],
        ];
    }
}
