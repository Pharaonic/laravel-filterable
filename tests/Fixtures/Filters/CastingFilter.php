<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters;

use Pharaonic\Laravel\Filterable\BaseFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Recorder;

/**
 * Records the value each typed filter receives.
 */
final class CastingFilter extends BaseFilter
{
    public function __construct(private readonly Recorder $recorder) {}

    public function text(string $value): void
    {
        $this->recorder->record(__FUNCTION__, $value);
    }

    public function number(int $value): void
    {
        $this->recorder->record(__FUNCTION__, $value);
    }

    public function decimal(float $value): void
    {
        $this->recorder->record(__FUNCTION__, $value);
    }

    public function flag(bool $value): void
    {
        $this->recorder->record(__FUNCTION__, $value);
    }

    /**
     * @param  array<mixed>  $value
     */
    public function items(array $value): void
    {
        $this->recorder->record(__FUNCTION__, $value);
    }

    public function optional(?int $value): void
    {
        $this->recorder->record(__FUNCTION__, $value);
    }

    public function anything($value): void
    {
        $this->recorder->record(__FUNCTION__, $value);
    }

    public function whatever(mixed $value): void
    {
        $this->recorder->record(__FUNCTION__, $value);
    }

    public function present(): void
    {
        $this->recorder->record(__FUNCTION__);
    }
}
