<?php

declare(strict_types=1);

use Modules\VerseJournal\Enums\Book;
use Modules\VerseJournal\Rulesets\CreateVerseRuleset;

it('accepts a real book, chapter and verse', function (): void {
    $validator = validator(
        ['book' => Book::FirstCorinthians->value, 'chapter' => '13', 'verse' => '4'],
        resolve(CreateVerseRuleset::class)->handle(),
    );

    expect($validator->passes())->toBeTrue();
});

it('rejects invalid input with a clear message', function (array $input, string $field, string $message): void {
    $validator = validator(
        [...['book' => Book::John->value, 'chapter' => 3, 'verse' => 16], ...$input],
        resolve(CreateVerseRuleset::class)->handle(),
    );

    expect($validator->errors()->get($field))->toBe([$message]);
})->with([
    'missing book' => [['book' => null], 'book', 'The book field is required.'],
    'unknown book' => [['book' => 'Hezekiah'], 'book', "That book doesn't exist."],
    'book past Revelation' => [['book' => 67], 'book', "That book doesn't exist."],
    'book name instead of its position' => [['book' => 'John'], 'book', "That book doesn't exist."],
    'missing chapter' => [['chapter' => null], 'chapter', 'The chapter field is required.'],
    'fractional chapter' => [['chapter' => '1.5'], 'chapter', 'The chapter field must be an integer.'],
    'zero chapter' => [['chapter' => 0], 'chapter', 'The chapter field must be at least 1.'],
    'chapter past the end of the book' => [['book' => Book::Jude->value, 'chapter' => 2], 'chapter', 'Jude only has 1 chapter.'],
    'missing verse' => [['verse' => null], 'verse', 'The verse field is required.'],
    'non-numeric verse' => [['verse' => 'sixteen'], 'verse', 'The verse field must be an integer.'],
    'zero verse' => [['verse' => 0], 'verse', 'The verse field must be at least 1.'],
]);
