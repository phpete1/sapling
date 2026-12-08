## Commands

- `composer lint`: applies Rector and Pint fixes. Run it after making changes.
- `composer test:lint`: checks Rector and Pint without changing anything.
- `composer test:types`: runs PHPStan.
- `composer test:type-coverage`: requires 100% type coverage.
- `composer test:unit`: runs Pest, requiring 100% code coverage (PCOV).
- `composer test`: runs all of the above. Run it before calling any task done.

### Translating Artisan commands

- `$signature` is a plain public string with just the command name, arguments and options, and no help text, for example `'verse:delete {id} {--force}'`.
- Never use `sprintf` to build a signature.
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
