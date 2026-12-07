<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Actions;

use Illuminate\Support\Facades\DB;
use Modules\VerseJournal\Models\Verse;

final class DestroyVerseAction
{
    public function handle(Verse $verse): void
    {
        DB::transaction(function () use ($verse): void {
            $verse->delete();
        });
    }
}
