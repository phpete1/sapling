<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Models;

use Illuminate\Database\Eloquent\Attributes\UseEloquentBuilder;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Modules\VerseJournal\Builders\VerseBuilder;
use Modules\VerseJournal\Database\Factories\VerseFactory;
use Modules\VerseJournal\Enums\Book;

/**
 * @property-read int $id
 * @property Book $book
 * @property int $chapter
 * @property int $verse
 * @property string|null $text Null until the text is fetched from the ESV API
 * @property-read Carbon|null $created_at
 * @property-read Carbon|null $updated_at
 */
#[UseEloquentBuilder(VerseBuilder::class)]
#[UseFactory(VerseFactory::class)]
final class Verse extends Model
{
    /** @use HasFactory<VerseFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    public $fillable = [
        'book',
        'chapter',
        'verse',
        'text',
    ];

    /**
     * @return array<string, string>
     */
    public function casts(): array
    {
        return [
            'book' => Book::class,
            'chapter' => 'integer',
            'verse' => 'integer',
        ];
    }

    /**
     * The reference to show people, in the app locale, for example "John 3:16".
     * For the reference the ESV API expects, use Book::reference() instead.
     */
    public function reference(): string
    {
        return (string) __('verse-journal::messages.reference', [
            'book' => $this->book->label(),
            'chapter' => $this->chapter,
            'verse' => $this->verse,
        ]);
    }
}
