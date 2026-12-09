## Actions

- Naming: verb, then resource, then `Action`, for example `CreateUserAction`. The class name matches the file name.
- Location: `app/Actions/{Resource}/`.
- Actions are `final readonly`. See the General guideline.
- One public method, `handle()`.
- `handle()` returns `void` by default, unless told otherwise.
- An action does one thing only. To build a bigger operation, call other actions from inside it.
- Only use a database transaction when the action makes more than one database write that must succeed or fail together. That includes writes made indirectly, such as through model events or observers.
- A single write (one create, update or delete) never gets a transaction, because the database already runs each statement atomically. That includes a delete whose related rows are removed by a foreign key cascade.
- External calls, such as API requests, happen before the transaction starts, never inside it.
- Default signature: the model first, then the input.
- An action that receives multi-field input takes a Data class, for example `handle(CreateUserData $data)` or `handle(User $user, UpdateUserData $data)`. See the Data Classes guideline (`dtos.md`).
  - Don't convert the Data object back to an array before passing it in. The action calls `toArray()` itself if it needs an array.
  - Single values stay as plain types, for example `handle(int $id)`.
