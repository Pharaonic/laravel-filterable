<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters;

use Pharaonic\Laravel\Filterable\Tests\Fixtures\Recorder;

final class DiscoveryFilter extends ParentFilter
{
    use SharedMethods;

    public function __construct(private readonly Recorder $recorder) {}

    public function __destruct() {}

    public function exposed(string $value): void
    {
        $this->recorder->record(__FUNCTION__, $this->helper($value));
    }

    public function presence(): void
    {
        $this->recorder->record(__FUNCTION__, $this->builder);
    }

    public static function make(): self
    {
        return new self(new Recorder);
    }

    public function __invoke(string $value): void {}

    protected function helper(string $value): string
    {
        return $this->secret($value);
    }

    private function secret(string $value): string
    {
        return trim($value);
    }
}
