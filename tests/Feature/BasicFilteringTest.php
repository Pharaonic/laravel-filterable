<?php

declare(strict_types=1);

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\DiscoveryFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Models\Branch;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Models\EmptyFiltersBranch;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Models\HeadOffice;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Models\PlainBranch;

it('filters with the current request', function (): void {
    Route::get('branches', fn () => ids(Branch::query()->filter()));

    $this->getJson('branches?country_id=10&status=1')->assertExactJson([1, 2]);
});

it('filters with an explicit request', function (): void {
    expect(ids(Branch::query()->filter(Request::create('/branches?country_id=20'))))->toBe([4, 5]);
});

it('filters with an array', function (): void {
    expect(ids(Branch::query()->filter(['status' => 1, 'country_id' => 10])))->toBe([1, 2]);
});

it('works through the static call', function (): void {
    expect(ids(Branch::filter(['country_id' => 20])))->toBe([4, 5]);
});

it('combines every present filter', function (): void {
    expect(ids(Branch::query()->filter(['country_id' => '10', 'parents' => '', 'search' => 'CAIRO'])))->toBe([1]);
});

it('ignores unknown keys', function (): void {
    expect(ids(Branch::query()->filter(['status' => 0, 'page' => 2, 'per_page' => 25, 'utm_source' => 'x'])))->toBe([3, 5]);
});

it('leaves the query unchanged without input', function (): void {
    expect(ids(Branch::query()->filter([])))->toBe([1, 2, 3, 4, 5]);
});

it('leaves the query unchanged without filter classes', function (): void {
    expect(ids(PlainBranch::query()->filter(['status' => 1])))->toBe([1, 2, 3, 4, 5])
        ->and(ids(EmptyFiltersBranch::query()->filter(['status' => 1])))->toBe([1, 2, 3, 4, 5]);
});

it('inherits the filters of a parent model', function (): void {
    expect(ids(HeadOffice::query()->filter(['country_id' => 20])))->toBe([4, 5]);
});

it('keeps earlier constraints and stays chainable', function (): void {
    $page = Branch::query()
        ->where('is_active', true)
        ->filter(['country_id' => 10])
        ->with([])
        ->orderByDesc('id')
        ->paginate(1);

    expect($page->total())->toBe(2)
        ->and($page->items()[0]->getKey())->toBe(2);
});

it('returns the same builder', function (): void {
    $query = Branch::query();

    expect($query->filter(['status' => 1]))->toBe($query);
});

it('gives filter methods the active builder', function (): void {
    $query = PlainBranch::query();
    $query->filter(['presence' => true], [DiscoveryFilter::class]);

    expect($this->recorder()->calls['presence'][0])->toBe($query);
});

it('never runs methods that are not filters', function (): void {
    $input = ['helper' => 'x', 'secret' => 'x', 'make' => 'x', 'inherited' => 'Cairo', 'from_trait' => 'Cairo', 'set_builder' => 'x', 'apply_search' => 'x', '__invoke' => 'x'];

    expect(ids(PlainBranch::query()->filter($input, [DiscoveryFilter::class])))->toBe([1, 2, 3, 4, 5]);
});

it('lets public filters use protected and private helpers', function (): void {
    PlainBranch::query()->filter(['exposed' => '  padded  '], [DiscoveryFilter::class]);

    expect($this->recorder()->calls['exposed'])->toBe(['padded']);
});
