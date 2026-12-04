## Models

- Every model declares `$fillable`. Mass assignment protection stays on.
- Strict mode is on (`Model::shouldBeStrict()`), which means:
  - no lazy loading
  - no accessing missing attributes
  - no silently discarded attributes
- Every model has its own factory and its own seeder.
- Define casts in the `casts()` method. It must be `protected`, because it overrides a parent method.
- Every relationship method has a return type and a generic docblock, for example `@return HasMany<Post, $this>`.
- A custom builder is attached with `#[UseEloquentBuilder]`.
