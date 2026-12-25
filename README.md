# Tracking personal data in a Laravel app with Psalm

A small Laravel 13 app that shows how [Psalm](https://psalm.dev) and its [Laravel plugin](https://github.com/psalm/psalm-plugin-laravel) report personal data (PII) that reaches a log, as `TaintedPii`.

## Run it

```bash
composer install
vendor/bin/psalm --no-cache
```

Psalm exits with an error: the findings are the point of this repository.

## What to look at

| File | Shows |
|---|---|
| `app/Models/User.php` | `$email` and `$phone` marked with `@psalm-taint-source pii` |
| `app/Services/Signup.php` | PII that reaches `Log::info()` through two methods |
| `app/Services/Sinks.php` | One method per sink: reported, not reported yet, and safe |
| `app/Services/Crm.php` | Your own sink for a third party API, `@psalm-taint-sink pii` |
| `app/Http/Requests/SignupRequest.php` | Request data marked through methods, used in `app/Services/RequestLog.php` |
| `app/Support/Pii.php` | A masking function marked with `@psalm-taint-escape pii` |

## Not reported yet

Checked with Psalm 7.51.1 and plugin 4.32.0 (the versions in `composer.lock`): `dump()`, exception messages, `Http::post()`, `Log::withContext()`, `Context::add()`, `$user->toArray()` and `$user->getAttribute('email')`. Each has a method in `Sinks.php`, so you can check whether a newer Psalm release covers it.

All data and URLs in this repository are fake.
