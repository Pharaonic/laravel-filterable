<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters;

use Pharaonic\Laravel\Filterable\Attributes\Validate;
use Pharaonic\Laravel\Filterable\BaseFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Enums\BranchKind;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Enums\BranchStatus;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Recorder;

final class EnumFilter extends BaseFilter
{
    public function __construct(private readonly Recorder $recorder) {}

    public function status(BranchStatus $value): void
    {
        $this->recorder->record(__FUNCTION__, $value);
    }

    public function kind(BranchKind $value): void
    {
        $this->recorder->record(__FUNCTION__, $value);
    }

    public function maybeStatus(?BranchStatus $value): void
    {
        $this->recorder->record(__FUNCTION__, $value);
    }

    #[Validate('in:1')]
    public function activeStatus(BranchStatus $value): void
    {
        $this->recorder->record(__FUNCTION__, $value);
    }
}
