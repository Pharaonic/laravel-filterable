<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters;

use Pharaonic\Laravel\Filterable\BaseFilter;

final class HelperFilter extends BaseFilter
{
    public function blank(string $value): void
    {
        $this->applySearch($value, []);
    }
}
