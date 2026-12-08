<?php

declare(strict_types=1);

it('sends the home page to the saved verses', function (): void {
    $response = $this->get('/');

    $response->assertRedirectToRoute('verses.index')->assertFound();
});
