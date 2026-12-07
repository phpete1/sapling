<?php

declare(strict_types=1);

use App\Providers\AppServiceProvider;
use Modules\VerseJournal\Providers\VerseJournalServiceProvider;

return [
    AppServiceProvider::class,
    VerseJournalServiceProvider::class,
];
