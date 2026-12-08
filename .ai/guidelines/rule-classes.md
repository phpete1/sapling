## Rule Classes

- A rule class is one validation check, made with `php artisan make:rule` and implementing `Illuminate\Contracts\Validation\ValidationRule`, for example `PostSlugExistsRule`. It's not a ruleset: a ruleset is the whole rules array for an operation, and a rule class is one check used inside that array.
- Use a rule class inside a ruleset's rules array, next to built-in rules, for example `'slug' => ['required', 'string', new PostSlugExistsRule]`.
- Give a check its own rule class when it is reusable or non-trivial, for example "a post exists with this slug" or a pattern check.
- Never put a validation check in a method on a form request or a ruleset. Make a rule class instead.
- Naming: describe the check, then `Rule`, for example `PostSlugExistsRule` or `UppercaseRule`. The class name matches the file name, so pass the full name to `make:rule`, for example `php artisan make:rule PostSlugExistsRule`.
- Location:
  - A check that belongs to one module goes in that module's `Rules` folder, in the `Modules\{Module}\Rules` namespace, for example `Modules\Post\Rules\PostSlugExistsRule`.
  - General checks, and every rule class in an app without modules, go in `app/Rules/` (the `App\Rules` namespace). This folder has no resource subfolders.
- Other modules can import and use a module's rule class directly. It doesn't need to be registered or merged anywhere.
- Every class in `App\Rules` and in a module's `Rules` namespace must implement `ValidationRule`. An arch test enforces this.
- Rule classes are `final readonly`. See the General guideline.
  - Exception: a rule class that implements `DataAwareRule` or `ValidatorAwareRule` is just `final`, because Laravel writes to it after it's created, through `setData()` or `setValidator()`. The arch test skips these.

```php
final readonly class PostSlugExistsRule implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! Post::query()->where('slug', $value)->exists()) {
            $fail('The :attribute does not match an existing post.');
        }
    }
}
```
