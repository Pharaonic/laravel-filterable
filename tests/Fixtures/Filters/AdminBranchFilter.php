<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters;

use Pharaonic\Laravel\Filterable\BaseFilter;

final class AdminBranchFilter extends BaseFilter
{
    public function inactive(): void
    {
        $this->builder->where('is_active', false);
    }
}
