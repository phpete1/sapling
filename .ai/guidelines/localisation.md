## Localisation

- User-facing strings include text in views, flash messages, command output, validation messages and rule class messages.
- App-wide strings live in the root `lang/` folder.
- Module strings live in the module's own `lang` folder, for example `app/Modules/VerseJournal/lang/`. The module's service provider loads them with `loadTranslationsFrom`, and references them with the module's namespace, for example `__('verse-journal::messages.deleted')`. Removing a module removes its strings with it.
- In a non-modular app, everything goes in the root `lang/` folder.
- Exception: third-party legal or licensing text that must stay word for word, such as the ESV copyright notice, lives in config, not in lang files, for example `config('esv.copyright')`. A lang file invites translation, and the licence may forbid that. Controllers pass it to their views as a variable.
- Any string that changes with a count uses one lang key with Laravel's pluralisation syntax, for example `'{1} :book has 1 chapter|[2,*] :book has :count chapters'`, and is read with `trans_choice()`, for example `trans_choice('verse-journal::validation.chapter_exists', $count, ['book' => $book])`. `trans_choice()` fills in `:count` itself. Never use separate singular and plural keys. A test fails if any lang key ends in `_singular`, `_plural`, `_one` or `_many`.
- Group keys into files by purpose, such as `messages.php` and `commands.php`. Don't create one language file per class.
- Artisan commands take their description and their arguments' and options' help text from the lang file. The signature holds no help text and is never built with `sprintf` (which is banned everywhere, see the Code Style guideline). In the constructor, after `parent::__construct()`, set the description with `$this->setDescription(__('...'))` and each argument's and option's help text through `$this->getDefinition()`. See the Commands guideline.
