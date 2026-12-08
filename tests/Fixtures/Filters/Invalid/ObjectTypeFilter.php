<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\Invalid;

use DateTimeInterface;
use Pharaonic\Laravel\Filterable\BaseFilter;

final class ObjectTypeFilter extends BaseFilter
{
    public function since(DateTimeInterface $value): void {}
}
