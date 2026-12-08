## Multiple and Runtime Filters

### Several classes on one model

List as many classes as you need. They run in the listed order, each in method order, and all of them change the same query.

```php title="app/Models/Branch.php"
#[UseFilters(
    BranchFilter::class,
    LocationFilter::class,
    CommonDateFilter::class,
)]
class Branch extends Model
{
    use Filterable;
}
```

A filter class that only uses generic columns, such as `CommonDateFilter`, can be shared by several models.

A model without `#[UseFilters]` uses the declaration of its nearest parent model, so `class HeadOffice extends Branch` filters like `Branch`. A model with no declaration anywhere has no filters, and `filter()` leaves its query unchanged unless runtime classes are passed.

### Runtime filters

The second argument of `filter()` adds classes for this call only. They run after the model's classes.

```php title="app/Http/Controllers/Admin/BranchController.php"
use App\Filters\AdminBranchFilter;

Branch::query()
    ->filter($request, [AdminBranchFilter::class])
    ->paginate();

Branch::query()->filter(null, [AdminBranchFilter::class]); // the current request
Branch::query()->filter(['inactive' => true], [AdminBranchFilter::class]);
```

The first argument is always the input and the second always the classes, so `filter(AdminBranchFilter::class)` is not a valid call.

### Errors when registering

| Situation | Exception |
| --- | --- |
| A class that does not exist | `InvalidFilterException` |
| A class that does not extend `BaseFilter`, or an abstract one | `InvalidFilterException` |
| The same class twice (declared and runtime included) | `DuplicateFilterException` |
| Two filters reading the same key | `DuplicateFilterException` |
