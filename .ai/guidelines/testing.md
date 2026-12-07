## Testing

- Controllers and form requests get their own test files, both as feature tests:
  - controller tests cover controller behaviour
  - request tests cover authorization and validation
- Everything else (actions, queries, builders, rulesets, rule classes, enums, models) gets its own unit tests.
- `RefreshDatabase` is applied to both `Feature` and `Unit` in `tests/Pest.php`, so don't add it per test.
- 100% code coverage and 100% type coverage are required.
- Run `composer test` before calling any task done.
