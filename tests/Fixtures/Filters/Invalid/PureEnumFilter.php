<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\Invalid;

use Pharaonic\Laravel\Filterable\BaseFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Enums\Weekday;

final class PureEnumFilter extends BaseFilter
{
    public function day(Weekday $value): void {}
}
