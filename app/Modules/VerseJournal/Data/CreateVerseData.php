<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Data;

use Modules\VerseJournal\Enums\Book;

final readonly class CreateVerseData
{
    public function __construct(
        public Book $book,
        public int $chapter,
        public int $verse,
    ) {}

    /**
     * Takes the raw validated input, for example from validated(), with the
     * keys book, chapter and verse.
     *
     * @param  array<array-key, mixed>  $attributes
     */
    public static function fromArray(array $attributes): self
    {
        $input = fluent($attributes);

        return new self(
            book: Book::from($input->integer('book')),
            chapter: $input->integer('chapter'),
            verse: $input->integer('verse'),
        );
    }

    /**
     * @return array{book: Book, chapter: int, verse: int}
     */
    public function toArray(): array
    {
        return [
            'book' => $this->book,
            'chapter' => $this->chapter,
            'verse' => $this->verse,
        ];
    }
}
