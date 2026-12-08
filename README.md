<h1 align="center">🌱</h1>

<h1 align="center">Sapling</h1>

<p align="center">
    <em>"He is like a tree planted by streams of water that yields fruit in its season, and its leaf does not wither."</em><br>
    <sub>Psalm 1:3</sub>
</p>

<p align="center">
    <a href="https://github.com/phpete1/sapling/actions"><img src="https://github.com/phpete1/sapling/actions/workflows/tests.yml/badge.svg" alt="Tests"></a>
    <img src="https://img.shields.io/badge/PHP-8.5-777BB4" alt="PHP 8.5">
    <img src="https://img.shields.io/badge/Laravel-13-FF2D20" alt="Laravel 13">
    <img src="https://img.shields.io/badge/license-MIT-green" alt="MIT">
</p>

---

**Sapling** is a stripped-back, ridiculously strict Laravel starter kit. Plant it, water it, and watch your next project grow up straight, with types everywhere, tests on everything and no weeds.

It's opinionated on purpose. Every new project starts with the same guardrails, so you (and your AI agents) can stop arguing with the codebase and start building.

## 🌱 Key Features

- **🔒 Ultra-strict by default.** PHPStan at max level with bleeding edge, strict Pint rules, Rector, `final` classes and `declare(strict_types=1)` everywhere.
- **💯 100% coverage, enforced.** Both type coverage and line coverage must hit 100%, or the build fails. Nothing ships untested.
- **🤖 AI-ready.** Laravel Boost comes pre-installed with house guidelines, so agents write code the Sapling way, not their way.
- **🧱 Opinionated architecture.** Actions for writes, query classes for reads, custom builders, reusable rulesets, custom rule classes, integrations for external APIs, backed enums and form requests only where there's something to validate or authorise.
- **✂️ Stripped back.** No auth, no User model and no front-end framework. Add Livewire, Inertia or Fortify only when a project actually needs them.
- **🛡️ Guarded commits.** GrumPHP checks every commit, and GitHub Actions runs the full suite on every push.

## 🚀 Getting Started

You'll need PHP 8.5, Composer, Node and the PCOV extension (for coverage).

```bash
git clone https://github.com/phpete/sapling.git my-app
cd my-app
rm -rf .git
composer setup
```

`composer setup` initialises a fresh git repo, installs dependencies, creates your `.env`, sets up SQLite, runs migrations, hooks up GrumPHP and builds your assets.

Then start everything (server, queue, logs and Vite) with one command:

```bash
composer dev
```

## 💧 Keeping It Healthy

| Command | What it does |
| --- | --- |
| `composer lint` | Fixes your code with Rector and Pint |
| `composer test:lint` | Checks formatting and refactors without changing anything |
| `composer test:types` | Runs PHPStan at max level |
| `composer test:type-coverage` | Requires 100% type coverage |
| `composer test:unit` | Runs Pest with 100% code coverage |
| `composer test` | Runs all of the above |

If `composer test` is green, you're good to go.

## 🌳 How It Grows

Sapling nudges every project into the same shape:

```
app/
├── Actions/{Resource}/      # One job each, e.g. CreateInvoiceAction
├── Builders/{Resource}/     # Named query constraints, e.g. ->overdue()
├── Enums/                   # Native backed enums
├── Http/
│   ├── Controllers/{Resource}/
│   └── Requests/{Resource}/ # One per controller method
├── Integrations/{Service}/  # One per API endpoint, e.g. FetchEsvPassageIntegration
├── Models/
├── Modules/                 # Bigger features, mirroring app/
├── Queries/{Resource}/      # Read-only, e.g. ActiveUsersQuery
├── Rules/                   # Single validation checks, e.g. PostSlugExistsRule
└── Rulesets/{Resource}/     # Reusable validation rules, e.g. CreatePostRuleset
```

Controllers stay thin. They read through queries, write through actions, and never touch a model directly. External APIs are only called through integrations, and tests can never reach a real API.

## 🤖 Working with AI

The house rules live in `.ai/guidelines/`. Boost turns them into the files your agent reads (`AGENTS.md` and friends), so edit the guidelines, never the generated files.

Agents are told to:

- follow the architecture above
- use Laravel helpers over facades
- debug with Tinker, never throwaway scripts
- never add ignore comments or PHPStan baselines
- run `composer test` before calling anything done

## 🙏 Credits

Inspired by [Nuno Maduro's starter kit](https://github.com/nunomaduro/laravel-starter-kit), and built on [Laravel](https://laravel.com), [Pest](https://pestphp.com), [Larastan](https://github.com/larastan/larastan), [Rector](https://getrector.com), [Pint](https://laravel.com/docs/pint), [GrumPHP](https://github.com/phpro/grumphp) and [Laravel Boost](https://github.com/laravel/boost).

## 📄 License

Sapling is open-source software licensed under the [MIT license](LICENSE.md).
