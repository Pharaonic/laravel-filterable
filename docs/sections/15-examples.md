## Examples

### A product catalog API

A public listing with search, sort, a price range and a category enum.

- ===Filter

  ```php title="app/Filters/ProductFilter.php"
  <?php

  namespace App\Filters;

  use App\Enums\ProductCategory;
  use Pharaonic\Laravel\Filterable\Attributes\Fallback;
  use Pharaonic\Laravel\Filterable\Attributes\From;
  use Pharaonic\Laravel\Filterable\Attributes\Validate;
  use Pharaonic\Laravel\Filterable\BaseFilter;
  use Pharaonic\Laravel\Filterable\Enums\Source;

  final class ProductFilter extends BaseFilter
  {
      #[From(Source::Query, 'q')]
      public function search(?string $value): void
      {
          $this->applySearch((string) $value, ['name', 'sku']);
      }

      public function category(ProductCategory $value): void
      {
          $this->builder->where('category', $value->value);
      }

      #[Validate(['numeric', 'min:0'])]
      public function minPrice(float $value): void
      {
          $this->builder->where('price', '>=', $value);
      }

      #[Validate(['numeric', 'min:0'])]
      public function maxPrice(float $value): void
      {
          $this->builder->where('price', '<=', $value);
      }

      public function inStock(): void
      {
          $this->builder->where('stock', '>', 0);
      }

      #[Fallback('-newest')]
      public function sort(string $value): void
      {
          $this->applySort($value, ['name', 'price', 'newest' => 'created_at']);
      }
  }
  ```

- ===Model

  ```php title="app/Models/Product.php"
  <?php

  namespace App\Models;

  use App\Filters\ProductFilter;
  use Illuminate\Database\Eloquent\Model;
  use Pharaonic\Laravel\Filterable\Attributes\UseFilters;
  use Pharaonic\Laravel\Filterable\Concerns\Filterable;

  #[UseFilters(ProductFilter::class)]
  class Product extends Model
  {
      use Filterable;
  }
  ```

- ===Controller

  ```php title="app/Http/Controllers/ProductController.php"
  <?php

  namespace App\Http\Controllers;

  use App\Models\Product;
  use Illuminate\Http\Request;

  class ProductController extends Controller
  {
      public function index(Request $request)
      {
          return Product::query()->filter($request)->paginate();
      }
  }
  ```

`GET /products?q=lamp&category=lighting&min_price=10&in_stock&sort=-price` returns in-stock lighting products matching "lamp", priced 10 or more, most expensive first. Without `sort`, the newest products come first.

### Admin-only filters

Keep public filters on the model and add the admin ones in the admin controller only:

```php title="app/Filters/AdminProductFilter.php"
final class AdminProductFilter extends BaseFilter
{
    #[Authorize('products.view-trashed')]
    public function trashed(): void
    {
        $this->builder->onlyTrashed();
    }

    public function supplierId(int $value): void
    {
        $this->builder->where('supplier_id', $value);
    }
}
```

```php title="app/Http/Controllers/Admin/ProductController.php"
return Product::query()
    ->filter($request, [AdminProductFilter::class])
    ->paginate();
```

A user without `products.view-trashed` who sends `?trashed` gets 403.

### Filters from the route and a header

A nested route and a tenant header, each read only from its own source:

```php title="app/Filters/OrderFilter.php"
final class OrderFilter extends BaseFilter
{
    #[From(Source::Route, 'customer')]
    public function customerId(int $value): void
    {
        $this->builder->where('customer_id', $value); // {customer} bound to a model: its id
    }

    #[From(Source::Header, 'X-Tenant-ID')]
    public function tenantId(int $value): void
    {
        $this->builder->where('tenant_id', $value);
    }

    #[From(Source::Query)]
    #[Validate(['array:from,to', 'from' => 'nullable|string|date', 'to' => 'nullable|string|date'])]
    public function placed(array $value): void
    {
        $this->applyDateRange('placed_at', $value['from'] ?? null, $value['to'] ?? null);
    }
}
```

```php title="routes/api.php"
Route::get('/customers/{customer}/orders', function (Request $request, Customer $customer) {
    return Order::query()->filter($request)->get();
});
```

### Filtering outside a request

Queued jobs, commands and reports pass an array:

```php title="app/Console/Commands/ExportInactiveBranches.php"
$branches = Branch::query()
    ->filter(['status' => BranchStatus::Inactive, 'country_id' => $this->argument('country')])
    ->cursor();
```

An array never reads the current request, so the job gives the same result wherever it runs.
