<?php

declare(strict_types=1);

use Modules\VerseJournal\Data\CreateVerseData;
use Modules\VerseJournal\Enums\Book;

it('casts validated input to typed values', function (array $attributes): void {
    $data = CreateVerseData::fromArray($attributes);

    expect($data->book)->toBe(Book::John)
        ->and($data->chapter)->toBe(3)
        ->and($data->verse)->toBe(16);
})->with([
    'strings from a request or command' => [['book' => '43', 'chapter' => '3', 'verse' => '16']],
    'integers' => [['book' => 43, 'chapter' => 3, 'verse' => 16]],
]);

it('returns its values as model attributes', function (): void {
    $data = new CreateVerseData(book: Book::John, chapter: 3, verse: 16);

    expect($data->toArray())->toBe(['book' => Book::John, 'chapter' => 3, 'verse' => 16]);
});
