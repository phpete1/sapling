## Integrations

An integration is a class that calls one endpoint of an external API.

### Structure and naming

- Location: `app/Integrations/{Service}/`, for example `app/Integrations/Esv/`. The service is the resource, as with actions and queries.
- In a modular app, each API integration is its own module, named after the service, for example `app/Modules/Esv/Integrations/` in the `Modules\Esv\Integrations` namespace. It's never part of the module that uses it. Other modules import its integration classes directly.
- One class per endpoint.
- Naming: verb, then service, then resource, then `Integration`, for example `FetchEsvPassageIntegration`. The class name matches the file name.
- One public method, `handle()`.

### Base class

- Each service has one abstract base class, named after the service, then `Integration`, for example `EsvIntegration`. It sits next to the endpoint classes.
- The base class sets up the HTTP client in a protected `client()` method: base URL, API key, timeout and retries.
- The base class is `abstract readonly`. Concrete integration classes are `final readonly` and extend their service's base class. PHP requires a `readonly` class and its parent to match, so they must both be `readonly`. See the General guideline.
- The protected `client()` method is allowed because the base class is abstract. Abstract classes are the one exception to the no-`protected` rule (see the General guideline). They're also ignored by the strict arch preset, which bans abstract classes and requires `final`. See the Architecture Tests guideline.

```php
abstract readonly class EsvIntegration
{
    protected function client(): PendingRequest
    {
        if (blank(config('esv.key'))) {
            throw new RuntimeException('The ESV API key is not set. Set ESV_KEY in .env.');
        }

        return Http::baseUrl(config()->string('esv.url'))
            ->withToken(config()->string('esv.key'), 'Token')
            ->timeout(config()->integer('esv.timeout'))
            ->retry(config()->integer('esv.retries'));
    }
}
```

### Config

- Each service has its own config file, named after it, for example `config/esv.php`. Never use `config/services.php`.
- Keys and URLs come from `.env`, with defaults that follow the Config guideline. Add them to `.env.example` too, without real secret values.
- Timeout and retries are set in the service's config file, not in `.env`. The base class reads them from there.

```php
return [
    'url' => env('ESV_URL', 'https://api.esv.org/v3'),
    'key' => env('ESV_KEY'),
    'timeout' => 10,
    'retries' => 3,
];
```

### Behaviour

- Return the raw response data, for example `->json()`. No DTOs.
- Call `->throw()` on the response, so an HTTP failure raises Laravel's `RequestException`.
- Integrations check their own required config, such as API keys, and throw an exception if it's missing. Put the check in the base class's `client()` method, so every endpoint class gets it. Never return empty data or skip the call instead.
- Actions never check integration config themselves. An action calls the integration and lets its exception stop the operation, so nothing is saved without the data the integration was meant to provide. Call the integration before any database write.
- Leave everything else, such as empty results or custom exceptions, to the developer. Don't add handling for it unless asked.

```php
final readonly class FetchEsvPassageIntegration extends EsvIntegration
{
    /**
     * @return array<array-key, mixed>
     */
    public function handle(string $reference): array
    {
        /** @var array<array-key, mixed> */
        return $this->client()
            ->get('passage/text/', ['q' => $reference])
            ->throw()
            ->json();
    }
}
```

### Using the Http facade

- Only integration classes may use the `Http` facade. Everything else calls an integration. An arch test enforces this.

### Testing

- `Http::preventStrayRequests()` is on for every test in `tests/Pest.php`, so no test can reach a real API. Never turn it off.
- Test each integration with `Http::fake()`. Set the config values the base class reads in the test, and check both the returned data and the request that was sent.
- Cover the failure path: fake an error status and expect `RequestException`.
- Cover missing config: unset each required value, such as the API key, and expect the exception, with no request sent.

```php
it('returns the raw response data', function (): void {
    config(['esv.url' => 'https://api.esv.org/v3', 'esv.key' => 'secret']);
    Http::fake(['api.esv.org/*' => Http::response(['passages' => ['For God so loved']])]);

    expect(resolve(FetchEsvPassageIntegration::class)->handle('John 3:16'))
        ->toBe(['passages' => ['For God so loved']]);

    Http::assertSent(fn (Request $request): bool => $request->hasHeader('Authorization', 'Token secret'));
});
```
