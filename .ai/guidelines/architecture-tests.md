## Architecture Tests

- `tests/Unit/ArchTest.php` uses Pest's `php`, `strict`, `security` and `laravel` presets.
- It also checks that every class in `App\Rules` and in each module's `Rules` namespace implements `ValidationRule`.
- It checks integrations:
  - every class in `App\Integrations` and in each module's `Integrations` namespace has the `Integration` suffix and uses strict types and strict equality
  - concrete integrations are `final` and extend an abstract service base class
  - only integration classes use the `Http` facade
- The strict preset ignores the abstract integration base classes, which are found automatically. That's the only exception to it.
- To target a type folder across the app and its modules, use `typeNamespaces('Rules')` from `ArchTest.php`. Don't use Pest wildcards such as `Modules\*\Rules`, because they error when a module doesn't have that folder, and some expectations don't support them.
- Namespaces end in a trailing backslash (`App\Rules\`), so `App\Rules` doesn't also match `App\Rulesets`.
- Never remove or weaken an arch test to get a pass.
