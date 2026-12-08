<?php

declare(strict_types=1);

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\AdminBranchFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\CastingFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Models\Branch;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Models\PlainBranch;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Recorder;

it('adds runtime filters to the model filters', function (): void {
    expect(ids(Branch::query()->filter(['country_id' => 20, 'inactive' => 1], [AdminBranchFilter::class])))->toBe([5]);
});

it('takes runtime filters with the current request', function (): void {
    Route::get('branches', fn () => ids(Branch::query()->filter(null, [AdminBranchFilter::class])));

    $this->getJson('branches?inactive')->assertExactJson([3, 5]);
});

it('takes runtime filters with an explicit request', function (): void {
    expect(ids(Branch::query()->filter(Request::create('/?inactive=1&country_id=10'), [AdminBranchFilter::class])))->toBe([3]);
});

it('runs runtime filters on a model without declared filters', function (): void {
    expect(ids(PlainBranch::query()->filter(['inactive' => true], [AdminBranchFilter::class])))->toBe([3, 5]);
});

it('does not apply runtime filters to later queries', function (): void {
    Branch::query()->filter(['inactive' => 1], [AdminBranchFilter::class]);

    expect(ids(Branch::query()->filter(['inactive' => 1])))->toBe([1, 2, 3, 4, 5]);
});

it('injects constructor dependencies', function (): void {
    $recorder = new Recorder;
    $this->app->instance(Recorder::class, $recorder);

    PlainBranch::query()->filter(['number' => '3'], [CastingFilter::class]);

    expect($recorder->calls)->toBe(['number' => [3]]);
});
