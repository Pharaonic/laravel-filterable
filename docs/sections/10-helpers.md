## Helpers

`BaseFilter` gives every filter class five protected helpers. Each changes `$this->builder`. You can add your own with [macros and mixins](#helpers).

### `applySearch()`

```php
public function search(?string $value): void
{
    $this->applySearch((string) $value, ['name', 'code', 'email']);
}
```

Matches the value against any of the columns with `LIKE '%value%'`, grouped in one `where (... or ...)` so it combines safely with other filters. A blank value (after `trim`) or an empty column list does nothing.

- The value is a binding, never raw SQL. `%` and `_` in it keep their `LIKE` meaning, so `?search=%` matches every row.
- Case sensitivity follows the database: case-insensitive on MySQL with the default collations and on SQLite for ASCII, case-sensitive on PostgreSQL. Write your own `where` (for example with `ilike`) when you need another behavior.
- Columns come from your code, never from the request.

### `applySort()`

```php
public function sort(string $value): void
{
    $this->applySort($value, [
        'name',
        'created_at',
        'country' => 'country_id',
    ]);
}
```

`?sort=-created_at,name` orders by `created_at desc`, then `name asc`.

- A leading `-` sorts descending.
- An entry `alias => column` lets the request use `country` while the query orders by `country_id`.
- Names that are not allowed are ignored, so request input never becomes a column name.
- Each name sorts once: `?sort=name,-name` orders by `name asc` only.

### `applyDateFrom()` and `applyDateTo()`

```php
#[Validate('date')]
public function createdFrom(string $value): void
{
    $this->applyDateFrom('created_at', $value); // whereDate(created_at, '>=', value)
}

#[Validate('date')]
public function createdTo(string $value): void
{
    $this->applyDateTo('created_at', $value); // whereDate(created_at, '<=', value)
}
```

Both bounds include the given day. Validate the value with `#[Validate('date')]`: the helpers pass it to `whereDate()` as it is, and each database compares dates in its own way.

### `applyDateRange()`

```php
#[Validate(['array:from,to', 'from' => 'nullable|string|date', 'to' => 'nullable|string|date'])]
public function created(array $value): void
{
    $this->applyDateRange('created_at', $value['from'] ?? null, $value['to'] ?? null);
}
```

`?created[from]=2026-01-01&created[to]=2026-03-31` keeps rows created in that period, both days included. A `null` or blank bound is ignored, so `?created[from]=2026-01-01` leaves the end open. The [named rules](#validation) make sure each bound is a date string before it reaches the helper.

### Your own helpers: macros and mixins

`BaseFilter` is macroable, so an application can add helpers that every filter class can call. Register them once, in a service provider's `boot()`:

```php title="app/Providers/AppServiceProvider.php"
use Pharaonic\Laravel\Filterable\BaseFilter;

public function boot(): void
{
    BaseFilter::macro('applyEnum', function (string $column, \BackedEnum $value): void {
        $this->builder->where($column, $value->value);
    });

    BaseFilter::mixin(new \App\Filters\Mixins\TenantHelpers);
}
```

```php title="app/Filters/Mixins/TenantHelpers.php"
namespace App\Filters\Mixins;

use Closure;

class TenantHelpers
{
    public function applyTenant(): Closure
    {
        return function (int $tenantId): void {
            $this->builder->where('tenant_id', $tenantId);
        };
    }
}
```

```php title="app/Filters/BranchFilter.php"
public function status(BranchStatus $value): void
{
    $this->applyEnum('status', $value);
}
```

- A macro runs bound to the filter, so `$this->builder` is the query being filtered.
- A mixin adds every public and protected method of the object; each returns the closure to register. `BaseFilter::mixin($mixin, false)` keeps macros that already exist.
- Macros are helpers, never filters: only methods written in the filter class read input.
- Macros are shared by all filter classes, whichever class registers them; register them on `BaseFilter`. A method in the class wins over a macro with the same name.
- Register macros at boot, not per request: they are static and stay for the life of the process, Octane workers included.
