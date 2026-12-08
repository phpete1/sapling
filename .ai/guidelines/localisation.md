## Localisation

- User-facing strings include text in views, flash messages, command output, validation messages and rule class messages.
- App-wide strings live in the root `lang/` folder.
- Module strings live in the module's own `lang` folder, for example `app/Modules/VerseJournal/lang/`. The module's service provider loads them with `loadTranslationsFrom`, and references them with the module's namespace, for example `__('verse-journal::messages.deleted')`. Removing a module removes its strings with it.
- In a non-modular app, everything goes in the root `lang/` folder.
- Group keys into files by purpose, such as `messages.php` and `commands.php`. Don't create one language file per class.
