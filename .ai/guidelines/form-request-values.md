## Form Request Values

- Pull typed values in the controller with `$request->string('x')->toString()`, `$request->integer('x')`, `$request->boolean('x')`, `$request->enum('x', Enum::class)` and `$request->date('x')`.
