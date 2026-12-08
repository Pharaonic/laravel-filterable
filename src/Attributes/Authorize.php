<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Attributes;

use Attribute;

/**
 * A Gate ability the user must have to use the filter, checked only when its key is present.
 */
#[Attribute(Attribute::TARGET_METHOD)]
final class Authorize
{
    /**
     * @param  array<mixed>  $arguments  Static Gate arguments, such as a model class.
     */
    public function __construct(
        public readonly string $ability,
        public readonly array $arguments = [],
    ) {}
}
