## Builders

- Custom Eloquent builders live in `app/Builders/{Resource}/`.
- One builder per model, named after it, for example `UserBuilder`.
- Attach the builder to the model with the `#[UseEloquentBuilder]` attribute.
- Method names describe a state, with no `where` or `scope` prefix, for example `active()` or `overdue()`.
- Every method returns the builder (`$this`), so it stays chainable.
- A builder never replaces a basic `where` chain. Give a constraint its own method only when it is messy, which means it:
  - needs a closure, such as a nested `where` group or a `whereHas` with conditions inside it
  - takes more than about three chained calls to express one idea
  - would need a comment to explain what it means
- A plain eager load or a simple relation filter stays inline.
- Reuse rule: when the same chain appears in two queries, a builder method is recommended. When it appears in three or more, a builder method is required.
