<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters;

use Pharaonic\Laravel\Filterable\BaseFilter;

final class SameNameFilter extends BaseFilter
{
    public function status(string $value): void {}
}
