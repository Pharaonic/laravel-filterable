<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\Invalid;

use Pharaonic\Laravel\Filterable\Attributes\Fallback;
use Pharaonic\Laravel\Filterable\Attributes\Validate;
use Pharaonic\Laravel\Filterable\BaseFilter;

final class BadFallbackRuleFilter extends BaseFilter
{
    #[Fallback(50)]
    #[Validate('integer|max:10')]
    public function limit(int $value): void {}
}
