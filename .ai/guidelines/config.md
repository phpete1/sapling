## Config

- Every `env()` call in a config file has a sensible default, so a missing `.env` entry falls back instead of erroring. For example, a service's base URL defaults to its real URL:

```php
'url' => env('ESV_URL', 'https://api.esv.org/v3'),
```

- Secrets such as API keys are the exception: default them to `null`, and never put a real secret in a default.

```php
'key' => env('ESV_KEY', null),
```

- List every env key used in config in `.env.example`.
