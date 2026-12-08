## Troubleshooting

### A filter never runs

- The key is not in the input. The default key is the method name in snake_case: `countryId()` reads `country_id`.
- The method is not a filter: it is not public, is static, is a magic method, or is inherited from a parent class or a trait. Only methods written in the filter class itself count.
- The input is an array and the filter uses `#[From]` with another key: arrays use the key, so pass `['country' => 25]`, not `['country_id' => 25]`.
- The value comes from a header and the source is `Any`. `Any` never reads headers; add `#[From(Source::Header, 'X-Your-Header')]`.

### `?search=` answers 422

Laravel's `ConvertEmptyStringsToNull` middleware turns the empty string into `null`, and a `string` parameter rejects `null`. Type it `?string`; `applySearch((string) $value, ...)` then does nothing for an empty value.

### `?flag=maybe` answers 422 on a `bool` filter

Only `true/false`, `1/0`, `yes/no` and `on/off` are booleans. For a switch that only needs to be present, write a filter without parameters.

### `?ids=1,2` answers 422 on an `array` filter

Strings are never split. Send `?ids[]=1&ids[]=2`, or take a `string` and split it yourself.

### `DuplicateFilterException`

Two filters read the same key, often a filter with the same method name in two classes, or a runtime class the model already declares. Rename one key with `#[From(key: '...')]`, or remove the second registration.

### `InvalidFilterException` about the builder or parameters

Filter methods use `$this->builder` and take zero or one value parameter. Move extra parameters into separate filters, or make a private helper method that the filter calls.

### A `#[Fallback]` throws `InvalidFilterException`

The fallback value does not match the parameter type or fails its `#[Validate]` rules, or it sits on a filter without a value or with `#[Authorize]`. Fix the filter class: a fallback is code, not client input, so it never answers 422.

### Search ignores case on one database but not another

`applySearch()` uses `LIKE`, which follows the database collation: PostgreSQL compares case-sensitively. Write a custom filter with `ilike` or `lower()` where it matters.
