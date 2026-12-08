<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Enums;

/**
 * The 66 books of the Protestant canon. Each value is the book's place in the
 * Bible, from 1 (Genesis) to 66 (Revelation), so sorting by value gives Bible
 * order.
 */
enum Book: int
{
    case Genesis = 1;
    case Exodus = 2;
    case Leviticus = 3;
    case Numbers = 4;
    case Deuteronomy = 5;
    case Joshua = 6;
    case Judges = 7;
    case Ruth = 8;
    case FirstSamuel = 9;
    case SecondSamuel = 10;
    case FirstKings = 11;
    case SecondKings = 12;
    case FirstChronicles = 13;
    case SecondChronicles = 14;
    case Ezra = 15;
    case Nehemiah = 16;
    case Esther = 17;
    case Job = 18;
    case Psalms = 19;
    case Proverbs = 20;
    case Ecclesiastes = 21;
    case SongOfSolomon = 22;
    case Isaiah = 23;
    case Jeremiah = 24;
    case Lamentations = 25;
    case Ezekiel = 26;
    case Daniel = 27;
    case Hosea = 28;
    case Joel = 29;
    case Amos = 30;
    case Obadiah = 31;
    case Jonah = 32;
    case Micah = 33;
    case Nahum = 34;
    case Habakkuk = 35;
    case Zephaniah = 36;
    case Haggai = 37;
    case Zechariah = 38;
    case Malachi = 39;
    case Matthew = 40;
    case Mark = 41;
    case Luke = 42;
    case John = 43;
    case Acts = 44;
    case Romans = 45;
    case FirstCorinthians = 46;
    case SecondCorinthians = 47;
    case Galatians = 48;
    case Ephesians = 49;
    case Philippians = 50;
    case Colossians = 51;
    case FirstThessalonians = 52;
    case SecondThessalonians = 53;
    case FirstTimothy = 54;
    case SecondTimothy = 55;
    case Titus = 56;
    case Philemon = 57;
    case Hebrews = 58;
    case James = 59;
    case FirstPeter = 60;
    case SecondPeter = 61;
    case FirstJohn = 62;
    case SecondJohn = 63;
    case ThirdJohn = 64;
    case Jude = 65;
    case Revelation = 66;

    /**
     * The book whose English ESV name matches, ignoring case, for example
     * "1 Corinthians" or "john", or null when none does. It never depends on
     * the app locale.
     */
    public static function tryFromEsvName(string $name): ?self
    {
        $name = mb_strtolower($name);

        return array_find(self::cases(), fn (self $book): bool => mb_strtolower($book->esvName()) === $name);
    }

    /**
     * The full book name, for example "1 Corinthians".
     */
    public function label(): string
    {
        return (string) __('verse-journal::books.labels.'.$this->name);
    }

    /**
     * The SBL-style abbreviation, for example "Matt" or "1 Cor".
     */
    public function shortLabel(): string
    {
        return (string) __('verse-journal::books.short_labels.'.$this->name);
    }

    /**
     * The book's fixed English name as the ESV API expects it, for example
     * "1 Corinthians". Unlike label(), it never changes with the app locale.
     */
    public function esvName(): string
    {
        return match ($this) {
            self::Genesis => 'Genesis',
            self::Exodus => 'Exodus',
            self::Leviticus => 'Leviticus',
            self::Numbers => 'Numbers',
            self::Deuteronomy => 'Deuteronomy',
            self::Joshua => 'Joshua',
            self::Judges => 'Judges',
            self::Ruth => 'Ruth',
            self::FirstSamuel => '1 Samuel',
            self::SecondSamuel => '2 Samuel',
            self::FirstKings => '1 Kings',
            self::SecondKings => '2 Kings',
            self::FirstChronicles => '1 Chronicles',
            self::SecondChronicles => '2 Chronicles',
            self::Ezra => 'Ezra',
            self::Nehemiah => 'Nehemiah',
            self::Esther => 'Esther',
            self::Job => 'Job',
            self::Psalms => 'Psalms',
            self::Proverbs => 'Proverbs',
            self::Ecclesiastes => 'Ecclesiastes',
            self::SongOfSolomon => 'Song of Solomon',
            self::Isaiah => 'Isaiah',
            self::Jeremiah => 'Jeremiah',
            self::Lamentations => 'Lamentations',
            self::Ezekiel => 'Ezekiel',
            self::Daniel => 'Daniel',
            self::Hosea => 'Hosea',
            self::Joel => 'Joel',
            self::Amos => 'Amos',
            self::Obadiah => 'Obadiah',
            self::Jonah => 'Jonah',
            self::Micah => 'Micah',
            self::Nahum => 'Nahum',
            self::Habakkuk => 'Habakkuk',
            self::Zephaniah => 'Zephaniah',
            self::Haggai => 'Haggai',
            self::Zechariah => 'Zechariah',
            self::Malachi => 'Malachi',
            self::Matthew => 'Matthew',
            self::Mark => 'Mark',
            self::Luke => 'Luke',
            self::John => 'John',
            self::Acts => 'Acts',
            self::Romans => 'Romans',
            self::FirstCorinthians => '1 Corinthians',
            self::SecondCorinthians => '2 Corinthians',
            self::Galatians => 'Galatians',
            self::Ephesians => 'Ephesians',
            self::Philippians => 'Philippians',
            self::Colossians => 'Colossians',
            self::FirstThessalonians => '1 Thessalonians',
            self::SecondThessalonians => '2 Thessalonians',
            self::FirstTimothy => '1 Timothy',
            self::SecondTimothy => '2 Timothy',
            self::Titus => 'Titus',
            self::Philemon => 'Philemon',
            self::Hebrews => 'Hebrews',
            self::James => 'James',
            self::FirstPeter => '1 Peter',
            self::SecondPeter => '2 Peter',
            self::FirstJohn => '1 John',
            self::SecondJohn => '2 John',
            self::ThirdJohn => '3 John',
            self::Jude => 'Jude',
            self::Revelation => 'Revelation',
        };
    }

    /**
     * How many chapters the book has.
     */
    public function chapterCount(): int
    {
        return match ($this) {
            self::Genesis => 50,
            self::Exodus => 40,
            self::Leviticus => 27,
            self::Numbers => 36,
            self::Deuteronomy => 34,
            self::Joshua => 24,
            self::Judges => 21,
            self::Ruth => 4,
            self::FirstSamuel => 31,
            self::SecondSamuel => 24,
            self::FirstKings => 22,
            self::SecondKings => 25,
            self::FirstChronicles => 29,
            self::SecondChronicles => 36,
            self::Ezra => 10,
            self::Nehemiah => 13,
            self::Esther => 10,
            self::Job => 42,
            self::Psalms => 150,
            self::Proverbs => 31,
            self::Ecclesiastes => 12,
            self::SongOfSolomon => 8,
            self::Isaiah => 66,
            self::Jeremiah => 52,
            self::Lamentations => 5,
            self::Ezekiel => 48,
            self::Daniel => 12,
            self::Hosea => 14,
            self::Joel => 3,
            self::Amos => 9,
            self::Obadiah => 1,
            self::Jonah => 4,
            self::Micah => 7,
            self::Nahum => 3,
            self::Habakkuk => 3,
            self::Zephaniah => 3,
            self::Haggai => 2,
            self::Zechariah => 14,
            self::Malachi => 4,
            self::Matthew => 28,
            self::Mark => 16,
            self::Luke => 24,
            self::John => 21,
            self::Acts => 28,
            self::Romans => 16,
            self::FirstCorinthians => 16,
            self::SecondCorinthians => 13,
            self::Galatians => 6,
            self::Ephesians => 6,
            self::Philippians => 4,
            self::Colossians => 4,
            self::FirstThessalonians => 5,
            self::SecondThessalonians => 3,
            self::FirstTimothy => 6,
            self::SecondTimothy => 4,
            self::Titus => 3,
            self::Philemon => 1,
            self::Hebrews => 13,
            self::James => 5,
            self::FirstPeter => 5,
            self::SecondPeter => 3,
            self::FirstJohn => 5,
            self::SecondJohn => 1,
            self::ThirdJohn => 1,
            self::Jude => 1,
            self::Revelation => 22,
        };
    }

    /**
     * A passage reference the ESV API understands, for example "John 3:16".
     */
    public function reference(int $chapter, int $verse): string
    {
        return sprintf('%s %d:%d', $this->esvName(), $chapter, $verse);
    }
}
