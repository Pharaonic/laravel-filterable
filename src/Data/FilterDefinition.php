<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Data;

use BackedEnum;
use Pharaonic\Laravel\Filterable\BaseFilter;
use Pharaonic\Laravel\Filterable\Enums\Source;

/**
 * Everything needed to run one filter method.
 *
 * @internal
 */
final class FilterDefinition
{
    /**
     * @param  bool  $presence  The method takes no value: it runs when its key is present.
     * @param  'string'|'int'|'float'|'bool'|'array'|null  $type  The value type, the enum's backing type, or null when untyped.
     * @param  class-string<BackedEnum>|null  $enum
     * @param  string|array<mixed>|null  $rules
     * @param  array<mixed>  $arguments
     * @param  bool  $hasFallback  The method has #[Fallback]: it runs with $fallback when its key is missing.
     */
    public function __construct(
        public readonly BaseFilter $filter,
        public readonly string $method,
        public readonly string $key,
        public readonly Source $source,
        public readonly bool $presence,
        public readonly ?string $type,
        public readonly bool $nullable,
        public readonly ?string $enum,
        public readonly string|array|null $rules,
        public readonly ?string $ability,
        public readonly array $arguments,
        public readonly bool $hasFallback = false,
        public readonly mixed $fallback = null,
    ) {}

    /**
     * The filter's name in messages, such as App\Filters\BranchFilter::status().
     */
    public function name(): string
    {
        return $this->filter::class.'::'.$this->method.'()';
    }
}
