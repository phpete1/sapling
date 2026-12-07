## Rule Sets

- Validation rules live in a rule set class, never inline in a form request. The same rules can then validate input from any source: HTTP requests, Artisan commands, TUIs, API payloads, imports and so on.
- Naming: the operation's verb (matching the action), then the resource, then `RuleSet`, for example `CreatePostRuleSet` or `UpdatePostRuleSet`. The class name matches the file name.
- Location: `app/RuleSets/{Resource}/`, for example `app/RuleSets/Post/CreatePostRuleSet.php` in the `App\RuleSets\Post` namespace. Don't use `app/Rules/`, because that's where Laravel puts single custom rule objects (`make:rule`).
- In a module: `app/Modules/{Module}/RuleSets/`, for example `app/Modules/Post/RuleSets/CreatePostRuleSet.php` in the `Modules\Post\RuleSets` namespace.
- One public method, `handle()`, which returns the rules array.
- Each field gets an array of rules, for example `'title' => ['required', 'string', 'max:255']`. Never use pipe-separated strings. `Rule` objects are fine alongside strings, for example `Rule::enum(Status::class)`, `Rule::unique(...)` and `Password::min(12)`.
- Document the return type with `@return array<string, array<int, mixed>>`.
- When the rules need context, pass it into `handle()`. For example, `UpdatePostRuleSet::handle(Post $post)` can use `Rule::unique('posts')->ignore($post)`.
- A rule set only returns rules. It never validates, reads the request, or touches the database itself.

```php
final class CreatePostRuleSet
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
    return resolve(CreatePostRuleSet::class)->handle();
}
```

Use it from anywhere else, such as a command:

```php
$attributes = validator($input, resolve(CreatePostRuleSet::class)->handle())->validate();
```
