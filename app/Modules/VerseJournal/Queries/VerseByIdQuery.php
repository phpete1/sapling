<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Queries;

use Modules\VerseJournal\Models\Verse;

final readonly class VerseByIdQuery
{
    /**
     * Throws ModelNotFoundException (a 404 over HTTP) when no verse matches.
     */
    public function handle(int $id): Verse
    {
        return Verse::query()->findOrFail($id);
    }
}
