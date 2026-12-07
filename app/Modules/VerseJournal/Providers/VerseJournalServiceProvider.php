<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\VerseJournal\Console\Commands\CreateVerseCommand;
use Modules\VerseJournal\Console\Commands\DeleteVerseCommand;
use Modules\VerseJournal\Console\Commands\ListVersesCommand;
use Modules\VerseJournal\Console\Commands\ShowVerseCommand;
use Modules\VerseJournal\Console\Commands\UpdateVerseCommand;

/**
 * Wires the module into the app, so removing the module only means deleting
 * its folder and this provider's line in bootstrap/providers.php.
 */
final class VerseJournalServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'verse-journal');
        $this->loadTranslationsFrom(__DIR__.'/../lang', 'verse-journal');

        $this->commands([
            ListVersesCommand::class,
            ShowVerseCommand::class,
            CreateVerseCommand::class,
            UpdateVerseCommand::class,
            DeleteVerseCommand::class,
        ]);
    }
}
