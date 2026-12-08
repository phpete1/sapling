## Controllers

- Use resource-style CRUD controllers (`index`, `show`, `store`, `update`, `destroy` and so on).
- Only include the methods that are actually used. No empty methods.
- Naming: resource first, for example `UserController` or `CommitPollController`.
- Location: `app/Http/Controllers/{Resource}/`.
- A method that has something to validate or authorise takes its own form request. A method with nothing to validate or authorise takes no request, or Laravel's own `Request` if it needs one. See the Form Requests guideline.
- The controller pulls typed values from the request and passes them to the action. For example, it builds the attributes array from `$request->string('name')->toString()`.
- Read through query classes and write through action classes. Never query a model directly.
