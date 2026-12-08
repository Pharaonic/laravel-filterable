<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests\Fixtures\Mixins;

use Closure;

final class FilterMixin
{
    public function applyStatus(): Closure
    {
        return function (int $status): void {
            $this->builder->where('status', $status);
        };
    }

    protected function applyKind(): Closure
    {
        return function (string $kind): void {
            $this->builder->where('kind', $kind);
        };
    }
}
