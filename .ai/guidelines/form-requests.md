## Form Requests

- One request class per controller method, even if it's an empty template.
- Naming: the controller method's verb (matching Laravel's resource method names), then the resource, then `Request`, for example `StoreUserRequest`, `UpdateUserRequest` or `IndexUserRequest`.
- Location: `app/Http/Requests/{Resource}/`.
- `authorize()` returns `true` by default.
- `rules()` never defines rules inline. It returns the rules from the matching rule set, for example `resolve(CreatePostRuleSet::class)->handle()`. See the Rule Sets guideline.
- A request with no input to validate returns an empty array from `rules()` and needs no rule set.
- A request class holds only `authorize()` and `rules()`. No getter methods.
