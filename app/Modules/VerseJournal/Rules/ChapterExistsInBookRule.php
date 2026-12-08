<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Rules;

use Closure;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;
use Modules\VerseJournal\Enums\Book;

/**
 * Checks the chapter exists in the book given in the same input. It stays
 * quiet when the book or chapter is missing or invalid, because the book's
 * and chapter's own rules already report that.
 */
final class ChapterExistsInBookRule implements DataAwareRule, ValidationRule
{
    /**
     * @var array<array-key, mixed>
     */
    private array $data = [];

    /**
     * @param  array<array-key, mixed>  $data
     */
    public function setData(array $data): static
    {
        $this->data = $data;

        return $this;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $bookValue = filter_var($this->data['book'] ?? null, FILTER_VALIDATE_INT);
        $book = $bookValue === false ? null : Book::tryFrom($bookValue);
        $chapter = filter_var($value, FILTER_VALIDATE_INT);

        if (! $book instanceof Book || $chapter === false || $chapter <= $book->chapterCount()) {
            return;
        }

        $message = $book->chapterCount() === 1
            ? 'verse-journal::validation.chapter_exists_singular'
            : 'verse-journal::validation.chapter_exists_plural';

        $fail((string) __($message, [
            'book' => $book->label(),
            'count' => $book->chapterCount(),
        ]));
    }
}
