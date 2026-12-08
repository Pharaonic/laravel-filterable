<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\Invalid;

use Pharaonic\Laravel\Filterable\Attributes\Fallback;
use Pharaonic\Laravel\Filterable\BaseFilter;

final class FallbackPresenceFilter extends BaseFilter
{
    #[Fallback(true)]
    public function active(): void {}
}
