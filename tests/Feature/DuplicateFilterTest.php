<?php

declare(strict_types=1);

use Pharaonic\Laravel\Filterable\Exceptions\DuplicateFilterException;
use Pharaonic\Laravel\Filterable\Exceptions\InvalidFilterException;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\BranchFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\CustomKeyFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\SameNameFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\StateFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Models\Branch;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Models\PlainBranch;

it('rejects two filters with the same method-derived key', function (): void {
    expect(fn () => PlainBranch::query()->filter([], [BranchFilter::class, SameNameFilter::class]))->toThrow(
        DuplicateFilterException::class,
        'Filters '.BranchFilter::class.'::status() and '.SameNameFilter::class.'::status() both read the input key [status]'
    );
});

it('rejects a custom key that another filter reads', function (): void {
    expect(fn () => PlainBranch::query()->filter([], [CustomKeyFilter::class, StateFilter::class]))->toThrow(
        DuplicateFilterException::class,
        'Filters '.CustomKeyFilter::class.'::status() and '.StateFilter::class.'::state() both read the input key [state]'
    );
});

it('rejects a runtime filter that repeats a model filter key', function (): void {
    expect(fn () => Branch::query()->filter([], [SameNameFilter::class]))->toThrow(DuplicateFilterException::class);
});

it('throws even when the duplicate key is absent from the input', function (): void {
    expect(fn () => Branch::query()->filter(['country_id' => 10], [SameNameFilter::class]))->toThrow(DuplicateFilterException::class);
});

it('is an invalid filter setup', function (): void {
    expect(fn () => Branch::query()->filter([], [SameNameFilter::class]))->toThrow(InvalidFilterException::class);
});
