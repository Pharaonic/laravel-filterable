<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters;

use Pharaonic\Laravel\Filterable\Attributes\Validate;
use Pharaonic\Laravel\Filterable\BaseFilter;

final class DateRangeFilter extends BaseFilter
{
    #[Validate(['array:from,to', 'from' => 'nullable|string|date', 'to' => 'nullable|string|date'])]
    public function created(array $value): void
    {
        $from = $value['from'] ?? null;
        $to = $value['to'] ?? null;

        $this->applyDateRange('created_at', is_string($from) ? $from : null, is_string($to) ? $to : null);
    }
}
