## Authorization

`#[Authorize]` checks a Gate ability before the filter runs:

```php title="app/Filters/BranchFilter.php"
use App\Models\Branch;
use Pharaonic\Laravel\Filterable\Attributes\Authorize;

#[Authorize('branches.filter.country')]
public function countryId(int $value): void
{
    $this->builder->where('country_id', $value);
}

#[Authorize('branches.filter.archived', [Branch::class])]
public function archived(): void
{
    $this->builder->whereNotNull('archived_at');
}
```

Define the abilities as usual:

```php title="app/Providers/AuthServiceProvider.php"
Gate::define('branches.filter.country', fn (User $user) => $user->isAdmin());
Gate::define('branches.filter.archived', fn (User $user, string $model) => $user->can('viewAny', $model));
```

- The check runs only when the filter's key is present, presence filters included.
- The second argument passes static values to the Gate after the user.
- A denial throws Laravel's `Illuminate\Auth\Access\AuthorizationException` (403); the filter is never skipped silently.
- Validation runs first, so an invalid value answers 422 before the ability is checked.
