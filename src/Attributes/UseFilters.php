<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Attributes;

use Attribute;

/**
 * Declares the filter classes of a model, in the order they run.
 */
#[Attribute(Attribute::TARGET_CLASS)]
final class UseFilters
{
    /** @var list<string> */
    public readonly array $filters;

    public function __construct(string ...$filters)
    {
        $this->filters = array_values($filters);
    }
}
