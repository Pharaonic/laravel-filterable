## Types and Enums

The value parameter's type decides how the raw input is cast before the method runs.

| Type | Accepts | Rejects |
| --- | --- | --- |
| no type or `mixed` | anything, unchanged | nothing |
| `string` | strings, numbers, booleans (`"1"` / `"0"`) | arrays, objects |
| `int` | integers, integer strings such as `"5"`, `"-5"`, `"+5"` | `"1.5"`, `"abc"`, `""`, floats, booleans, values beyond `PHP_INT_MAX` |
| `float` | floats, integers, numeric strings such as `"2.5"` or `"1e3"` | `"abc"`, arrays |
| `bool` | `true`, `1`, `"1"`, `"true"`, `"yes"`, `"on"` and `false`, `0`, `"0"`, `"false"`, `"no"`, `"off"` (case-insensitive) | anything else, such as `"maybe"` or `2` |
| `array` | arrays (`?ids[]=1&ids[]=2`) | strings: `"1,2"` is not split |
| a backed enum | its backing values, cast to the backing type first | values without a case |

### Nullable types

`null` reaches the method only when the type allows it (`?int`, `?string`, an untyped parameter). Otherwise it throws `InvalidFilterValueException`.

```php
public function parentId(?int $value): void
{
    $this->builder->where('parent_id', $value); // null: WHERE parent_id IS NULL
}
```

:::warning Empty strings become null in Laravel requests
Laravel's `ConvertEmptyStringsToNull` middleware turns `?search=` into `null`. A `string` filter then answers 422; type it `?string` and return early when an empty value should mean "no filter".
:::

### Backed enums

Type-hint a backed enum and the method receives the case:

```php title="app/Enums/BranchStatus.php"
enum BranchStatus: int
{
    case Inactive = 0;
    case Active = 1;
}
```

```php title="app/Filters/BranchFilter.php"
public function status(BranchStatus $value): void
{
    $this->builder->where('status', $value->value);
}
```

`?status=1` passes `BranchStatus::Active`: the string `"1"` is cast to the `int` backing type first. `?status=7` answers 422 with `The [status] filter expects one of 0, 1; string given.` An array input may also hold the case itself: `filter(['status' => BranchStatus::Active])`.

Union types, pure (non-backed) enums and other classes are not supported and throw `InvalidFilterException` when the filter class is read.
