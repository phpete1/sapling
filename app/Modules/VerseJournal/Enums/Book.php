<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Enums;

/**
 * The 66 books of the Protestant canon. Cases are declared in Bible order,
 * which position() relies on.
 */
enum Book: string
{
    case Genesis = 'Genesis';
    case Exodus = 'Exodus';
    case Leviticus = 'Leviticus';
    case Numbers = 'Numbers';
    case Deuteronomy = 'Deuteronomy';
    case Joshua = 'Joshua';
    case Judges = 'Judges';
    case Ruth = 'Ruth';
    case FirstSamuel = '1 Samuel';
    case SecondSamuel = '2 Samuel';
    case FirstKings = '1 Kings';
    case SecondKings = '2 Kings';
    case FirstChronicles = '1 Chronicles';
    case SecondChronicles = '2 Chronicles';
    case Ezra = 'Ezra';
    case Nehemiah = 'Nehemiah';
    case Esther = 'Esther';
    case Job = 'Job';
    case Psalms = 'Psalms';
    case Proverbs = 'Proverbs';
    case Ecclesiastes = 'Ecclesiastes';
    case SongOfSolomon = 'Song of Solomon';
    case Isaiah = 'Isaiah';
    case Jeremiah = 'Jeremiah';
    case Lamentations = 'Lamentations';
    case Ezekiel = 'Ezekiel';
    case Daniel = 'Daniel';
    case Hosea = 'Hosea';
    case Joel = 'Joel';
    case Amos = 'Amos';
    case Obadiah = 'Obadiah';
    case Jonah = 'Jonah';
    case Micah = 'Micah';
    case Nahum = 'Nahum';
    case Habakkuk = 'Habakkuk';
    case Zephaniah = 'Zephaniah';
    case Haggai = 'Haggai';
    case Zechariah = 'Zechariah';
    case Malachi = 'Malachi';
    case Matthew = 'Matthew';
    case Mark = 'Mark';
    case Luke = 'Luke';
    case John = 'John';
    case Acts = 'Acts';
    case Romans = 'Romans';
    case FirstCorinthians = '1 Corinthians';
    case SecondCorinthians = '2 Corinthians';
    case Galatians = 'Galatians';
    case Ephesians = 'Ephesians';
    case Philippians = 'Philippians';
    case Colossians = 'Colossians';
    case FirstThessalonians = '1 Thessalonians';
    case SecondThessalonians = '2 Thessalonians';
    case FirstTimothy = '1 Timothy';
    case SecondTimothy = '2 Timothy';
    case Titus = 'Titus';
    case Philemon = 'Philemon';
    case Hebrews = 'Hebrews';
    case James = 'James';
    case FirstPeter = '1 Peter';
    case SecondPeter = '2 Peter';
    case FirstJohn = '1 John';
    case SecondJohn = '2 John';
    case ThirdJohn = '3 John';
    case Jude = 'Jude';
    case Revelation = 'Revelation';

    /**
     * The full book name, for example "1 Corinthians".
     */
    public function label(): string
    {
        return $this->value;
    }

    /**
     * The SBL-style abbreviation, for example "Matt" or "1 Cor".
     */
    public function shortLabel(): string
    {
        return match ($this) {
            self::Genesis => 'Gen',
            self::Exodus => 'Exod',
            self::Leviticus => 'Lev',
            self::Numbers => 'Num',
            self::Deuteronomy => 'Deut',
            self::Joshua => 'Josh',
            self::Judges => 'Judg',
            self::Ruth => 'Ruth',
            self::FirstSamuel => '1 Sam',
            self::SecondSamuel => '2 Sam',
            self::FirstKings => '1 Kgs',
            self::SecondKings => '2 Kgs',
            self::FirstChronicles => '1 Chr',
            self::SecondChronicles => '2 Chr',
            self::Ezra => 'Ezra',
            self::Nehemiah => 'Neh',
            self::Esther => 'Esth',
            self::Job => 'Job',
            self::Psalms => 'Ps',
            self::Proverbs => 'Prov',
            self::Ecclesiastes => 'Eccl',
            self::SongOfSolomon => 'Song',
            self::Isaiah => 'Isa',
            self::Jeremiah => 'Jer',
            self::Lamentations => 'Lam',
            self::Ezekiel => 'Ezek',
            self::Daniel => 'Dan',
            self::Hosea => 'Hos',
            self::Joel => 'Joel',
            self::Amos => 'Amos',
            self::Obadiah => 'Obad',
            self::Jonah => 'Jonah',
            self::Micah => 'Mic',
            self::Nahum => 'Nah',
            self::Habakkuk => 'Hab',
            self::Zephaniah => 'Zeph',
            self::Haggai => 'Hag',
            self::Zechariah => 'Zech',
            self::Malachi => 'Mal',
            self::Matthew => 'Matt',
            self::Mark => 'Mark',
            self::Luke => 'Luke',
            self::John => 'John',
            self::Acts => 'Acts',
            self::Romans => 'Rom',
            self::FirstCorinthians => '1 Cor',
            self::SecondCorinthians => '2 Cor',
            self::Galatians => 'Gal',
            self::Ephesians => 'Eph',
            self::Philippians => 'Phil',
            self::Colossians => 'Col',
            self::FirstThessalonians => '1 Thess',
            self::SecondThessalonians => '2 Thess',
            self::FirstTimothy => '1 Tim',
            self::SecondTimothy => '2 Tim',
            self::Titus => 'Titus',
            self::Philemon => 'Phlm',
            self::Hebrews => 'Heb',
            self::James => 'Jas',
            self::FirstPeter => '1 Pet',
            self::SecondPeter => '2 Pet',
            self::FirstJohn => '1 John',
            self::SecondJohn => '2 John',
            self::ThirdJohn => '3 John',
            self::Jude => 'Jude',
            self::Revelation => 'Rev',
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
     * The book's place in the Bible, from 1 (Genesis) to 66 (Revelation).
     */
    public function position(): int
    {
        return (int) array_search($this, self::cases(), true) + 1;
    }

    /**
     * A passage reference the ESV API understands, for example "John 3:16".
     */
    public function reference(int $chapter, int $verse): string
    {
        return sprintf('%s %d:%d', $this->value, $chapter, $verse);
    }
}
