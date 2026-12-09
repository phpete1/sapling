## Modules

- Modules live in `app/Modules`, under the `Modules` namespace.
- A module mirrors the `app` folder structure: `Actions`, `Queries`, `Builders`, `Integrations`, `Rulesets`, `Rules`, `Data`, `Http/Controllers`, `Http/Requests`, `Models`, `Enums` and so on.
- Each module carries its own tests in `app/Modules/{Module}/Tests/`, split into `Feature` and `Unit` the same way as the top-level `tests/` folder. Removing a module removes its tests with it. Top-level `tests/` is only for app-wide tests that don't belong to a module, plus arch tests.
- Each external API integration is its own module, named after the service (for example `Esv`), never part of the module that uses it. See the Integrations guideline.
