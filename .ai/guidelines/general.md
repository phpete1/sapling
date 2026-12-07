These are default conventions for this project. Follow them unless the user says otherwise.

## General

- One class, one job. Keep classes small and focused.
- Controllers never use models directly. They go through query classes for reads and action classes for writes.
- External APIs are only called through integration classes. See the Integrations guideline.
- Every class lives in a folder for its resource inside its type folder, even when it's the only file there:
  - `app/Actions/User/CreateUserAction.php`
  - `app/Queries/User/ActiveUsersQuery.php`
  - `app/Integrations/Esv/FetchEsvPassageIntegration.php` (the service is the resource)
  - `app/Rulesets/User/CreateUserRuleset.php`
  - `app/Http/Controllers/User/UserController.php`
  - `app/Http/Requests/User/StoreUserRequest.php`
- Exception for rule classes: general ones sit directly in `app/Rules/` with no resource folder. See the Rule Classes guideline.
- Exception for modules: the module is already the resource, so there's no extra resource folder inside it. Use `app/Modules/User/Http/Controllers/UserController.php`, not `.../Controllers/User/UserController.php`.
