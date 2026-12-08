<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters;

use Pharaonic\Laravel\Filterable\Attributes\Fallback;
use Pharaonic\Laravel\Filterable\Attributes\From;
use Pharaonic\Laravel\Filterable\Attributes\Validate;
use Pharaonic\Laravel\Filterable\BaseFilter;
use Pharaonic\Laravel\Filterable\Enums\Source;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Enums\BranchStatus;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Recorder;

final class FallbackFilter extends BaseFilter
{
    public function __construct(private readonly Recorder $recorder) {}

    #[Fallback('-name')]
    public function sort(string $value): void
    {
        $this->recorder->record(__FUNCTION__, $value);
        $this->applySort($value, ['name', 'id']);
    }

    #[Fallback(BranchStatus::Active)]
    public function status(BranchStatus $value): void
    {
        $this->recorder->record(__FUNCTION__, $value);
        $this->builder->where('status', $value->value);
    }

    #[Fallback('5')]
    #[Validate('integer|max:10')]
    public function limit(int $value): void
    {
        $this->recorder->record(__FUNCTION__, $value);
    }

    #[Fallback(null)]
    public function parent(?int $value): void
    {
        $this->recorder->record(__FUNCTION__, $value);
    }

    #[From(Source::Header, 'X-Kind')]
    #[Fallback('main')]
    public function kind(string $value): void
    {
        $this->recorder->record(__FUNCTION__, $value);
    }
}
