<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Lang;
use Modules\VerseJournal\Enums\Book;

test('the canon has 66 books and 1,189 chapters', function (): void {
    $books = collect(Book::cases());

    expect($books)->toHaveCount(66)
        ->and($books->sum(fn (Book $book): int => $book->chapterCount()))->toBe(1189);
});

test('each book has its position, name, ESV name, abbreviation and chapter count', function (Book $book, string $label, string $shortLabel, int $chapterCount, int $position): void {
    expect($book->value)->toBe($position)
        ->and($book->label())->toBe($label)
        ->and($book->esvName())->toBe($label)
        ->and($book->shortLabel())->toBe($shortLabel)
        ->and($book->chapterCount())->toBe($chapterCount);
})->with([
    'Genesis' => [Book::Genesis, 'Genesis', 'Gen', 50, 1],
    'Exodus' => [Book::Exodus, 'Exodus', 'Exod', 40, 2],
    'Leviticus' => [Book::Leviticus, 'Leviticus', 'Lev', 27, 3],
    'Numbers' => [Book::Numbers, 'Numbers', 'Num', 36, 4],
    'Deuteronomy' => [Book::Deuteronomy, 'Deuteronomy', 'Deut', 34, 5],
    'Joshua' => [Book::Joshua, 'Joshua', 'Josh', 24, 6],
    'Judges' => [Book::Judges, 'Judges', 'Judg', 21, 7],
    'Ruth' => [Book::Ruth, 'Ruth', 'Ruth', 4, 8],
    '1 Samuel' => [Book::FirstSamuel, '1 Samuel', '1 Sam', 31, 9],
    '2 Samuel' => [Book::SecondSamuel, '2 Samuel', '2 Sam', 24, 10],
    '1 Kings' => [Book::FirstKings, '1 Kings', '1 Kgs', 22, 11],
    '2 Kings' => [Book::SecondKings, '2 Kings', '2 Kgs', 25, 12],
    '1 Chronicles' => [Book::FirstChronicles, '1 Chronicles', '1 Chr', 29, 13],
    '2 Chronicles' => [Book::SecondChronicles, '2 Chronicles', '2 Chr', 36, 14],
    'Ezra' => [Book::Ezra, 'Ezra', 'Ezra', 10, 15],
    'Nehemiah' => [Book::Nehemiah, 'Nehemiah', 'Neh', 13, 16],
    'Esther' => [Book::Esther, 'Esther', 'Esth', 10, 17],
    'Job' => [Book::Job, 'Job', 'Job', 42, 18],
    'Psalms' => [Book::Psalms, 'Psalms', 'Ps', 150, 19],
    'Proverbs' => [Book::Proverbs, 'Proverbs', 'Prov', 31, 20],
    'Ecclesiastes' => [Book::Ecclesiastes, 'Ecclesiastes', 'Eccl', 12, 21],
    'Song of Solomon' => [Book::SongOfSolomon, 'Song of Solomon', 'Song', 8, 22],
    'Isaiah' => [Book::Isaiah, 'Isaiah', 'Isa', 66, 23],
    'Jeremiah' => [Book::Jeremiah, 'Jeremiah', 'Jer', 52, 24],
    'Lamentations' => [Book::Lamentations, 'Lamentations', 'Lam', 5, 25],
    'Ezekiel' => [Book::Ezekiel, 'Ezekiel', 'Ezek', 48, 26],
    'Daniel' => [Book::Daniel, 'Daniel', 'Dan', 12, 27],
    'Hosea' => [Book::Hosea, 'Hosea', 'Hos', 14, 28],
    'Joel' => [Book::Joel, 'Joel', 'Joel', 3, 29],
    'Amos' => [Book::Amos, 'Amos', 'Amos', 9, 30],
    'Obadiah' => [Book::Obadiah, 'Obadiah', 'Obad', 1, 31],
    'Jonah' => [Book::Jonah, 'Jonah', 'Jonah', 4, 32],
    'Micah' => [Book::Micah, 'Micah', 'Mic', 7, 33],
    'Nahum' => [Book::Nahum, 'Nahum', 'Nah', 3, 34],
    'Habakkuk' => [Book::Habakkuk, 'Habakkuk', 'Hab', 3, 35],
    'Zephaniah' => [Book::Zephaniah, 'Zephaniah', 'Zeph', 3, 36],
    'Haggai' => [Book::Haggai, 'Haggai', 'Hag', 2, 37],
    'Zechariah' => [Book::Zechariah, 'Zechariah', 'Zech', 14, 38],
    'Malachi' => [Book::Malachi, 'Malachi', 'Mal', 4, 39],
    'Matthew' => [Book::Matthew, 'Matthew', 'Matt', 28, 40],
    'Mark' => [Book::Mark, 'Mark', 'Mark', 16, 41],
    'Luke' => [Book::Luke, 'Luke', 'Luke', 24, 42],
    'John' => [Book::John, 'John', 'John', 21, 43],
    'Acts' => [Book::Acts, 'Acts', 'Acts', 28, 44],
    'Romans' => [Book::Romans, 'Romans', 'Rom', 16, 45],
    '1 Corinthians' => [Book::FirstCorinthians, '1 Corinthians', '1 Cor', 16, 46],
    '2 Corinthians' => [Book::SecondCorinthians, '2 Corinthians', '2 Cor', 13, 47],
    'Galatians' => [Book::Galatians, 'Galatians', 'Gal', 6, 48],
    'Ephesians' => [Book::Ephesians, 'Ephesians', 'Eph', 6, 49],
    'Philippians' => [Book::Philippians, 'Philippians', 'Phil', 4, 50],
    'Colossians' => [Book::Colossians, 'Colossians', 'Col', 4, 51],
    '1 Thessalonians' => [Book::FirstThessalonians, '1 Thessalonians', '1 Thess', 5, 52],
    '2 Thessalonians' => [Book::SecondThessalonians, '2 Thessalonians', '2 Thess', 3, 53],
    '1 Timothy' => [Book::FirstTimothy, '1 Timothy', '1 Tim', 6, 54],
    '2 Timothy' => [Book::SecondTimothy, '2 Timothy', '2 Tim', 4, 55],
    'Titus' => [Book::Titus, 'Titus', 'Titus', 3, 56],
    'Philemon' => [Book::Philemon, 'Philemon', 'Phlm', 1, 57],
    'Hebrews' => [Book::Hebrews, 'Hebrews', 'Heb', 13, 58],
    'James' => [Book::James, 'James', 'Jas', 5, 59],
    '1 Peter' => [Book::FirstPeter, '1 Peter', '1 Pet', 5, 60],
    '2 Peter' => [Book::SecondPeter, '2 Peter', '2 Pet', 3, 61],
    '1 John' => [Book::FirstJohn, '1 John', '1 John', 5, 62],
    '2 John' => [Book::SecondJohn, '2 John', '2 John', 1, 63],
    '3 John' => [Book::ThirdJohn, '3 John', '3 John', 1, 64],
    'Jude' => [Book::Jude, 'Jude', 'Jude', 1, 65],
    'Revelation' => [Book::Revelation, 'Revelation', 'Rev', 22, 66],
]);

test('a book can be found by its English name in any case', function (string $name, Book $book): void {
    expect(Book::tryFromEsvName($name))->toBe($book);
})->with([
    '1 Corinthians' => ['1 Corinthians', Book::FirstCorinthians],
    'John' => ['John', Book::John],
    'lower case' => ['john', Book::John],
    'upper case' => ['SONG OF SOLOMON', Book::SongOfSolomon],
]);

test('a book is found by its English name whatever the app locale', function (): void {
    Lang::addLines(['books.labels.John' => 'Johannes'], 'de', 'verse-journal');
    app()->setLocale('de');

    expect(Book::tryFromEsvName('John'))->toBe(Book::John)
        ->and(Book::tryFromEsvName('Johannes'))->toBeNull();
});

test('no book is found for a name that does not match', function (string $name): void {
    expect(Book::tryFromEsvName($name))->toBeNull();
})->with([
    'an unknown book' => ['Hezekiah'],
    'an abbreviation' => ['Matt'],
    'a position' => ['43'],
]);

test('a reference is the book name, chapter and verse', function (): void {
    expect(Book::FirstCorinthians->reference(13, 4))->toBe('1 Corinthians 13:4');
});

test('a reference uses the English book name whatever the app locale', function (): void {
    Lang::addLines(['books.labels.John' => 'Johannes'], 'de', 'verse-journal');
    app()->setLocale('de');

    expect(Book::John->label())->toBe('Johannes')
        ->and(Book::John->reference(3, 16))->toBe('John 3:16');
});
