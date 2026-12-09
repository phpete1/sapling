## Form Request Values

- Pull single typed values in the controller with `$request->string('x')->toString()`, `$request->integer('x')`, `$request->boolean('x')`, `$request->enum('x', Enum::class)` and `$request->date('x')`.
- Multi-field input that maps to a Data class goes through `$request->toData()` instead. Don't pull and cast its fields one by one. See the Form Requests guideline.
