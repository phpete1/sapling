## Code Style

These are enforced by Pint and Rector. Write code this way from the start:

- `declare(strict_types=1);` in every PHP file.
- Concrete classes are `final`. Abstract classes are not, and their public methods can be overridden.
- Never use `protected` methods or properties. Use `public` or `private`, and make members that override framework defaults `public`. Abstract classes are the one exception. See the General guideline.
- Use strict comparison (`===`, `!==`).
- Use immutable dates (`CarbonImmutable` / `DateTimeImmutable`).
- Use `mb_*` string functions.
- Never use `sprintf`. Use `__()` with `:placeholders` for user-facing strings, and string interpolation for anything else, for example `"{$book} {$chapter}:{$verse}"`. An arch test enforces this.
- When a model or enum already has a method that formats a value, call it instead of rebuilding the string. For example, `Verse::reference()` gives the reference shown to people, in the app locale, and `Book::reference()` gives the fixed English one the ESV API expects.
- Import global classes, functions and constants with `use`, rather than prefixing them with `\`.
- Every parameter, return and property has a type.
- Use early returns, with no useless `else` or `elseif`.
- Always use parentheses with `new`, for example `new Foo()`.
