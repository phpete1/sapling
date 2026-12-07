<?php

declare(strict_types=1);

use Modules\VerseJournal\Database\Seeders\VerseSeeder;
use Modules\VerseJournal\Models\Verse;

it('seeds ten placeholder verses from the factory', function (): void {
    $this->seed(VerseSeeder::class);

    expect(Verse::query()->count())->toBe(10);
});
