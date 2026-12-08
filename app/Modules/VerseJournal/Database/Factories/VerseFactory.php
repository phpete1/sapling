<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\VerseJournal\Enums\Book;
use Modules\VerseJournal\Models\Verse;

/**
 * @extends Factory<Verse>
 */
final class VerseFactory extends Factory
{
    /**
     * @var class-string<Verse>
     */
    public $model = Verse::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $book = collect(Book::cases())->random();

        return [
            'book' => $book,
            'chapter' => fake()->numberBetween(1, $book->chapterCount()),
            'verse' => fake()->numberBetween(1, 20),
            'text' => fake()->sentence(),
        ];
    }

    /**
     * A verse whose text was never fetched, such as one saved before the ESV API key became required.
     */
    public function withoutText(): self
    {
        return $this->state(['text' => null]);
    }
}
