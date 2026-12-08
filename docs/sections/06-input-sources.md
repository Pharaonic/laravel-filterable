## Input Sources

### Where a filter reads from

With a request as input, a filter reads from its source:

| `Source` case | Reads |
| --- | --- |
| `Source::Any` (default) | the query string, then the body, then the route parameters: the first that has the key wins |
| `Source::Query` | the query string only |
| `Source::Body` | the JSON payload or the form body, never the query string |
| `Source::Route` | the route parameters only |
| `Source::Header` | the request headers only (case-insensitive) |

`Source::Any` never reads headers: browsers and proxies send headers such as `Priority`, `Date` or `User-Agent`, which would otherwise reach filters named `priority`, `date` or `user_agent`. Read a header only with an explicit `Source::Header`.

A route parameter bound to a model reaches the filter as the model's route key, so a `{branch}` parameter gives `branch(int $value)` the id.

### `#[From]`

`#[From]` sets the source, the key, or both:

```php title="app/Filters/BranchFilter.php"
use Pharaonic\Laravel\Filterable\Attributes\From;
use Pharaonic\Laravel\Filterable\Enums\Source;

#[From(Source::Query)]
public function status(string $value): void {}             // ?status=...

#[From(Source::Body)]
public function advanced(array $value): void {}             // {"advanced": {...}}

#[From(Source::Query, 'country')]
public function countryId(int $value): void {}             // ?country=25

#[From(Source::Header, 'X-Tenant-ID')]
public function tenantId(int $value): void {}               // X-Tenant-ID: 5

#[From(key: 'q')]
public function search(string $value): void {}              // ?q=..., any source
```

### Arrays ignore sources

An array input is read by key only, whatever the source, so header and route filters stay easy to call and test:

```php
Branch::query()->filter(['X-Tenant-ID' => 5, 'country' => 25])->get();
```

### Present is not truthy

A key is present when it exists, whatever its value: `0`, `"0"`, `false`, `"false"`, `""` and an explicit `null` all count. Only a missing key skips the filter, unless it has a fallback.

### When the key is missing: `#[Fallback]`

`#[Fallback]` gives a filter the value it runs with when its key is missing, such as a default sort:

```php title="app/Filters/BranchFilter.php"
use App\Enums\BranchStatus;
use Pharaonic\Laravel\Filterable\Attributes\Fallback;

#[Fallback('-created_at')]
public function sort(string $value): void
{
    $this->applySort($value, ['name', 'created_at']);
}

#[Fallback(BranchStatus::Active)]
public function status(BranchStatus $value): void
{
    $this->builder->where('status', $value->value);
}
```

`GET /branches` sorts by `created_at desc` and keeps active branches; `GET /branches?sort=name&status=0` uses the request instead.

- The fallback is used only when the key is missing from the filter's source, never to replace a present value, `null` included.
- It is cast and validated like input. A fallback that does not match the type or fails `#[Validate]` is a mistake in the filter class, so it throws `InvalidFilterException`, not a 422.
- Only filters that take a value can have one: a filter without parameters would simply always run.
- It cannot be combined with `#[Authorize]`: the fallback runs on requests that send nothing, so every user without the ability would get 403. Both cases throw `InvalidFilterException`.
- The value must be a constant expression: a string, number, boolean, `null`, array or enum case.
