<?php

declare(strict_types=1);

use Modules\VerseJournal\Data\UpdateVerseData;
use Modules\VerseJournal\Enums\Book;
use Modules\VerseJournal\Http\Requests\UpdateVerseRequest;
use Modules\VerseJournal\Models\Verse;

it('lets every visitor through', function (): void {
    expect(new UpdateVerseRequest()->authorize())->toBeTrue();
});

it('requires a book, chapter and verse', function (): void {
    $verse = Verse::factory()->create();

    $response = $this->put(route('verses.update', $verse->id), []);

    $response->assertSessionHasErrors([
        'book' => 'The book field is required.',
        'chapter' => 'The chapter field is required.',
        'verse' => 'The verse field is required.',
    ]);
});

it('rejects a reference that is not in the Bible', function (array $input, string $field, string $message): void {
    $verse = Verse::factory()->create();

    $response = $this->put(route('verses.update', $verse->id), [...['book' => Book::John->value, 'chapter' => '3', 'verse' => '16'], ...$input]);

    $response->assertSessionHasErrors([$field => $message]);
})->with([
    'unknown book' => [['book' => 'Hezekiah'], 'book', "That book doesn't exist."],
    'chapter past the end of the book' => [['chapter' => '22'], 'chapter', 'John only has 21 chapters.'],
    'verse below 1' => [['verse' => '0'], 'verse', 'The verse field must be at least 1.'],
]);

it('turns the validated input into typed UpdateVerseData', function (): void {
    $request = UpdateVerseRequest::create('/', 'POST', ['book' => (string) Book::John->value, 'chapter' => '3', 'verse' => '16']);
    $request->setContainer(app())->validateResolved();

    $data = $request->toData();

    expect($data)->toBeInstanceOf(UpdateVerseData::class)
        ->and($data->book)->toBe(Book::John)
        ->and($data->chapter)->toBe(3)
        ->and($data->verse)->toBe(16);
});
