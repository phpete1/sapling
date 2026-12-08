<?php

declare(strict_types=1);

beforeEach(function (): void {
    $this->withoutVite();
});

it('shows a form to choose any book, chapter and verse', function (): void {
    $response = $this->get(route('verses.create'));

    $response->assertOk()
        ->assertSee('action="'.route('verses.store').'"', false)
        ->assertSeeInOrder(['value="Genesis" >Genesis</option>', 'value="Revelation" >Revelation</option>'], false)
        ->assertSee('name="chapter"', false)
        ->assertSee('name="verse"', false);
});
