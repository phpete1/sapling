## Validation Rules

- Validation rules live in their own class, never inline in a form request. The same rules can then validate input from any source: HTTP requests, Artisan commands, TUIs, API payloads, imports and so on.
- Naming: the operation's verb (matching the action), then the resource, then `Rules`, for example `CreateUserRules` or `UpdateUserRules`.
- Location: `app/Validation/{Resource}/`. Don't use `app/Rules/`, because that's where Laravel puts single custom rule objects (`make:rule`).
- One public method, `handle()`, which returns the rules array.
- Each field gets an array of rules, for example `'email' => ['required', 'email', 'max:255']`. Never use pipe-separated strings. `Rule` objects are fine alongside strings, for example `Rule::enum(Status::class)`, `Rule::unique(...)` and `Password::min(12)`.
- Document the return type with `@return array<string, array<int, mixed>>`.
- When the rules need context, pass it into `handle()`. For example, `UpdateUserRules::handle(User $user)` can use `Rule::unique('users')->ignore($user)`.
- A rules class only returns rules. It never validates, reads the request, or touches the database itself.

```php
final class CreateUserRules
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function handle(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')],
        ];
    }
}
```

Use it from a form request:

```php
public function rules(): array
{
    return resolve(CreateUserRules::class)->handle();
}
```

Use it from anywhere else, such as a command:

```php
$attributes = validator($input, resolve(CreateUserRules::class)->handle())->validate();
```
