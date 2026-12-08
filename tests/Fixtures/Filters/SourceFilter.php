<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters;

use Pharaonic\Laravel\Filterable\Attributes\From;
use Pharaonic\Laravel\Filterable\BaseFilter;
use Pharaonic\Laravel\Filterable\Enums\Source;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Recorder;

final class SourceFilter extends BaseFilter
{
    public function __construct(private readonly Recorder $recorder) {}

    #[From(Source::Query)]
    public function fromQuery(string $value): void
    {
        $this->recorder->record(__FUNCTION__, $value);
    }

    #[From(Source::Body)]
    public function fromBody(string $value): void
    {
        $this->recorder->record(__FUNCTION__, $value);
    }

    #[From(Source::Route)]
    public function fromRoute(string $value): void
    {
        $this->recorder->record(__FUNCTION__, $value);
    }

    #[From(Source::Header)]
    public function fromHeader(string $value): void
    {
        $this->recorder->record(__FUNCTION__, $value);
    }

    public function anywhere(string $value): void
    {
        $this->recorder->record(__FUNCTION__, $value);
    }

    #[From(Source::Query, 'country')]
    public function countryId(int $value): void
    {
        $this->recorder->record(__FUNCTION__, $value);
    }

    #[From(Source::Header, 'X-Tenant-ID')]
    public function tenantId(int $value): void
    {
        $this->recorder->record(__FUNCTION__, $value);
    }
}
