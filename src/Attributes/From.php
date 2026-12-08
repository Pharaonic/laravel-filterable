<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Attributes;

use Attribute;
use Pharaonic\Laravel\Filterable\Enums\Source;

/**
 * Sets where a filter reads its input from, and under which key.
 *
 * Without it, a filter reads the snake_case method name from any source.
 */
#[Attribute(Attribute::TARGET_METHOD)]
final class From
{
    public function __construct(
        public readonly Source $source = Source::Any,
        public readonly ?string $key = null,
    ) {}
}
