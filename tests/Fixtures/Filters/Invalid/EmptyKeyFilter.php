<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\Invalid;

use Pharaonic\Laravel\Filterable\Attributes\From;
use Pharaonic\Laravel\Filterable\BaseFilter;
use Pharaonic\Laravel\Filterable\Enums\Source;

final class EmptyKeyFilter extends BaseFilter
{
    #[From(Source::Any, '')]
    public function status(string $value): void {}
}
