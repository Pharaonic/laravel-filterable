<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters;

use Pharaonic\Laravel\Filterable\BaseFilter;

final class StateFilter extends BaseFilter
{
    public function state(string $value): void {}
}
