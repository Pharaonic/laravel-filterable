<?php

declare(strict_types=1);

use Pharaonic\Laravel\Filterable\Tests\Fixtures\Models\Branch;

it('applies filters from every declared class to one query', function (): void {
    // status comes from BranchFilter, country_id and active from LocationFilter.
    expect(ids(Branch::query()->filter(['status' => 1, 'country_id' => 20, 'active' => 'true'])))->toBe([4]);
});

it('orders by a filter of one class after another class filtered', function (): void {
    expect(ids(Branch::query()->filter(['country_id' => 10, 'sort' => '-name'])))->toBe([2, 1, 3]);
});
