## Config

- Give every `env()` call in a config file a sensible non-null default when a missing `.env` entry should fall back to a value. For example, a service's base URL defaults to its real URL:

```php
'url' => env('ESV_URL', 'https://api.esv.org/v3'),
```

- Secrets such as API keys default to `null`. Never put a real secret in a default.
- You don't need to specify `null` as a default, because `env()` returns `null` itself when no default is given:

```php
'key' => env('ESV_KEY'),
```
