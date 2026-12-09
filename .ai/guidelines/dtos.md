## Data Classes

### Purpose

- A Data class gives validated input a fixed, typed shape, so HTTP, API and console entry points all hand the same contract to an action.
- Data classes are for data coming in only. Don't use them for query results or for data going back out to views. Models with their casts are enough there, and API output uses API Resources.

### Naming and location

- Never use the term DTO in code. Namespaces, folders, files and classes all use `Data`.
  - The only exception is this guideline's file name, `dtos.md`, so it's easy to find.
- Naming: the operation's verb (matching the action and ruleset), then the resource, then `Data`, for example `CreateVerseData` or `UpdateVerseData`. The class name matches the file name.
- Keep `Create` and `Update` Data classes separate, even when they're identical, so they can diverge later.
- Location: `app/Data/{Resource}/`, for example `app/Data/Verse/CreateVerseData.php` in the `App\Data\Verse` namespace.
- In a module: `app/Modules/{Module}/Data/`, with no extra resource folder, for example `app/Modules/VerseJournal/Data/CreateVerseData.php` in the `Modules\VerseJournal\Data` namespace.

### Class

- Data classes are always `final readonly`.
- Properties are `public`, typed and promoted in the constructor.
- No getters. Read properties directly, for example `$data->chapter`.
- The constructor is the real constructor. It can be called directly with typed values, for example in tests: `new CreateVerseData(book: Book::John, chapter: 3, verse: 16)`.

### Optional fields and defaults

- An optional field is a nullable property that defaults to `null`. Mark its key as optional in the array shape, for example `notes?: string|null`.
- A non-nullable field may only have a default when that default is a real business rule, for example `isPublic` defaulting to `false`.
- Put the default on the constructor parameter, so it lives in one place, and not in the database as well.
- Never use a default to hide data that should be required. Validation catches missing required data.
- `from*` constructors only pass the keys that are present, so the constructor defaults apply.

### Methods

- Data classes have only two kinds of method:
  - `from*` static named constructors for data coming in, for example `fromArray()`.
  - `to*` methods for data going out, for example `toArray()`.
- `fromArray()` covers validated input, because `validated()` returns an array. Don't add a separate `fromValidated()`.
- Only add a `from*` or `to*` method when something actually uses it. For example, add `fromModel()` only once something needs it.
- No business logic and no other methods.
- Every `from*` method does all the casting, and documents its input with a PHPStan array shape.

```php
final readonly class CreateVerseData
{
    public function __construct(
        public Book $book,
        public int $chapter,
        public int $verse,
        public ?string $notes = null,
        public bool $isPublic = false,
    ) {}

    /**
     * @param  array{book: int|string, chapter: int|string, verse: int|string, notes?: string|null, is_public?: bool|int|string}  $attributes
     */
    public static function fromArray(array $attributes): self
    {
        return new self(...[
            'book' => Book::from((int) $attributes['book']),
            'chapter' => (int) $attributes['chapter'],
            'verse' => (int) $attributes['verse'],
            ...array_key_exists('notes', $attributes) ? ['notes' => $attributes['notes']] : [],
            ...array_key_exists('is_public', $attributes) ? ['isPublic' => (bool) $attributes['is_public']] : [],
        ]);
    }

    /**
     * @return array{book: Book, chapter: int, verse: int, notes: string|null, is_public: bool}
     */
    public function toArray(): array
    {
        return [
            'book' => $this->book,
            'chapter' => $this->chapter,
            'verse' => $this->verse,
            'notes' => $this->notes,
            'is_public' => $this->isPublic,
        ];
    }
}
```

### Use in actions

- An action that receives multi-field input takes the Data object, for example `handle(CreateVerseData $data)` or `handle(Verse $verse, UpdateVerseData $data)`.
- Don't convert it back to an array before passing it in. The action calls `toArray()` itself if it needs an array.
- Single values stay as plain types, for example `int $id`.

Build it from validated input in a controller or command, and hand it to the action:

```php
resolve(CreateVerseAction::class)->handle(CreateVerseData::fromArray($request->validated()));
```

### Enforcement

- Arch tests check that every class in `App\Data` and in each module's `Data` namespace is `final`, is `readonly` and has the `Data` suffix.
- Pint (`final_class`) and PHPStan at level max already help with finality, types and array shapes.
- Allowing only `from*` and `to*` methods is a guideline only. No test enforces it.
