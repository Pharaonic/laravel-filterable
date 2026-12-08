## Installation

Install the package with Composer. The service provider registers itself, and there is no configuration file or migration.

### Requirements

- PHP 8.3, 8.4, 8.5 or 8.6
- Laravel 13

### Composer Installation

```bash title="Terminal" no-line-numbers
composer require pharaonic/laravel-filterable
```

### Publish Translations

Error messages ship in English and Arabic under the `filterable` translation namespace. Publish them only when you want to change the wording:

```bash title="Terminal" no-line-numbers
php artisan vendor:publish --tag=filterable-translations
```

The files land in `lang/vendor/filterable`, or `resources/lang/vendor/filterable` when your application still uses `resources/lang`.

:::success Installation Complete
You're all set! Write a filter class and add the `Filterable` trait to a model.
:::
