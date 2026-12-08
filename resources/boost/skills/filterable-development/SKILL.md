---
name: filterable-development
description: Writes and uses Pharaonic Laravel Filterable filter classes (BaseFilter, #[UseFilters], #[From], #[Validate], #[Authorize], #[Fallback], Source, the filter() scope and the sort, search and date helpers). Use when adding request filtering to an Eloquent model or changing a filter class.
---

# Laravel Filterable Development

## When to use this skill

Use this skill when an Eloquent model needs filtering from request or array input, or when a filter class of `pharaonic/laravel-filterable` is added or changed.

## Setup

```bash
composer require pharaonic/laravel-filterable
```

The service provider is auto-discovered. There is no configuration, migration or facade.

## Model

Add the `Filterable` trait and list the filter classes with `#[UseFilters]`. Classes run in the listed order. A model without `#[UseFilters]` uses the nearest declaration of a parent model, or none.

```php
use Illuminate\Database\Eloquent\Model;
use Pharaonic\Laravel\Filterable\Attributes\UseFilters;
use Pharaonic\Laravel\Filterable\Concerns\Filterable;

#[UseFilters(BranchFilter::class, LocationFilter::class)]
class Branch extends Model
{
    use Filterable;
}
```

## The filter() scope

`filter(Request|array|null $input = null, array $filters = [])`:

- `null` reads the current request; a `Request` reads that request; an array is read by key, ignoring `#[From]` sources.
- The second argument adds filter classes for this call only, after the model's.
- It returns the same builder, so chain `where()`, `with()`, `paginate()` before or after it.

```php
Branch::query()->where('company_id', $companyId)->filter()->with('city')->paginate();
Branch::filter(['status' => 1, 'city_id' => 5])->get();
Branch::query()->filter(null, [AdminBranchFilter::class])->get();
```

Keys with no filter (`page`, `per_page`, `utm_source`) are ignored.

## Filter classes

Extend `BaseFilter` and change the query through `$this->builder`. Constructor injection works: filters are built by the container.

- Every public, non-static method written in the class is a filter. Protected and private methods, static methods, magic methods, methods inherited from a parent class and methods from traits are never filters.
- The input key is `Str::snake()` of the method name: `countryId()` reads `country_id`.
- No parameter: a presence filter, run whenever the key exists (`?parents`, `?parents=0`).
- One parameter: the value, cast to its type. `string`, `int` (integer strings only), `float` (numeric strings), `bool` (`1/0`, `true/false`, `yes/no`, `on/off`), `array` (arrays only; `"1,2"` is not split), `mixed` or no type (raw value), a backed enum (hydrated from its backing value), or their nullable forms. Null reaches the method only when the type allows it.
- More than one parameter, a `Builder` parameter, union types and other classes throw `InvalidFilterException`.

```php
use Pharaonic\Laravel\Filterable\BaseFilter;

final class BranchFilter extends BaseFilter
{
    /** @param array<int> $value */
    public function ids(array $value): void
    {
        $this->builder->whereIn('id', $value);
    }

    public function status(BranchStatus $value): void
    {
        $this->builder->where('status', $value->value);
    }

    public function parents(): void
    {
        $this->builder->whereNull('parent_id');
    }

    protected function normalize(string $value): string // a helper, never a filter
    {
        return trim($value);
    }
}
```

## Attributes

- `#[From(Source $source = Source::Any, ?string $key = null)]`: `Source::Query`, `Source::Body` (JSON or form body, never the query string), `Source::Route` (a bound model arrives as its route key), `Source::Header`, or `Source::Any` (query, then body, then route; never headers). `$key` replaces the snake_case key. Read a header only with an explicit `#[From(Source::Header, 'X-Tenant-ID')]`.
- `#[Validate(string|array $rules)]`: Laravel rules for the cast value (the backing value for an enum). Failure throws `ValidationException` keyed by the input key. In an array of rules, named entries hold the rules of the value's child keys: `['array:from,to', 'from' => 'nullable|string|date']` (errors under `created.from`).
- `#[Authorize(string $ability, array $arguments = [])]`: a Gate check; denial throws `AuthorizationException` (403). Validation runs first.
- `#[Fallback(mixed $value)]`: the value the filter runs with when its key is missing (not when it is present with `null`). It is cast and validated like input; a fallback that fails either throws `InvalidFilterException`. Only on filters that take a value, and never with `#[Authorize]` (both throw `InvalidFilterException`). Enum cases are allowed: `#[Fallback(BranchStatus::Active)]`.

Validation and authorization run only when the key is present; validation also runs for a fallback.

```php
#[Fallback('-created_at')]
public function sort(string $value): void
{
    $this->applySort($value, ['name', 'created_at']);
}
```

```php
#[From(Source::Query, 'country')]
#[Authorize('branches.filter.country', [Branch::class])]
public function countryId(int $value): void
{
    $this->builder->where('country_id', $value);
}
```

## Helpers on BaseFilter

- `applySearch(string $value, array $columns)`: `(col1 LIKE %v% OR col2 LIKE %v%)`; nothing for a blank value or no columns. `%` and `_` in the value stay LIKE wildcards; LIKE is case-sensitive on PostgreSQL.
- `applySort(string $value, array $allowed)`: `"-created_at,name"`; `-` sorts descending; `['name', 'registered_at' => 'created_at']` allows names and aliases; other names are ignored and each name sorts once.
- `applyDateFrom(string $column, string $value)` and `applyDateTo(...)`: `whereDate` `>=` and `<=`. Add `#[Validate('date')]`.
- `applyDateRange(string $column, ?string $from, ?string $to)`: both bounds included; a null or blank bound is ignored. Read the bounds from an array value and validate them with named rules:

```php
#[Validate(['array:from,to', 'from' => 'nullable|string|date', 'to' => 'nullable|string|date'])]
public function created(array $value): void // ?created[from]=2026-01-01&created[to]=2026-03-31
{
    $this->applyDateRange('created_at', $value['from'] ?? null, $value['to'] ?? null);
}
```

### Macros and mixins

`BaseFilter` uses Laravel's `Macroable`. Register helpers once in a service provider's `boot()`; closures are bound to the filter, so they use `$this->builder`:

```php
BaseFilter::macro('applyTenant', function (int $tenantId): void {
    $this->builder->where('tenant_id', $tenantId);
});

BaseFilter::mixin(new TenantHelpers); // public and protected methods returning closures
```

Macros are shared by every filter class and are never filters: only methods written in the filter class read input. Call `BaseFilter::flushMacros()` after tests that register macros.

## Pitfalls

- Two active filters reading the same key throw `DuplicateFilterException`, even when the key is absent; rename one with `#[From]`.
- A value that cannot be cast throws `InvalidFilterValueException`, rendered as a 422 response such as `The [status] filter expects one of 0, 1; string given.`; `context()` holds the filter method and the value.
- Laravel's `ConvertEmptyStringsToNull` middleware turns `?search=` into null: type the parameter `?string` when an empty value is allowed.
- Never build column names from the value; keep allow-lists in the filter class.
- Do not bind filter classes as singletons: each `filter()` call binds its own builder to the instance.

## Testing

Test with arrays or requests:

```php
expect(Branch::filter(['status' => 1])->pluck('id')->all())->toBe([1, 2]);

$this->getJson('/branches?status=9')->assertStatus(422);
```
