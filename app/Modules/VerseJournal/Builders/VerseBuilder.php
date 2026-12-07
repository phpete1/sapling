<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Builders;

use Illuminate\Database\Eloquent\Builder;
use Modules\VerseJournal\Enums\Book;
use Modules\VerseJournal\Models\Verse;

/**
 * @extends Builder<Verse>
 */
final class VerseBuilder extends Builder
{
    /**
     * Order by each book's position in the Bible (Genesis first, Revelation
     * last) rather than alphabetically.
     */
    public function inBibleOrder(): self
    {
        $books = Book::cases();

        $this->orderByRaw(
            'case book '.str_repeat('when ? then ? ', count($books)).'end',
            collect($books)->flatMap(fn (Book $book): array => [$book->value, $book->position()])->all(),
        );

        return $this;
    }
}
