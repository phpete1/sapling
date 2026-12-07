<?php

declare(strict_types=1);

use Modules\VerseJournal\Rules\ChapterExistsInBookRule;

/**
 * @param  array<string, mixed>  $input
 * @return list<string>
 */
function chapterExistsInBookErrors(array $input): array
{
    return validator($input, ['chapter' => [new ChapterExistsInBookRule()]])->errors()->all();
}

it('passes a chapter the book has', function (string $book, int|string $chapter): void {
    expect(chapterExistsInBookErrors(['book' => $book, 'chapter' => $chapter]))->toBeEmpty();
})->with([
    'the first chapter' => ['Genesis', 1],
    'the last chapter' => ['Psalms', 150],
    'a numeric string' => ['Revelation', '22'],
]);

it('fails a chapter past the end of the book', function (string $book, int $chapter, string $message): void {
    expect(chapterExistsInBookErrors(['book' => $book, 'chapter' => $chapter]))->toBe([$message]);
})->with([
    'one past the end' => ['Psalms', 151, 'Psalms only has 150 chapters.'],
    'a one-chapter book' => ['Obadiah', 2, 'Obadiah only has 1 chapter.'],
]);

it('leaves input it cannot check to the other rules', function (mixed $book, mixed $chapter): void {
    expect(chapterExistsInBookErrors(['book' => $book, 'chapter' => $chapter]))->toBeEmpty();
})->with([
    'an unknown book' => ['Hezekiah', 999],
    'a book that is not a string' => [['John'], 999],
    'a chapter that is not a whole number' => ['John', 'abc'],
]);

it('leaves a missing book to the other rules', function (): void {
    expect(chapterExistsInBookErrors(['chapter' => 999]))->toBeEmpty();
});
