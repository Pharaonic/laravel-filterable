# Changelog

All notable changes to this project are documented here.

## 13.0.0 - 2026-12-08

### Compatibility

- Laravel 13.0+ on PHP 8.3, 8.4, 8.5 or 8.6.
- The same API and behavior as 12.0.0.
- Laravel Boost 2 installs the package guideline and the `filterable-development` skill.

## 12.0.0 - 2026-12-08

### Compatibility

- Laravel 12.0+ on PHP 8.2, 8.3, 8.4 or 8.5.
- The same API and behavior as 11.0.0.
- Laravel Boost 1.3 or later installs the package guideline; Boost 2 also installs the `filterable-development` skill.

## 11.0.0 - 2026-12-08

### Compatibility

- Laravel 11.0+ on PHP 8.2, 8.3 or 8.4.
- The same API and behavior as 10.0.0.
- Laravel Boost 1.3 or later installs the package guideline; Boost 2 also installs the `filterable-development` skill.

## 10.0.0 - 2026-12-08

### Added

- Initial release, for Laravel 10 on PHP 8.1 to 8.3.
- `Filterable` trait with the `filter($input = null, array $filters = [])` scope, reading the current request, a given request, or an array.
- `BaseFilter`: every public method written in a filter class is a filter that changes the query through `$this->builder`.
- `#[UseFilters]` to declare a model's filter classes; extra filter classes per call through the second `filter()` argument.
- `#[From]` with the `Source` enum and custom input keys. `Source::Any`, the default, reads the query string, then the body, then route parameters (bound models as their route key); headers are read only through `Source::Header`.
- Value casting to `string`, `int`, `float`, `bool` and `array`, nullable types, and backed enum hydration.
- `#[Validate]` with Laravel validation, including named rules for the child keys of array values, and `#[Authorize]` with the Gate, checked only for present keys.
- `#[Fallback]`: the value a filter runs with when its key is missing, cast and validated like input.
- `applySearch()`, `applySort()`, `applyDateFrom()`, `applyDateTo()` and `applyDateRange()` helpers. `BaseFilter` is macroable: `BaseFilter::macro()` and `BaseFilter::mixin()` add helpers to every filter class.
- `DuplicateFilterException`, `InvalidFilterException` and `InvalidFilterValueException`, with English and Arabic messages. `InvalidFilterValueException` renders as a 422 response whose message names only the input key and the types; `context()` holds the filter method and the value.
- Laravel Boost guideline, installed by Boost 1.3+ on Laravel 10.49+. The `filterable-development` skill ships for Boost 2, which needs Laravel 11 or later.
