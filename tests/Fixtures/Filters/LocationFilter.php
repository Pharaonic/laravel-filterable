<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters;

use Pharaonic\Laravel\Filterable\BaseFilter;

final class LocationFilter extends BaseFilter
{
    public function countryId(int $value): void
    {
        $this->builder->where('country_id', $value);
    }

    public function parentId(?int $value): void
    {
        $this->builder->where('parent_id', $value);
    }

    public function parents(): void
    {
        $this->builder->whereNull('parent_id');
    }

    public function active(bool $value): void
    {
        $this->builder->where('is_active', $value);
    }
}
