<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Actions;

use Modules\VerseJournal\Models\Verse;

final class DestroyVerseAction
{
    public function handle(Verse $verse): void
    {
        $verse->delete();
    }
}
