## Architecture Tests

- `tests/Unit/ArchTest.php` uses Pest's `php`, `strict`, `security` and `laravel` presets.
- It also checks that every class in `App\Rules` and in each module's `Rules` namespace implements `ValidationRule`.
- It checks integrations:
  - every class in `App\Integrations` and in each module's `Integrations` namespace has the `Integration` suffix and uses strict types and strict equality
  - concrete integrations are `final` and extend an abstract service base class
  - only integration classes use the `Http` facade
- It checks form requests:
  - every class in `App\Http\Requests` and in each module's `Http\Requests` namespace extends `FormRequest` and has the `Request` suffix
  - no request class has an empty `rules()` together with an `authorize()` that just returns `true`. Neither Rector nor Larastan has a rule for this, so it's a Pest test
- The strict preset ignores abstract classes, which are found automatically across the app and its modules. They can't pass it, because it requires `final` and bans abstract classes. That's the only exception to it.
  - Separate tests make abstract classes still use strict types and strict equality.
  - Abstract classes may have `protected` methods, for members meant only for their child classes.
- Every class except abstract ones has no `protected` properties. The strict preset only checks methods, so a separate test covers properties.
- To target a type folder across the app and its modules, use `typeNamespaces('Rules')` from `ArchTest.php`, or `typeNamespaces('Http/Requests')` for a nested folder. `typeClasses()` lists the classes in those namespaces. Don't use Pest wildcards such as `Modules\*\Rules`, because they error when a module doesn't have that folder, and some expectations don't support them.
- Namespaces end in a trailing backslash (`App\Rules\`), so `App\Rules` doesn't also match `App\Rulesets`.
- Never remove or weaken an arch test to get a pass.
