<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\VerseJournal\Models\Verse;

/**
 * Seeds placeholder verses from the factory, so it never calls the ESV API.
 */
final class VerseSeeder extends Seeder
{
    public function run(): void
    {
        Verse::factory()->count(10)->create();
    }
}
