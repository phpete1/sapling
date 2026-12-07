## Modules

- Modules live in `app/Modules`, under the `Modules` namespace.
- A module mirrors the `app` folder structure: `Actions`, `Queries`, `Builders`, `Integrations`, `Rulesets`, `Rules`, `Http/Controllers`, `Http/Requests`, `Models`, `Enums` and so on.
- Each external API integration is its own module, named after the service (for example `Esv`), never part of the module that uses it. See the Integrations guideline.
