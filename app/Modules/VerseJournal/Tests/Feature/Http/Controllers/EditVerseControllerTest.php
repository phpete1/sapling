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

it('shows a form filled with the saved reference, plus the current ESV text and notice', function (): void {
    $verse = Verse::factory()->create(['book' => Book::Psalms, 'chapter' => 23, 'verse' => 1, 'text' => 'The LORD is my shepherd']);

    $response = $this->get(route('verses.edit', $verse->id));

    $response->assertOk()
        ->assertSee('action="'.route('verses.update', $verse->id).'"', false)
        ->assertSee('<option value="19" selected>Psalms</option>', false)
        ->assertSee('name="chapter" type="number" inputmode="numeric" min="1" step="1" value="23"', false)
        ->assertSee('name="verse" type="number" inputmode="numeric" min="1" step="1" value="1"', false)
        ->assertSee('The LORD is my shepherd')
        ->assertSee('(<a class="esv-mark" href="https://www.esv.org">ESV</a>)', false)
        ->assertSee('ESV copyright notice.');
});

it('keeps the book chosen in a failed submission selected', function (): void {
    $verse = Verse::factory()->create(['book' => Book::Psalms]);

    $response = $this->withSession(['_old_input' => ['book' => (string) Book::John->value]])
        ->get(route('verses.edit', $verse->id));

    $response->assertOk()
        ->assertSee('<option value="43" selected>John</option>', false)
        ->assertDontSee('<option value="19" selected>Psalms</option>', false);
});

it('returns 404 for a verse that does not exist', function (): void {
    $this->get(route('verses.edit', 999))->assertNotFound();
});

it('shows a placeholder, and no ESV mark, when the text was not pulled', function (): void {
    $verse = Verse::factory()->withoutText()->create(['book' => Book::John, 'chapter' => 3, 'verse' => 16]);

    $response = $this->get(route('verses.edit', $verse->id));

    $response->assertOk()
        ->assertSee('Text not pulled yet. Set an ESV API key, then save this verse again.')
        ->assertDontSee('class="esv-mark"', false);
});
