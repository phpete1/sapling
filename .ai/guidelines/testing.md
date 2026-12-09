## Testing

- Controllers and form requests (where a route has one) get their own test files, both as feature tests:
  - controller tests cover controller behaviour
  - request tests cover authorization and validation
- Everything else (actions, queries, builders, rulesets, rule classes, integrations, Data classes, enums, models) gets its own unit tests.
- Each module carries its own tests in `app/Modules/{Module}/Tests/`, split into `Feature` and `Unit` the same way as the top-level `tests/` folder. Removing a module removes its tests with it.
- Top-level `tests/` is only for app-wide tests that don't belong to a module, plus arch tests.
- `RefreshDatabase` is applied to both `Feature` and `Unit` in `tests/Pest.php`, so don't add it per test.
- `Http::preventStrayRequests()` is on for every test in `tests/Pest.php`, so no test can reach a real API. Fake HTTP calls with `Http::fake()`.
- 100% code coverage and 100% type coverage are required.
- Run `composer test` before calling any task done.
