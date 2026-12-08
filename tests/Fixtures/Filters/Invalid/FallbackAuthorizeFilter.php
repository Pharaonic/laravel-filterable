<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\Invalid;

use Pharaonic\Laravel\Filterable\Attributes\Authorize;
use Pharaonic\Laravel\Filterable\Attributes\Fallback;
use Pharaonic\Laravel\Filterable\BaseFilter;

final class FallbackAuthorizeFilter extends BaseFilter
{
    #[Fallback(10)]
    #[Authorize('filter-country')]
    public function country(int $value): void {}
}
