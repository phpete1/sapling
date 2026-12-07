## Architecture Tests

- `tests/Unit/ArchTest.php` uses Pest's `php`, `strict`, `security` and `laravel` presets.
- It also checks that every class in `App\Rules` and in each module's `Rules` namespace implements `ValidationRule`. The namespaces end in a trailing backslash (`App\Rules\`) so the test doesn't also match `App\Rulesets`.
- Never remove or weaken an arch test to get a pass.
