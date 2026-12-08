<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters;

use Pharaonic\Laravel\Filterable\BaseFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Recorder;

/**
 * Filters named like standard request headers and a route parameter.
 */
final class HeaderNamedFilter extends BaseFilter
{
    public function __construct(private readonly Recorder $recorder) {}

    public function priority(int $value): void
    {
        $this->recorder->record(__FUNCTION__, $value);
    }

    public function date(string $value): void
    {
        $this->recorder->record(__FUNCTION__, $value);
    }

    public function userAgent(string $value): void
    {
        $this->recorder->record(__FUNCTION__, $value);
    }

    public function branch(int $value): void
    {
        $this->recorder->record(__FUNCTION__, $value);
    }
}
