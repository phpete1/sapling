## Rulesets

- Validation rules live in a ruleset class, never inline in a form request. The same rules can then validate input from any source: HTTP requests, Artisan commands, TUIs, API payloads, imports and so on.
- Naming: the operation's verb (matching the action), then the resource, then `Ruleset`, for example `CreatePostRuleset` or `UpdatePostRuleset`. The class name matches the file name.
- Location: `app/Rulesets/{Resource}/`, for example `app/Rulesets/Post/CreatePostRuleset.php` in the `App\Rulesets\Post` namespace. Don't use `app/Rules/`, because that's where Laravel puts single custom rule objects (`make:rule`).
- In a module: `app/Modules/{Module}/Rulesets/`, for example `app/Modules/Post/Rulesets/CreatePostRuleset.php` in the `Modules\Post\Rulesets` namespace.
- Rulesets are `final readonly`. See the General guideline.
- One public method, `handle()`, which returns the rules array.
- Each field gets an array of rules, for example `'title' => ['required', 'string', 'max:255']`. Never use pipe-separated strings. `Rule` objects are fine alongside strings, for example `Rule::enum(Status::class)`, `Rule::unique(...)` and `Password::min(12)`.
- Document the return type with `@return array<string, array<int, mixed>>`.
- When the rules need context, pass it into `handle()`. For example, `UpdatePostRuleset::handle(Post $post)` can use `Rule::unique('posts')->ignore($post)`.
- A ruleset only returns rules. It never validates, reads the request, or touches the database itself.

```php
final readonly class CreatePostRuleset
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function handle(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('posts')],
        ];
    }
}
```

Use it from a form request:

```php
public function rules(): array
{
    return resolve(CreatePostRuleset::class)->handle();
}
```

Use it from anywhere else, such as a command:

```php
$attributes = validator($input, resolve(CreatePostRuleset::class)->handle())->validate();
```
