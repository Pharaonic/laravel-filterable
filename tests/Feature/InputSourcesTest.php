<?php

declare(strict_types=1);

use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Support\Facades\Route;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\HeaderNamedFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\SourceFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Models\Branch;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Models\PlainBranch;

beforeEach(function (): void {
    Route::any('branches/{from_route?}', function () {
        $this->recorder()->calls = [];
        PlainBranch::query()->filter(null, [SourceFilter::class]);

        return $this->recorder()->calls;
    });
});

it('reads a query filter from the query string only', function (): void {
    $this->postJson('branches?from_query=q', ['from_query' => 'b'])->assertExactJson(['fromQuery' => ['q']]);
    $this->postJson('branches', ['from_query' => 'b'])->assertExactJson([]);
});

it('reads a body filter from a JSON body only', function (): void {
    $this->postJson('branches?from_body=q', ['from_body' => 'b'])->assertExactJson(['fromBody' => ['b']]);
    $this->getJson('branches?from_body=q')->assertExactJson([]);
});

it('reads a body filter from a form body', function (): void {
    $this->post('branches', ['from_body' => 'form'])->assertExactJson(['fromBody' => ['form']]);
});

it('reads a route filter from route parameters only', function (): void {
    $this->getJson('branches/r?from_route=q')->assertExactJson(['fromRoute' => ['r']]);
    $this->getJson('branches?from_route=q')->assertExactJson([]);
});

it('reads a header filter from headers only', function (): void {
    $this->getJson('branches?from_header=q', ['from_header' => 'h'])->assertExactJson(['fromHeader' => ['h']]);
    $this->getJson('branches?from_header=q')->assertExactJson([]);
});

it('reads an any filter from query, then body', function (): void {
    $this->postJson('branches?anywhere=q', ['anywhere' => 'b'], ['anywhere' => 'h'])->assertJson(['anywhere' => ['q']]);
    $this->postJson('branches', ['anywhere' => 'b'], ['anywhere' => 'h'])->assertJson(['anywhere' => ['b']]);
});

it('does not read an any filter from headers', function (): void {
    $this->getJson('branches', ['anywhere' => 'h'])->assertExactJson([]);
});

it('ignores standard request headers that share a filter key', function (): void {
    Route::get('headers', function () {
        $this->recorder()->calls = [];
        PlainBranch::query()->filter(null, [HeaderNamedFilter::class]);

        return $this->recorder()->calls;
    });

    $this->get('headers', ['Priority' => 'u=0, i', 'Date' => 'Tue, 08 Dec 2026 10:00:00 GMT', 'User-Agent' => 'Mozilla/5.0'])
        ->assertOk()
        ->assertExactJson([]);
});

it('passes the route key of an implicitly bound model', function (): void {
    Route::get('countries/{branch}/filtered', function (Branch $branch) {
        $this->recorder()->calls = [];
        PlainBranch::query()->filter(null, [HeaderNamedFilter::class]);

        return $this->recorder()->calls;
    })->middleware(SubstituteBindings::class);

    $this->get('countries/4/filtered')->assertExactJson(['branch' => [4]]);
});

it('reads a custom query key', function (): void {
    $this->getJson('branches?country=25&country_id=1')->assertExactJson(['countryId' => [25]]);
});

it('reads a custom header key', function (): void {
    $this->getJson('branches', ['X-Tenant-ID' => '7'])->assertExactJson(['tenantId' => [7]]);
});

it('reads custom keys from an array whatever their source', function (): void {
    PlainBranch::query()->filter(['X-Tenant-ID' => 5, 'country' => 9, 'from_body' => 'b', 'from_route' => 'r'], [SourceFilter::class]);

    expect($this->recorder()->calls)->toBe([
        'fromBody' => ['b'],
        'fromRoute' => ['r'],
        'countryId' => [9],
        'tenantId' => [5],
    ]);
});
