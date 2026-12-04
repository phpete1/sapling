## Pre-commit

- GrumPHP runs on commit: full PHPStan, Rector on committed files, and Pint in check mode on dirty files.
- Pint and Rector only report problems on commit, so run `composer lint` before committing.
- Tests don't run on commit. They run in CI.
