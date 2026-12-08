<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Attributes;

use Attribute;

/**
 * The value a filter runs with when its key is missing from the input.
 *
 * The value is cast and validated like input. Only filters that take a value
 * can have one, and never together with #[Authorize].
 */
#[Attribute(Attribute::TARGET_METHOD)]
final class Fallback
{
    public function __construct(
        public readonly mixed $value,
    ) {}
}
