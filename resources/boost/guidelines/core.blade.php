## Laravel Filterable (pharaonic/laravel-filterable)

Model-bound Eloquent filtering: a model declares filter classes, and `Model::query()->filter()` runs every filter whose input key is present, or that has a `#[Fallback]`. Use the `filterable-development` skill (Boost 2) for the full API.

### Conventions

- Filter classes extend `Pharaonic\Laravel\Filterable\BaseFilter` and change the query through `$this->builder`; filter methods never take the builder as a parameter.
- Every public, non-static method written in the filter class is a filter; keep helpers `protected` or `private`.
- The input key is the snake_case method name (`cityId()` reads `city_id`) from the query, body or route; headers are read only with `#[From(Source::Header, ...)]`.
- Filter methods take no parameter (runs when the key is present) or one typed value: `string`, `int`, `float`, `bool`, `array`, a backed enum, their nullable forms, or no type.
- Sort and search columns come from the filter class, never from request input: use `applySort()` and `applySearch()`.
- Defaults for missing keys use `#[Fallback(value)]` on the filter method (never with `#[Authorize]`); date ranges use `applyDateRange()`; shared helpers are `BaseFilter::macro()` or `BaseFilter::mixin()` in a provider's `boot()`.

### Main features

- Filter class and model: declare filters with `#[UseFilters]` and the `Filterable` trait.

@verbatim
<code-snippet name="Filter class and model" lang="php">
use Pharaonic\Laravel\Filterable\Attributes\UseFilters;
use Pharaonic\Laravel\Filterable\BaseFilter;
use Pharaonic\Laravel\Filterable\Concerns\Filterable;

final class BranchFilter extends BaseFilter
{
    public function cityId(int $value): void
    {
        $this->builder->where('city_id', $value);
    }

    public function status(BranchStatus $value): void // backed enum, hydrated from "1"
    {
        $this->builder->where('status', $value->value);
    }

    public function parents(): void // runs for ?parents
    {
        $this->builder->whereNull('parent_id');
    }
}

#[UseFilters(BranchFilter::class)]
class Branch extends Model
{
    use Filterable;
}

Branch::query()->filter()->paginate();                        // the current request
Branch::query()->filter(['city_id' => 5])->get();             // an array
Branch::query()->filter($request, [AdminBranchFilter::class]); // extra filter classes
</code-snippet>
@endverbatim

- Metadata: `#[From(Source::Query, 'country')]`, `#[Validate('date')]` and `#[Authorize('ability')]` on a filter method.

@verbatim
<code-snippet name="Source, validation and authorization" lang="php">
use Pharaonic\Laravel\Filterable\Attributes\Authorize;
use Pharaonic\Laravel\Filterable\Attributes\From;
use Pharaonic\Laravel\Filterable\Attributes\Validate;
use Pharaonic\Laravel\Filterable\Enums\Source;

#[From(Source::Header, 'X-Tenant-ID')]
#[Authorize('branches.filter.tenant')]
public function tenantId(int $value): void
{
    $this->builder->where('tenant_id', $value);
}

#[Validate('date')]
public function createdFrom(string $value): void
{
    $this->applyDateFrom('created_at', $value);
}
</code-snippet>
@endverbatim
