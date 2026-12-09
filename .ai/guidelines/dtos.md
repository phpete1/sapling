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

- An optional field is a nullable property that defaults to `null`. Say in the `fromArray()` docblock that its key is optional.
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
- Every `from*` method does all the casting. Callers hand over the raw validated array with no casting of their own, so a form request, a command and an API endpoint all pass the array in the same way.
- `fromArray()` takes `array<array-key, mixed>`, because that's what `validated()` returns. A sealed array shape doesn't work there: PHPStan can't prove that `validated()` matches it. Document the keys it expects in the docblock instead.
- Cast with `fluent($attributes)` and its typed methods, such as `integer()`, `string()`, `boolean()` and `date()`. Never use `(int)` casts or `@var` overrides on `mixed`.
- For a required enum, use `Book::from($input->integer('book'))`. `enum()` can return `null`, so PHPStan rejects it for a non-nullable property. Keep `enum()` for nullable enum properties.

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
     * Takes the raw validated input, with the keys book, chapter and verse,
     * and optionally notes and is_public.
     *
     * @param  array<array-key, mixed>  $attributes
     */
    public static function fromArray(array $attributes): self
    {
        $input = fluent($attributes);

        return new self(...[
            'book' => Book::from($input->integer('book')),
            'chapter' => $input->integer('chapter'),
            'verse' => $input->integer('verse'),
            ...$input->has('notes') ? ['notes' => $input->string('notes')->toString()] : [],
            ...$input->has('is_public') ? ['isPublic' => $input->boolean('is_public')] : [],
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

Build it from validated input and hand it to the action. A controller goes through the form request's `toData()`, and a command calls `fromArray()` with its own validated array:

```php
$createVerse->handle($request->toData());

$createVerse->handle(CreateVerseData::fromArray($validator->validated()));
```

### Enforcement

- Arch tests check that every class in `App\Data` and in each module's `Data` namespace is `final`, is `readonly` and has the `Data` suffix.
- Pint (`final_class`) and PHPStan at level max already help with finality, types and array shapes.
- Allowing only `from*` and `to*` methods is a guideline only. No test enforces it.
