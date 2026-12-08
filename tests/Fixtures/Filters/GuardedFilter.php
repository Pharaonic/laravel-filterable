<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters;

use Pharaonic\Laravel\Filterable\Attributes\Authorize;
use Pharaonic\Laravel\Filterable\Attributes\From;
use Pharaonic\Laravel\Filterable\Attributes\Validate;
use Pharaonic\Laravel\Filterable\BaseFilter;
use Pharaonic\Laravel\Filterable\Enums\Source;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Models\Branch;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Recorder;

final class GuardedFilter extends BaseFilter
{
    public function __construct(private readonly Recorder $recorder) {}

    #[Validate(['string', 'in:active,inactive'])]
    public function state(string $value): void
    {
        $this->recorder->record(__FUNCTION__, $value);
    }

    #[Validate('integer|min:1')]
    public function page(int $value): void
    {
        $this->recorder->record(__FUNCTION__, $value);
    }

    #[From(Source::Any, 'a.b')]
    #[Validate('integer|max:5')]
    public function dotted(int $value): void
    {
        $this->recorder->record(__FUNCTION__, $value);
    }

    #[Authorize('filter-country')]
    public function country(int $value): void
    {
        $this->recorder->record(__FUNCTION__, $value);
    }

    #[Authorize('filter-scoped', [Branch::class])]
    public function scoped(int $value): void
    {
        $this->recorder->record(__FUNCTION__, $value);
    }

    #[Authorize('filter-roots')]
    public function roots(): void
    {
        $this->recorder->record(__FUNCTION__);
    }

    #[Validate('integer|max:5')]
    #[Authorize('filter-limited')]
    public function limited(int $value): void
    {
        $this->recorder->record(__FUNCTION__, $value);
    }
}
