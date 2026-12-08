## Models

- Every model declares `$fillable` as `public`. Mass assignment protection stays on.
- Strict mode is on (`Model::shouldBeStrict()`), which means:
  - no lazy loading
  - no accessing missing attributes
  - no silently discarded attributes
- Every model has its own factory and its own seeder.
- Define casts in the `casts()` method. Make it `public`, not `protected`. It overrides a parent method, and PHP lets an override widen its visibility.
- Every relationship method has a return type and a generic docblock, for example `@return HasMany<Post, $this>`.
- A custom builder is attached with `#[UseEloquentBuilder]`.
