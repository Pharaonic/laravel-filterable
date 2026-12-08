<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\Invalid;

use Pharaonic\Laravel\Filterable\BaseFilter;

final class TwoParameterFilter extends BaseFilter
{
    public function status(string $first, string $second): void {}
}
