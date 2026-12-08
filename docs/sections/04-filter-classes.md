## Filter Classes

### What counts as a filter

Every method that is all of these is a filter:

- `public` and not `static`;
- written in the filter class itself, not inherited from a parent class or copied from a trait;
- not a magic method (`__construct`, `__invoke`, …).

Everything else is ignored, so keep helpers `protected` or `private`:

```php title="app/Filters/BranchFilter.php"
final class BranchFilter extends BaseFilter
{
    public function search(string $value): void // a filter
    {
        $this->applySearch($this->normalize($value), ['name']);
    }

    protected function normalize(string $value): string // a helper, never a filter
    {
        return mb_strtolower(trim($value));
    }
}
```

:::warning Inherited methods are not filters
A filter class that extends another concrete filter class does not expose the parent's filters. To combine classes, list them both in `#[UseFilters]` instead.
:::

### Method signatures

A filter takes no parameter or one value parameter:

```php
public function parents(): void            // runs whenever ?parents is present
public function cityId(int $value): void   // runs with the cast value of ?city_id
```

The builder is never a parameter: use `$this->builder`. A method with two or more parameters, a `Builder` parameter, or an unsupported type throws `InvalidFilterException` (see [Errors](#errors)). The return type is up to you.

### Input keys

A filter reads `Str::snake()` of its method name:

| Method | Key |
| --- | --- |
| `status()` | `status` |
| `cityId()` | `city_id` |
| `createdFrom()` | `created_from` |

Use `#[From]` to read another key or source; see [Input Sources](#input-sources).

### Presence filters

A method without parameters runs when its key exists, whatever the value: `?parents`, `?parents=1` and `?parents=0` all run it.

### Dependency injection

Filter classes are built by Laravel's container on every `filter()` call, so the constructor can take services:

```php title="app/Filters/BranchFilter.php"
final class BranchFilter extends BaseFilter
{
    public function __construct(private readonly BranchScopes $scopes) {}

    public function region(string $value): void
    {
        $this->scopes->forRegion($this->builder, $value);
    }
}
```

:::warning Do not bind filter classes as singletons
Each `filter()` call binds its own query to the filter instance. A singleton binding would share one instance, and its builder, between queries.
:::

### Unknown and duplicate keys

Input keys without a filter are ignored. Two active filters reading the same key throw `DuplicateFilterException`, even when the key is absent from the input; give one of them another key with `#[From]`.
