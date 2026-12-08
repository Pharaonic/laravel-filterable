<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Data;

/**
 * Whether a filter key is present in the input, and its raw value.
 *
 * A present key may hold null, false, 0 or an empty string.
 *
 * @internal
 */
final class ResolvedInput
{
    private function __construct(
        public readonly bool $found,
        public readonly mixed $value,
    ) {}

    public static function found(mixed $value): self
    {
        return new self(true, $value);
    }

    public static function missing(): self
    {
        return new self(false, null);
    }
}
