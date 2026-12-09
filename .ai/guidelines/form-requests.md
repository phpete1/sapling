## Form Requests

- A form request class only exists when a route has something to validate or authorise. That covers any input, not just HTML form submissions:
  - query strings, such as search, sort and filters
  - request bodies
  - route parameters
- A route with nothing to validate or authorise doesn't get a request class. Its controller type-hints no request, or Laravel's own `Illuminate\Http\Request` if it needs one.
- Never create a request class with an empty `rules()` and an `authorize()` that just returns `true`. A test enforces this.
- Every class in a `Requests` namespace extends `FormRequest` and has the `Request` suffix. An arch test enforces this.
- Naming: the controller method's verb (matching Laravel's resource method names), then the resource, then `Request`, for example `StoreUserRequest`, `UpdateUserRequest` or `IndexUserRequest`.
- Location: `app/Http/Requests/{Resource}/`.
- `authorize()` returns `true` by default.
- `rules()` never defines rules inline. It returns the rules from the matching ruleset, for example `resolve(CreatePostRuleset::class)->handle()`. See the Rulesets guideline.
- A request that only authorises returns an empty array from `rules()` and needs no ruleset.
- A request class holds `authorize()` and `rules()`, plus one optional `toData()` when its input maps to a Data class. See the Data Classes guideline (`dtos.md`).
- `toData()` only returns `XData::fromArray($this->validated())`, with its return type set to that specific Data class. It has no logic of its own. The Data class's `fromArray()` does all the casting.
- `toData()` is only ever reached with valid data, because a form request validates before the controller method runs.
- Nothing else is allowed: no getters, no extra validation methods and no other helpers.

```php
public function toData(): CreateVerseData
{
    return CreateVerseData::fromArray($this->validated());
}
```
