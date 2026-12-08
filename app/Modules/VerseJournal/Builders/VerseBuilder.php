<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Builders;

use Illuminate\Database\Eloquent\Builder;
use Modules\VerseJournal\Models\Verse;

/**
 * @extends Builder<Verse>
 */
final class VerseBuilder extends Builder
{
    /**
     * Order by each book's position in the Bible (Genesis first, Revelation
     * last) rather than alphabetically. The book column stores that position.
     */
    public function inBibleOrder(): self
    {
        $this->orderBy('book');

        return $this;
    }
}
