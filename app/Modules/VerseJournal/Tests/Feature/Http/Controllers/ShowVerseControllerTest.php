<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Lang;
use Modules\VerseJournal\Enums\Book;
use Modules\VerseJournal\Models\Verse;

beforeEach(function (): void {
    $this->withoutVite();
    __('verse-journal::messages.text_missing');
    Lang::addLines(['messages.esv_copyright' => 'ESV copyright notice.'], 'en', 'verse-journal');
});

it('shows the saved verse from the database with the ESV mark and notice', function (): void {
    $verse = Verse::factory()->create(['book' => Book::Romans, 'chapter' => 8, 'verse' => 28, 'text' => 'And we know that for those who love God']);

    $response = $this->get(route('verses.show', $verse->id));

    $response->assertOk()
        ->assertSee('Romans 8:28')
        ->assertSee('And we know that for those who love God')
        ->assertSee('(<a class="esv-mark" href="https://www.esv.org">ESV</a>)', false)
        ->assertSee('ESV copyright notice.');
});

it('returns 404 for a verse that does not exist', function (): void {
    $this->get(route('verses.show', 999))->assertNotFound();
});

it('shows a placeholder, and no ESV mark, when the text was not pulled', function (): void {
    $verse = Verse::factory()->withoutText()->create(['book' => Book::John, 'chapter' => 3, 'verse' => 16]);

    $response = $this->get(route('verses.show', $verse->id));

    $response->assertOk()
        ->assertSee('Text not pulled yet. Set an ESV API key, then save this verse again.')
        ->assertDontSee('class="esv-mark"', false);
});
