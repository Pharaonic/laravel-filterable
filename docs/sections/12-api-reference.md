## API Reference

### `Filterable` trait

`Pharaonic\Laravel\Filterable\Concerns\Filterable`

| Method | Description |
| --- | --- |
| `filter(Request\|array\|null $input = null, array $filters = []): Builder` | Local scope. Runs the model's `#[UseFilters]` classes, then `$filters`, against the input (`null` is the current request). |

### Attributes

All under `Pharaonic\Laravel\Filterable\Attributes`.

| Attribute | Target | Arguments |
| --- | --- | --- |
| `#[UseFilters(...)]` | model class | `string ...$filters`: filter class names, in run order |
| `#[From]` | filter method | `Source $source = Source::Any`, `?string $key = null` (default: the method name in snake_case) |
| `#[Validate]` | filter method | `string\|array $rules`: Laravel validation rules; named entries hold child-key rules |
| `#[Authorize]` | filter method | `string $ability`, `array $arguments = []`: extra Gate arguments |
| `#[Fallback]` | filter method | `mixed $value`: the value used when the key is missing |

### `Source` enum

`Pharaonic\Laravel\Filterable\Enums\Source`, a string-backed enum that uses Pharaonic Smart Enum.

| Case | Value | Reads |
| --- | --- | --- |
| `Any` | `any` | query, then body, then route |
| `Query` | `query` | query string |
| `Body` | `body` | JSON or form body |
| `Route` | `route` | route parameters (bound models as their route key) |
| `Header` | `header` | request headers |

### `BaseFilter`

`Pharaonic\Laravel\Filterable\BaseFilter`, the abstract parent of every filter class.

| Member | Description |
| --- | --- |
| `protected Builder $builder` | The query being filtered. |
| `applySearch(string $value, array $columns): void` | `LIKE '%value%'` on any of the columns; blank values do nothing. |
| `applySort(string $value, array $allowed): void` | Comma-separated sort, `-` for descending, allowed names or `alias => column`. |
| `applyDateFrom(string $column, string $value): void` | `whereDate(column, '>=', value)`. |
| `applyDateTo(string $column, string $value): void` | `whereDate(column, '<=', value)`. |
| `applyDateRange(string $column, ?string $from, ?string $to): void` | Both bounds, included; a null or blank bound is ignored. |

| `static macro(string $name, object\|callable $macro): void` | Adds a helper to every filter class; closures are bound to the filter. |
| `static mixin(object $mixin, bool $replace = true): void` | Adds each public and protected method of `$mixin` as a macro. |
| `static hasMacro(string $name): bool` | Whether the macro exists. |
| `static flushMacros(): void` | Removes every macro, for tests. |

`setBuilder()` is public for the package only; do not call it.

### Exceptions

All under `Pharaonic\Laravel\Filterable\Exceptions`.

| Class | Parent | Members |
| --- | --- | --- |
| `InvalidFilterException` | `LogicException` | `static make(string $key, array $replace = [])` |
| `DuplicateFilterException` | `InvalidFilterException` | — |
| `InvalidFilterValueException` | `Symfony\Component\HttpKernel\Exception\HttpException` | `getStatusCode()` (422), `context(): array` |

### Service provider

`Pharaonic\Laravel\Filterable\FilterableServiceProvider` is registered by package discovery. It loads the `filterable` translations and publishes them with the tags `pharaonic`, `laravel-filterable`, `pharaonic-translations` and `filterable-translations`.

Classes under `Actions`, `Support` and `Data` are internal and may change in any release.
