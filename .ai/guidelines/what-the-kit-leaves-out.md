## What the Kit Leaves Out

- There's no auth: no User model, users migration, password reset or sessions tables, and no `config/auth.php`.
- When a project needs auth, add it with a package such as Fortify, and run `php artisan config:publish auth` to bring the config back.
- The cache and jobs migrations are kept.
- `DatabaseSeeder` stays, with its `run()` method, because `db:seed` relies on it.
- Laravel's welcome page and route are kept.
