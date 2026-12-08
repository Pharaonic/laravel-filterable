<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\Invalid;

use Pharaonic\Laravel\Filterable\Attributes\Fallback;
use Pharaonic\Laravel\Filterable\BaseFilter;

final class BadFallbackTypeFilter extends BaseFilter
{
    #[Fallback('first')]
    public function page(int $value): void {}
}
