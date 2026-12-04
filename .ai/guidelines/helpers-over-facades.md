## Helpers Over Facades

Always use the Laravel helper when one exists. Only use a facade when there's no helper.

| Facade | Use instead |
| --- | --- |
| `App::` | `app()` / `resolve()` |
| `Auth::` | `auth()` |
| `Broadcast::` | `broadcast()` |
| `Bus::dispatch()` | `dispatch()` |
| `Cache::` | `cache()` |
| `Config::` | `config()` |
| `Context::` | `context()` |
| `Cookie::` | `cookie()` |
| `Crypt::encrypt()` / `decrypt()` | `encrypt()` / `decrypt()` |
| `Date::now()` / `today()` | `now()` / `today()` |
| `Event::dispatch()` | `event()` |
| `Exceptions::report()` | `report()` |
| `Lang::get()` | `__()` |
| `Log::` | `logger()` |
| `Redirect::` | `redirect()` / `to_route()` / `back()` |
| `Request::` | `request()` |
| `Response::` | `response()` |
| `Session::` | `session()` |
| `Str::` | `str()` |
| `URL::` | `url()` / `route()` / `asset()` |
| `Validator::make()` | `validator()` |
| `View::make()` | `view()` |

Exceptions:

- **Hashing:** always use the `Hash` facade, never `bcrypt()`, so the configured driver is respected.
- **Strings:** `str('x')` returns a `Stringable`. For a plain string, use `str()->upper('x')` or call `->toString()` at the end.
- **Calls with no helper equivalent stay as facades:** for example, `Log::channel()`.

These facades have no helper, so use them as normal: `Artisan`, `Blade`, `DB`, `File`, `Gate`, `Http`, `Mail`, `Notification`, `Password`, `Pipeline`, `Process`, `Queue`, `RateLimiter`, `Redis`, `Route`, `Schedule`, `Schema`, `Storage`, `Vite`.
