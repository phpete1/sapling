<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\VerseJournal\Models\Verse;
use Modules\VerseJournal\Queries\VerseByIdQuery;

it('returns the verse with the given ID', function (): void {
    Verse::factory()->create();
    $verse = Verse::factory()->create();

    expect(resolve(VerseByIdQuery::class)->handle($verse->id)->is($verse))->toBeTrue();
});

it('throws when no verse has the given ID', function (): void {
    resolve(VerseByIdQuery::class)->handle(999);
})->throws(ModelNotFoundException::class);
