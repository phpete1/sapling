<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Queries;

use Illuminate\Database\Eloquent\Collection;
use Modules\VerseJournal\Models\Verse;

final readonly class SavedVersesQuery
{
    /**
     * Every saved verse, in Bible order, then by chapter, then by verse.
     *
     * @return Collection<int, Verse>
     */
    public function handle(): Collection
    {
        return Verse::query()
            ->inBibleOrder()
            ->orderBy('chapter')
            ->orderBy('verse')
            ->get();
    }
}
