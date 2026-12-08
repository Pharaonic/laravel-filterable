## Validation

`#[Validate]` takes Laravel validation rules, as a string or an array:

```php title="app/Filters/BranchFilter.php"
use Pharaonic\Laravel\Filterable\Attributes\Validate;

#[Validate('date')]
public function createdFrom(string $value): void
{
    $this->applyDateFrom('created_at', $value);
}

#[Validate(['string', 'in:active,inactive'])]
public function state(string $value): void
{
    $this->builder->where('state', $value);
}
```

- Rules run when the filter's key is present, and for its [fallback](#input-sources).
- They run on the cast value; for a backed enum, on its backing value (`1`, not the case).
- The field name in errors is the input key, so `?created_from=nope` answers 422 with an error under `created_from`.
- A failure throws Laravel's own `Illuminate\Validation\ValidationException`; the filter does not run.
- Validation runs after casting and before authorization.

### Rules for array values

In an array of rules, named entries hold the rules of the value's child keys:

```php title="app/Filters/BranchFilter.php"
#[Validate(['array:from,to', 'from' => 'nullable|string|date', 'to' => 'nullable|string|date'])]
public function created(array $value): void
{
    $this->applyDateRange('created_at', $value['from'] ?? null, $value['to'] ?? null);
}
```

`?created[from]=nope` answers 422 with an error under `created.from`. Unnamed entries (`array:from,to`) apply to the value itself. Add `string` when the method passes a child value to a `string` parameter: a JSON body can send numbers.

Presence filters have no value, so `#[Validate]` does not apply to them.
