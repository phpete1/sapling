<?php

declare(strict_types=1);

use Modules\VerseJournal\Enums\Book;
use Modules\VerseJournal\Rules\ChapterExistsInBookRule;

/**
 * @param  array<string, mixed>  $input
 * @return list<string>
 */
function chapterExistsInBookErrors(array $input): array
{
    return validator($input, ['chapter' => [new ChapterExistsInBookRule()]])->errors()->all();
}

it('passes a chapter the book has', function (int|string $book, int|string $chapter): void {
    expect(chapterExistsInBookErrors(['book' => $book, 'chapter' => $chapter]))->toBeEmpty();
})->with([
    'the first chapter' => [Book::Genesis->value, 1],
    'the last chapter' => [Book::Psalms->value, 150],
    'a numeric string chapter' => [Book::Revelation->value, '22'],
    'a numeric string book, as a form posts it' => [(string) Book::Psalms->value, 150],
]);

it('fails a chapter past the end of the book', function (int $book, int $chapter, string $message): void {
    expect(chapterExistsInBookErrors(['book' => $book, 'chapter' => $chapter]))->toBe([$message]);
})->with([
    'one past the end' => [Book::Psalms->value, 151, 'Psalms only has 150 chapters.'],
    'a one-chapter book' => [Book::Obadiah->value, 2, 'Obadiah only has 1 chapter.'],
]);

it('leaves input it cannot check to the other rules', function (mixed $book, mixed $chapter): void {
    expect(chapterExistsInBookErrors(['book' => $book, 'chapter' => $chapter]))->toBeEmpty();
})->with([
    'a book past Revelation' => [67, 999],
    'a book name rather than a position' => ['John', 999],
    'a book that is not a number' => [[Book::John->value], 999],
    'a chapter that is not a whole number' => [Book::John->value, 'abc'],
]);

it('leaves a missing book to the other rules', function (): void {
    expect(chapterExistsInBookErrors(['chapter' => 999]))->toBeEmpty();
});
