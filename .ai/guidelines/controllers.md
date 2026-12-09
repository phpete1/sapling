## Controllers

- Use resource-style CRUD controllers (`index`, `show`, `store`, `update`, `destroy` and so on).
- Only include the methods that are actually used. No empty methods.
- Naming: resource first, for example `UserController` or `CommitPollController`.
- Location: `app/Http/Controllers/{Resource}/`.
- A method that has something to validate or authorise takes its own form request. A method with nothing to validate or authorise takes no request, or Laravel's own `Request` if it needs one. See the Form Requests guideline.
- For multi-field input, the controller calls `$request->toData()` and passes the result straight to the action, for example `$createVerse->handle($request->toData())`. It does no casting of its own.
- Single values are pulled with the typed request methods, for example `$request->integer('id')`. See the Form Request Values guideline.
- API controllers work the same way.
- Read through query classes and write through action classes. Never query a model directly.
