<?php

declare(strict_types=1);

use Modules\VerseJournal\Enums\Book;
use Modules\VerseJournal\Http\Requests\StoreVerseRequest;

it('lets every visitor through', function (): void {
    expect(new StoreVerseRequest()->authorize())->toBeTrue();
});

it('requires a book, chapter and verse', function (): void {
    $response = $this->post(route('verses.store'), []);

    $response->assertSessionHasErrors([
        'book' => 'The book field is required.',
        'chapter' => 'The chapter field is required.',
        'verse' => 'The verse field is required.',
    ]);
});

it('rejects a reference that is not in the Bible', function (array $input, string $field, string $message): void {
    $response = $this->post(route('verses.store'), [...['book' => Book::John->value, 'chapter' => '3', 'verse' => '16'], ...$input]);

    $response->assertSessionHasErrors([$field => $message]);
})->with([
    'unknown book' => [['book' => 'Hezekiah'], 'book', "That book doesn't exist."],
    'chapter past the end of the book' => [['chapter' => '22'], 'chapter', 'John only has 21 chapters.'],
    'verse below 1' => [['verse' => '0'], 'verse', 'The verse field must be at least 1.'],
]);
