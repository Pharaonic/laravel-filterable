## Upgrade Guide

### Installing 10.x

10.0.0 is the first release of Filterable. There is nothing to upgrade from: install the package and follow [Basic Usage](#basic-usage).

### Later Laravel versions

Each Laravel version has its own line (`10.x`, `11.x`, and so on) with the same API. When your app moves to a newer Laravel version, require the matching line:

```bash
composer require pharaonic/laravel-filterable:^11.0
```

No code changes are needed between lines unless that line's upgrade guide says otherwise. On Laravel 11 and later with Boost 2, run `php artisan boost:update` to install the `filterable-development` skill.
