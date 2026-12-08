<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

it('drops the verses table when rolled back', function (): void {
    /** @var Migration $migration */
    $migration = require __DIR__.'/../../../../Database/Migrations/2026_12_07_000000_create_verses_table.php';

    expect(Schema::hasTable('verses'))->toBeTrue();

    $migration->down();

    expect(Schema::hasTable('verses'))->toBeFalse();

    $migration->up();
});
