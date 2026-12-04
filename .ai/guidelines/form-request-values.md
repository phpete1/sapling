## Form Request Values

- Pull typed values in the controller with `$request->string('x')->toString()`, `$request->integer('x')`, `$request->boolean('x')`, `$request->enum('x', Enum::class)` and `$request->date('x')`.
- Inside a field's rules array, `Rule` objects are fine alongside strings, for example `Rule::enum(Status::class)`, `Rule::unique(...)` and `Password::min(12)`.
