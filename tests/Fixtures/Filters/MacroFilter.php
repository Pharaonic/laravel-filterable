<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters;

use Pharaonic\Laravel\Filterable\BaseFilter;

/**
 * Calls helpers that only exist as macros.
 */
final class MacroFilter extends BaseFilter
{
    public function country(int $value): void
    {
        $this->applyCountry($value);
    }

    public function status(int $value): void
    {
        $this->applyStatus($value);
    }

    public function kind(string $value): void
    {
        $this->applyKind($value);
    }
}
