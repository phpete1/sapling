## Queries

- A query class sits between the controller and the model. It is read-only, so it never writes or deletes.
- Naming: a descriptor, then `Query`, with no verb, for example `ActiveUsersQuery`.
- Location: `app/Queries/{Resource}/`.
- Queries are `final readonly`. See the General guideline.
- One query per file.
- One public method, `handle()`. Don't call it `get()`, to avoid clashing with Eloquent.
- Ideally return a collection of models, or a single model for a one-record query. A plain collection or array is fine when that fits better.
- A query can be a single line or a long chain.
- Light processing of the results is fine, using private helper methods in the same class.
