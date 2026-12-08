<?php

declare(strict_types=1);

use Modules\VerseJournal\Models\Verse;

it('deletes the verse and returns to the list', function (): void {
    $verse = Verse::factory()->create();

    $response = $this->delete(route('verses.destroy', $verse->id));

    $response->assertRedirectToRoute('verses.index')->assertSessionHas('status', 'Verse deleted.');
    $this->assertModelMissing($verse);
});

it('returns 404 for a verse that does not exist', function (): void {
    $this->delete(route('verses.destroy', 999))->assertNotFound();
});
