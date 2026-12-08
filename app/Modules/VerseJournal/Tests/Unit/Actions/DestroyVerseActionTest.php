<?php

declare(strict_types=1);

use Modules\VerseJournal\Actions\DestroyVerseAction;
use Modules\VerseJournal\Models\Verse;

it('deletes only the given verse', function (): void {
    $verse = Verse::factory()->create();
    $other = Verse::factory()->create();

    resolve(DestroyVerseAction::class)->handle($verse);

    $this->assertModelMissing($verse);
    $this->assertModelExists($other);
});
