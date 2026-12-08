<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters;

use Pharaonic\Laravel\Filterable\BaseFilter;

abstract class ParentFilter extends BaseFilter
{
    public function inherited(string $value): void
    {
        $this->builder->where('name', $value);
    }
}
