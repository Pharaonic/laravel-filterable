## Errors

The package throws three exceptions, all under `Pharaonic\Laravel\Filterable\Exceptions`, plus Laravel's own validation and authorization exceptions.

| Exception | When | Response |
| --- | --- | --- |
| `InvalidFilterException` (extends `LogicException`) | A setup mistake: a missing or wrong filter class, an unsupported method signature or type, an empty key, a `#[Fallback]` on a filter without a value or with `#[Authorize]`, a fallback value that fails its type or rules, an input that is not a request, an array or `null` | 500, a bug to fix in code |
| `DuplicateFilterException` (extends `InvalidFilterException`) | A class registered twice, or two filters reading the same key | 500, a bug to fix in code |
| `InvalidFilterValueException` (extends Symfony `HttpException`) | A request value that cannot be cast to the filter's type | 422 |
| `Illuminate\Validation\ValidationException` | A `#[Validate]` rule fails | 422 with field errors |
| `Illuminate\Auth\Access\AuthorizationException` | An `#[Authorize]` ability is denied | 403 |

Setup errors are thrown when `filter()` runs, before any filter changes the query. An invalid fallback value is the exception: it is found only when the fallback is used.

### Invalid values

An `InvalidFilterValueException` message is safe to show to clients: it names the input key and the expected type, never the filter class or the value sent.

```http
GET /branches?country_id=abc
Accept: application/json
```

```json
{
    "message": "The [country_id] filter expects int; string given."
}
```

The status code is 422. For logs, `context()` adds the filter and a short description of the received value. Laravel never reports HTTP exceptions, so read it where the exception is rendered:

```php title="app/Exceptions/Handler.php"
use Pharaonic\Laravel\Filterable\Exceptions\InvalidFilterValueException;

public function register(): void
{
    $this->renderable(function (InvalidFilterValueException $e) {
        logger()->info('Invalid filter value', $e->context());
        // ['filter' => 'App\Filters\BranchFilter::countryId()', 'value' => 'string "abc"']

        return null; // keep Laravel's 422 response
    });
}
```

### Translations

Every message comes from the `filterable::exceptions` translations, in English and Arabic. Publish them to change the wording:

```bash
php artisan vendor:publish --tag=filterable-translations
```

The files are copied to `lang/vendor/filterable/{en,ar}/exceptions.php`. The tags `pharaonic`, `laravel-filterable` and `pharaonic-translations` publish the same files.
