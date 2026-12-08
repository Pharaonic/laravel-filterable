<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\Invalid;

use Pharaonic\Laravel\Filterable\BaseFilter;

final class VariadicFilter extends BaseFilter
{
    public function ids(string ...$value): void {}
}
