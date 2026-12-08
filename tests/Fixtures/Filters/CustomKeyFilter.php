<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters;

use Pharaonic\Laravel\Filterable\Attributes\From;
use Pharaonic\Laravel\Filterable\BaseFilter;
use Pharaonic\Laravel\Filterable\Enums\Source;

final class CustomKeyFilter extends BaseFilter
{
    #[From(Source::Query, 'state')]
    public function status(string $value): void {}
}
