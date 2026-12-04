## Form Requests

- One request class per controller method, even if it's an empty template.
- Naming: the controller method's verb (matching Laravel's resource method names), then the resource, then `Request`, for example `StoreUserRequest`, `UpdateUserRequest` or `IndexUserRequest`.
- Location: `app/Http/Requests/{Resource}/`.
- `authorize()` returns `true` by default.
- `rules()` uses an array for each field, for example `'email' => ['required', 'email', 'max:255']`. Never use pipe-separated strings.
- A request class holds only `authorize()` and `rules()`. No getter methods.
