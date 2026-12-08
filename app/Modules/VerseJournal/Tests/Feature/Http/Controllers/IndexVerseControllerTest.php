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

it('lists saved verses in Bible order with their text marked as ESV', function (): void {
    Verse::factory()
        ->count(2)
        ->sequence(
            ['book' => Book::John, 'chapter' => 3, 'verse' => 16, 'text' => 'For God so loved the world'],
            ['book' => Book::Genesis, 'chapter' => 1, 'verse' => 1, 'text' => 'In the beginning'],
        )
        ->create();

    $response = $this->get(route('verses.index'));

    $response->assertOk()
        ->assertSeeInOrder(['Genesis 1:1', 'In the beginning', 'John 3:16', 'For God so loved the world'])
        ->assertSee('(<a class="esv-mark" href="https://www.esv.org">ESV</a>)', false)
        ->assertSee('ESV copyright notice.');
});

it('says when no verses are saved yet', function (): void {
    $response = $this->get(route('verses.index'));

    $response->assertOk()->assertSee('No verses saved yet.');
});

it('shows a placeholder, and no ESV mark, for a verse whose text was not pulled', function (): void {
    Verse::factory()->withoutText()->create(['book' => Book::John, 'chapter' => 3, 'verse' => 16]);

    $response = $this->get(route('verses.index'));

    $response->assertOk()
        ->assertSee('John 3:16')
        ->assertSee('Text not pulled yet. Set an ESV API key, then save this verse again.')
        ->assertDontSee('class="esv-mark"', false);
});

it('shows a flashed warning', function (): void {
    $response = $this->withSession(['warning' => 'Something to know.'])->get(route('verses.index'));

    $response->assertOk()->assertSee('Something to know.');
});
