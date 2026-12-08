<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\Invalid;

use Illuminate\Database\Eloquent\Builder;
use Pharaonic\Laravel\Filterable\BaseFilter;

final class BuilderParameterFilter extends BaseFilter
{
    public function status(Builder $query): void {}
}
