<p align="center"><a href="https://pharaonic.dev/packages/laravel/filterable" target="_blank"><img src="https://raw.githubusercontent.com/Pharaonic/laravel-filterable/develop/docs/cover.webp"></a></p>

<p align="center">
  <a href="https://php.net" target="_blank"><img src="https://img.shields.io/static/v1?label=PHP&message=8.3%20|%208.4%20|%208.5%20|%208.6&color=blue&style=flat-square" alt="PHP Version : 8.3 | 8.4 | 8.5 | 8.6"></a>
  <a href="https://laravel.com" target="_blank"><img src="https://img.shields.io/static/v1?label=Laravel&message=13.x&color=F05340&style=flat-square" alt="Laravel Version : 13.x"></a>
  <img src="https://img.shields.io/static/v1?label=License&message=MIT&color=brightgreen&style=flat-square" alt="License">
  <img src="https://github.com/Pharaonic/laravel-filterable/actions/workflows/build.yml/badge.svg?branch=13.x" alt="Build">
  <br>
  <a href="https://packagist.org/packages/Pharaonic/laravel-filterable" target="_blank"><img src="https://img.shields.io/static/v1?label=Packagist&message=pharaonic/laravel-filterable&color=blue&logo=packagist&logoColor=white" alt="Source"></a>
  <a href="https://packagist.org/packages/pharaonic/laravel-filterable" target="_blank"><img src="https://poser.pugx.org/pharaonic/laravel-filterable/v" alt="Packagist Version"></a>
  <a href="https://packagist.org/packages/pharaonic/laravel-filterable" target="_blank"><img src="https://poser.pugx.org/pharaonic/laravel-filterable/downloads" alt="Packagist Downloads"></a>
  <a href="https://pharaonic.dev/packages/laravel/filterable#ai-ready" target="_blank"><img src="https://img.shields.io/static/v1?label=AI%20Ready&message=Laravel%20Boost&color=8B5CF6&style=flat-square" alt="AI Ready: Laravel Boost"></a>
</p>

<h3 align="center">Model-bound, source-aware Eloquent filtering for Laravel.</h3>
<br>

## Installation

```bash
composer require pharaonic/laravel-filterable
```

The service provider is registered automatically. There is nothing to configure.

## Usage

Each public method of a filter class is a filter, read from its snake_case input key:

```php
use Pharaonic\Laravel\Filterable\BaseFilter;

final class BranchFilter extends BaseFilter
{
    public function cityId(int $value): void
    {
        $this->builder->where('city_id', $value);
    }
}
```

Declare the filter classes on the model:

```php
use Illuminate\Database\Eloquent\Model;
use Pharaonic\Laravel\Filterable\Attributes\UseFilters;
use Pharaonic\Laravel\Filterable\Concerns\Filterable;

#[UseFilters(BranchFilter::class)]
class Branch extends Model
{
    use Filterable;
}
```

Then filter with the current request (`/branches?city_id=5`):

```php
Branch::query()->filter()->get();
```

## Documentation

Full documentation: [Laravel Filterable Documentation](https://pharaonic.dev/packages/laravel/filterable).

## Support & Security

See [SUPPORT.md](SUPPORT.md) and [SECURITY.md](SECURITY.md). Contributions are welcome; see [CONTRIBUTING.md](CONTRIBUTING.md).

## License

MIT. See [LICENSE](LICENSE).
