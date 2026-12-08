<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\CastingFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Models\Branch;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Models\PlainBranch;

it('runs a presence filter whatever its value', function (mixed $value): void {
    expect(ids(Branch::query()->filter(['parents' => $value])))->toBe([1, 3, 4]);
})->with([1, '1', 'true', true, 0, '0', false, 'false', '', null, ['x']]);

it('runs a presence filter from a bare query key', function (string $query): void {
    Route::get('branches', fn () => ids(Branch::query()->filter()));

    $this->getJson('branches?'.$query)->assertExactJson([1, 3, 4]);
})->with(['parents', 'parents=1', 'parents=true']);

it('skips a presence filter without its key', function (): void {
    PlainBranch::query()->filter(['other' => 1], [CastingFilter::class]);

    expect($this->recorder()->calls)->toBe([]);
});

it('passes falsy values that are present', function (): void {
    PlainBranch::query()->filter(['number' => 0, 'text' => '', 'flag' => 'false', 'optional' => null, 'anything' => '0'], [CastingFilter::class]);

    expect($this->recorder()->calls)->toBe([
        'text' => [''],
        'number' => [0],
        'flag' => [false],
        'optional' => [null],
        'anything' => ['0'],
    ]);
});
