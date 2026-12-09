These are default conventions for this project. Follow them unless the user says otherwise.

## General

- One class, one job. Keep classes small and focused.
- Controllers never use models directly. They go through query classes for reads and action classes for writes.
- External APIs are only called through integration classes. See the Integrations guideline.
- Every user-facing string always goes through a lang file using `__()`. Never hardcode user-facing strings. See the Localisation guideline for how.
- Classes never use `protected` methods or properties. Use `public` or `private` instead.
  - This includes members that override framework defaults, such as a model's `$fillable` and `casts()`, a factory's `$model`, or a command's `$signature` and `$description`. PHP lets an overriding member widen its visibility, so make them `public`.
  - Abstract classes are the one exception. They may use `protected` for members meant only for their child classes, such as an integration's shared `client()` method.
  - Arch tests enforce this.
- Stateless classes are always `final readonly`: actions, queries, rulesets, rule classes and integrations. An integration's abstract service base class is `abstract readonly`.
  - Exception: a class can't be `readonly` if it extends a class that isn't `readonly`, or if a parent class or framework interface writes to its properties after it's created. For example, a rule class implementing `DataAwareRule` can't be `readonly`, because Laravel hands it data through `setData()`.
  - So classes that extend framework classes with mutable state are never `readonly`: builders, models, form requests, commands and controllers.
  - Rector's `ReadOnlyClassRector` only makes a class `readonly` when it has promoted or declared properties, so write stateless classes as `readonly` from the start.
  - Arch tests enforce this.
- Data classes are always `final readonly` too. See the Data Classes guideline.
- Every class lives in a folder for its resource inside its type folder, even when it's the only file there:
  - `app/Actions/User/CreateUserAction.php`
  - `app/Queries/User/ActiveUsersQuery.php`
  - `app/Integrations/Esv/FetchEsvPassageIntegration.php` (the service is the resource)
  - `app/Rulesets/User/CreateUserRuleset.php`
  - `app/Data/User/CreateUserData.php`
  - `app/Http/Controllers/User/UserController.php`
  - `app/Http/Requests/User/StoreUserRequest.php`
- Exception for rule classes: general ones sit directly in `app/Rules/` with no resource folder. See the Rule Classes guideline.
- Exception for modules: the module is already the resource, so there's no extra resource folder inside it. Use `app/Modules/User/Http/Controllers/UserController.php`, not `.../Controllers/User/UserController.php`.
