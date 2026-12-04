## Actions

- Naming: verb, then resource, then `Action`, for example `CreateUserAction`. The class name matches the file name.
- Location: `app/Actions/{Resource}/`.
- One public method, `handle()`.
- `handle()` returns `void` by default, unless told otherwise.
- An action does one thing only. To build a bigger operation, call other actions from inside it.
- Wrap the body of `handle()` in a database transaction.
- Default signature: the model first, then an `array $attributes`, for example `handle(User $user, array $attributes)`.
- Always document `$attributes` with a PHPStan array shape docblock, for example `@param array{name: string, email: string} $attributes`.
- Don't use DTOs unless asked.
