## AI Ready

Filterable ships instructions for AI coding agents through [Laravel Boost](https://github.com/laravel/boost), so an agent working in your app writes filter classes the way this package expects.

### Install

```bash
composer require laravel/boost --dev
php artisan boost:install
```

Boost finds the package in your `composer.json` and installs its files with the ones of your other packages. Run `php artisan boost:update` after updating Filterable to refresh them.

### What the agent gets

| File | Installed by | Covers |
| --- | --- | --- |
| `resources/boost/guidelines/core.blade.php` | Boost 1.3 or later (Laravel 10.49 or later) | The model attribute and trait, the filter method shape, input sources, casting, validation, authorization and the helpers, with the rules an agent must not break: `$this->builder` instead of a builder parameter, at most one value parameter, unique keys |
| `resources/boost/skills/filterable-development/SKILL.md` | Boost 2 (Laravel 11 or later) | A step-by-step skill for adding or changing filters: discovery rules, every supported type, sources and header collisions, errors and their status codes, testing with array input |

On Laravel 10, Boost installs the guideline only; the skill reaches your agent once the app runs Laravel 11 with Boost 2.

Neither file runs in your application: Boost reads them only while installing.
