## Commands

- `composer lint`: applies Rector and Pint fixes. Run it after making changes.
- `composer test:lint`: checks Rector and Pint without changing anything.
- `composer test:types`: runs PHPStan.
- `composer test:type-coverage`: requires 100% type coverage.
- `composer test:unit`: runs Pest, requiring 100% code coverage (PCOV).
- `composer test`: runs all of the above. Run it before calling any task done.
