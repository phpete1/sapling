## Commands

- `composer lint`: applies Rector and Pint fixes. Run it after making changes.
- `composer test:lint`: checks Rector and Pint without changing anything.
- `composer test:types`: runs PHPStan.
- `composer test:type-coverage`: requires 100% type coverage.
- `composer test:unit`: runs Pest, requiring 100% code coverage (PCOV).
- `composer test`: runs all of the above. Run it before calling any task done.

### Memory limit

All tooling runs with a fixed 2G memory limit. Never use `-1`, so real memory leaks still fail.

- Pest: `<ini name="memory_limit" value="2G"/>` in `phpunit.xml`.
- PHPStan: `--memory-limit=2G` in the `test:types` composer script, and `memory_limit: "2G"` on the GrumPHP `phpstan` task.
- Rector: `->withMemoryLimit('2G')` in `rector.php`. This covers the composer scripts, GrumPHP and Rector's parallel workers. Don't use `php -d memory_limit=2G`, because Rector's binary sets the limit to `-1` on startup and overrides it.

### Input in Artisan commands

- Validate input with the same ruleset the matching form request uses, for example `validator($input, resolve(CreateVerseRuleset::class)->handle())`.
- After validating, build the Data class from the validated array with `XData::fromArray()` and pass it straight to the action. The command does no casting of its own.
- Single values, such as an `(int) $this->argument('id')` ID, stay as they are.

```php
$createVerse->handle(CreateVerseData::fromArray($validator->validated()));
```

### Translating Artisan commands

- `$signature` is a plain public string with just the command name, arguments and options, and no help text, for example `'verse:delete {id} {--force}'`.
- Never use `sprintf` to build a signature, or anywhere else. See the Code Style guideline.
- Translate the description and help text in the constructor, after `parent::__construct()`. Not in `configure()`, because Laravel adds the signature's arguments and options after `configure()` runs.
- Set the description with `$this->setDescription(__('...'))`.
- Set each argument's and option's help text through `$this->getDefinition()`. Symfony has no setter for an existing argument's or option's description, so replace them with described copies that keep the same names and modes as the signature:

```php
public $signature = 'verse:delete {id} {--force}';

public function __construct()
{
    parent::__construct();

    $this->setDescription((string) __('verse-journal::commands.delete.description'));

    $this->getDefinition()->setArguments([
        new InputArgument('id', InputArgument::REQUIRED, (string) __('verse-journal::commands.arguments.id')),
    ]);

    $this->getDefinition()->setOptions([
        new InputOption('force', null, InputOption::VALUE_NONE, (string) __('verse-journal::commands.delete.force')),
    ]);
}
```
