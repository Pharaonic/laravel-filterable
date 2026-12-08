<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Pharaonic\Laravel\Filterable\Exceptions\InvalidFilterValueException;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\CastingFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Models\PlainBranch;

it('casts query strings to the method types', function (): void {
    Route::get('branches', function () {
        PlainBranch::query()->filter(null, [CastingFilter::class]);

        return $this->recorder()->calls;
    });

    $this->getJson('branches?text=cairo&number=-5&decimal=2.5&flag=yes&items[]=1&items[]=2&optional=7&anything=raw&whatever=x')
        ->assertExactJson([
            'text' => ['cairo'],
            'number' => [-5],
            'decimal' => [2.5],
            'flag' => [true],
            'items' => [['1', '2']],
            'optional' => [7],
            'anything' => ['raw'],
            'whatever' => ['x'],
        ]);
});

it('renders an invalid value as a 422 response', function (): void {
    Route::get('branches', fn () => ids(PlainBranch::query()->filter(null, [CastingFilter::class])));

    $this->getJson('branches?number=abc')
        ->assertStatus(422)
        ->assertJson(['message' => 'The [number] filter expects int; string given.']);
});

it('rejects null for a non-nullable parameter', function (): void {
    expect(fn () => PlainBranch::query()->filter(['number' => null], [CastingFilter::class]))
        ->toThrow(InvalidFilterValueException::class, 'The [number] filter expects int; null given.');
});

it('does not split comma-separated strings into arrays', function (): void {
    expect(fn () => PlainBranch::query()->filter(['items' => '1,2'], [CastingFilter::class]))
        ->toThrow(InvalidFilterValueException::class, 'The [items] filter expects array; string given.');
});

it('does not run the filter when its value is invalid', function (): void {
    try {
        PlainBranch::query()->filter(['text' => 'ok', 'number' => 'bad'], [CastingFilter::class]);
    } catch (InvalidFilterValueException) {
        // Expected.
    }

    expect($this->recorder()->calls)->toBe(['text' => ['ok']]);
});
