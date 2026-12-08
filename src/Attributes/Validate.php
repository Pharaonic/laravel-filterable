<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Attributes;

use Attribute;

/**
 * Laravel validation rules for the filter value, checked when its key is present
 * and for its fallback.
 *
 * Named entries hold the rules of an array value's child keys:
 * ['array:from,to', 'from' => 'nullable|date'].
 */
#[Attribute(Attribute::TARGET_METHOD)]
final class Validate
{
    /**
     * @param  string|array<mixed>  $rules
     */
    public function __construct(
        public readonly string|array $rules,
    ) {}
}
