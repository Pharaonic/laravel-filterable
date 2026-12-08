## Basic Usage

A complete path from request to query takes a filter class, a model and a call to `filter()`.

### 1. Write a filter class

A filter class extends `BaseFilter`. Each public method is a filter that reads the snake_case version of its name, and changes the query through `$this->builder`.

```php title="app/Filters/BranchFilter.php"
<?php

namespace App\Filters;

use Pharaonic\Laravel\Filterable\BaseFilter;

final class BranchFilter extends BaseFilter
{
    // ?city_id=5
    public function cityId(int $value): void
    {
        $this->builder->where('city_id', $value);
    }

    // ?search=cairo
    public function search(string $value): void
    {
        $this->applySearch($value, ['name', 'email']);
    }

    // ?parents (any value)
    public function parents(): void
    {
        $this->builder->whereNull('parent_id');
    }
}
```

### 2. Declare it on the model

```php title="app/Models/Branch.php"
<?php

namespace App\Models;

use App\Filters\BranchFilter;
use Illuminate\Database\Eloquent\Model;
use Pharaonic\Laravel\Filterable\Attributes\UseFilters;
use Pharaonic\Laravel\Filterable\Concerns\Filterable;

#[UseFilters(BranchFilter::class)]
class Branch extends Model
{
    use Filterable;
}
```

### 3. Filter

Without arguments, `filter()` reads the current request.

```php title="app/Http/Controllers/BranchController.php"
<?php

namespace App\Http\Controllers;

use App\Models\Branch;

class BranchController extends Controller
{
    public function index()
    {
        return Branch::query()
            ->where('is_active', true)
            ->filter()
            ->paginate();
    }
}
```

A request to `/branches?city_id=5&search=cai&page=2` runs `cityId(5)` and `search('cai')`, and ignores `page`.

### Other inputs

The first argument of `filter()` is always the input: the current request when `null`, a `Request` you pass, or an array.

```php
Branch::query()->filter($request)->get();

Branch::query()->filter(['city_id' => 5, 'parents' => true])->get();

Branch::filter(['city_id' => 5])->get(); // the static call works too
```

`filter()` returns the same builder, so `where()`, `with()`, `orderBy()` and `paginate()` chain before or after it.
