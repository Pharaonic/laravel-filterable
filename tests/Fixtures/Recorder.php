<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests\Fixtures;

/**
 * Records what filter methods received, so tests can assert exact values.
 */
final class Recorder
{
    /** @var array<string, list<mixed>> */
    public array $calls = [];

    public function record(string $method, mixed ...$arguments): void
    {
        $this->calls[$method] = $arguments;
    }
}
