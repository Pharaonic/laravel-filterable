<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters;

trait SharedMethods
{
    public function fromTrait(string $value): void
    {
        $this->builder->where('name', $value);
    }
}
