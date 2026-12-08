<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Builder;
use Pharaonic\Laravel\Filterable\Tests\TestCase;

uses(TestCase::class)->in('Feature', 'Unit');

/**
 * The ids a query returns, in its order.
 *
 * @return list<int>
 */
function ids(Builder $query): array
{
    return $query->pluck('id')->map(fn ($id): int => (int) $id)->values()->all();
}
