<?php

declare(strict_types=1);

use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\DateRangeFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\HelperFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Models\Branch;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Models\PlainBranch;

it('searches the configured columns', function (): void {
    expect(ids(Branch::query()->filter(['search' => 'giza'])))->toBe([2])
        ->and(ids(Branch::query()->filter(['search' => 'example.org'])))->toBe([3, 4]);
});

it('groups search conditions so they do not widen other constraints', function (): void {
    expect(ids(Branch::query()->where('country_id', 20)->filter(['search' => 'example.com'])))->toBe([5]);
});

it('keeps the search value a binding', function (): void {
    $query = Branch::query()->filter(['search' => "x' OR 1=1 --"]);

    expect($query->toSql())->not->toContain('1=1')
        ->and($query->getBindings())->toBe(["%x' or 1=1 --%", "%x' or 1=1 --%"])
        ->and(ids($query))->toBe([]);
});

it('does nothing for a blank search or no columns', function (): void {
    expect(ids(Branch::query()->filter(['search' => '   '])))->toBe([1, 2, 3, 4, 5])
        ->and(ids(PlainBranch::query()->filter(['blank' => 'cairo'], [HelperFilter::class])))->toBe([1, 2, 3, 4, 5]);
});

it('sorts ascending and descending', function (): void {
    expect(ids(Branch::query()->filter(['sort' => 'name'])))->toBe([3, 1, 2, 5, 4])
        ->and(ids(Branch::query()->filter(['sort' => '-name'])))->toBe([4, 5, 2, 1, 3]);
});

it('sorts by several columns', function (): void {
    expect(ids(Branch::query()->filter(['sort' => '-country_id,name'])))->toBe([5, 4, 3, 1, 2]);
});

it('sorts by an alias', function (): void {
    $query = Branch::query()->filter(['sort' => '-registered_at']);

    expect($query->toSql())->toContain('order by "created_at" desc')
        ->and(ids($query))->toBe([5, 4, 3, 2, 1]);
});

it('ignores sort fields that are not allowed', function (): void {
    $query = Branch::query()->filter(['sort' => 'email,-created_at,id;drop table branches,name']);

    expect($query->toSql())->toBe('select * from "branches" order by "name" asc');
});

it('sorts by each name once', function (): void {
    $query = Branch::query()->filter(['sort' => implode(',', array_fill(0, 5000, 'name')).',-name,country_id']);

    expect($query->toSql())->toBe('select * from "branches" order by "name" asc, "country_id" asc');
});

it('keeps LIKE wildcards in the search value', function (): void {
    expect(ids(Branch::query()->filter(['search' => 'g_za'])))->toBe([2]);
});

it('ignores empty sort segments and whitespace', function (): void {
    $query = Branch::query()->filter(['sort' => ' , -, name ,, - country_id ,']);

    expect($query->toSql())->toBe('select * from "branches" order by "name" asc, "country_id" desc');
});

it('filters from a date', function (): void {
    expect(ids(Branch::query()->filter(['created_from' => '2026-03-01'])))->toBe([3, 4, 5]);
});

it('filters to a date', function (): void {
    expect(ids(Branch::query()->filter(['created_to' => '2026-02-01'])))->toBe([1, 2]);
});

it('filters a date range', function (): void {
    expect(ids(Branch::query()->filter(['created_from' => '2026-02-01', 'created_to' => '2026-04-01'])))->toBe([2, 3, 4]);
});

it('filters between two dates with applyDateRange', function (): void {
    $range = fn (array $value): array => ids(PlainBranch::query()->filter(['created' => $value], [DateRangeFilter::class]));

    expect($range(['from' => '2026-02-01', 'to' => '2026-04-01']))->toBe([2, 3, 4])
        ->and($range(['from' => '2026-04-01']))->toBe([4, 5])
        ->and($range(['to' => '2026-01-01']))->toBe([1])
        ->and($range(['from' => ' ', 'to' => null]))->toBe([1, 2, 3, 4, 5])
        ->and($range([]))->toBe([1, 2, 3, 4, 5]);
});
