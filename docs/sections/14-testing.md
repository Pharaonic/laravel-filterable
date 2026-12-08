## Testing

### Test filters with an array

An array is read by key only, so a test needs no request, route or headers:

```php title="tests/Feature/BranchFilterTest.php"
use App\Models\Branch;

it('filters branches by country', function () {
    Branch::factory()->create(['country_id' => 10]);
    Branch::factory()->create(['country_id' => 20]);

    expect(Branch::query()->filter(['country_id' => 10])->count())->toBe(1);
});

it('reads a header filter from an array', function () {
    Branch::factory()->create(['tenant_id' => 5]);
    Branch::factory()->create(['tenant_id' => 6]);

    expect(Branch::query()->filter(['X-Tenant-ID' => 5])->count())->toBe(1);
});
```

### Test the HTTP behavior

Use a request when the source matters, or to check the 422 and 403 responses:

```php title="tests/Feature/BranchIndexTest.php"
// Route::get('/branches', fn (Request $request) => Branch::query()->filter($request)->get());

it('rejects a value of the wrong type', function () {
    $this->getJson('/branches?country_id=abc')
        ->assertStatus(422)
        ->assertJson(['message' => 'The [country_id] filter expects int; string given.']);
});

it('reads the tenant from the header only', function () {
    $this->getJson('/branches', ['X-Tenant-ID' => '5'])->assertOk();
});
```

### Test setup errors

```php
use App\Filters\BranchFilter;
use App\Models\Branch;
use Pharaonic\Laravel\Filterable\Exceptions\DuplicateFilterException;

// Branch already declares #[UseFilters(BranchFilter::class, ...)].

it('rejects a class registered twice', function () {
    Branch::query()->filter([], [BranchFilter::class]);
})->throws(DuplicateFilterException::class);
```

Pass every runtime class explicitly in tests that exercise them; the model's own classes always run first.

### Macros in tests

Macros are static. A test that registers its own should remove them afterwards:

```php
afterEach(fn () => \Pharaonic\Laravel\Filterable\BaseFilter::flushMacros());
```

This also removes the macros your service providers registered; they come back with the next test's fresh application only if they are registered in `boot()`.
