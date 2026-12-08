<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\DateRangeFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\GuardedFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Models\Branch;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Models\PlainBranch;

it('runs a filter whose value passes its rules', function (): void {
    PlainBranch::query()->filter(['state' => 'active', 'page' => '2'], [GuardedFilter::class]);

    expect($this->recorder()->calls)->toBe(['state' => ['active'], 'page' => [2]]);
});

it('throws a validation exception keyed by the input key', function (): void {
    try {
        PlainBranch::query()->filter(['state' => 'archived'], [GuardedFilter::class]);
    } catch (ValidationException $exception) {
        expect($exception->errors())->toHaveKey('state')
            ->and($this->recorder()->calls)->toBe([]);

        return;
    }

    $this->fail('No validation exception was thrown.');
});

it('validates the cast value', function (): void {
    expect(fn () => PlainBranch::query()->filter(['page' => '0'], [GuardedFilter::class]))
        ->toThrow(ValidationException::class);
});

it('does not validate an absent filter', function (): void {
    PlainBranch::query()->filter(['other' => 'x'], [GuardedFilter::class]);

    expect($this->recorder()->calls)->toBe([]);
});

it('validates a key that contains a dot', function (): void {
    PlainBranch::query()->filter(['a.b' => 3], [GuardedFilter::class]);

    expect($this->recorder()->calls)->toBe(['dotted' => [3]]);

    try {
        PlainBranch::query()->filter(['a.b' => 9], [GuardedFilter::class]);
    } catch (ValidationException $exception) {
        expect($exception->errors())->toHaveKey('a.b');

        return;
    }

    $this->fail('No validation exception was thrown.');
});

it('renders validation errors as a 422 response', function (): void {
    Route::get('branches', fn () => ids(Branch::query()->filter()));

    $this->getJson('branches?created_from=not-a-date')
        ->assertStatus(422)
        ->assertJsonValidationErrors(['created_from']);
});

it('validates the child keys of an array value with named rules', function (array $value, string $field): void {
    try {
        PlainBranch::query()->filter(['created' => $value], [DateRangeFilter::class]);
    } catch (ValidationException $exception) {
        expect($exception->errors())->toHaveKey($field);

        return;
    }

    $this->fail('No validation exception was thrown.');
})->with([
    'not a date' => [['from' => 'nope'], 'created.from'],
    'a nested array' => [['to' => ['2026-01-01']], 'created.to'],
    'an unknown key' => [['since' => '2026-01-01'], 'created'],
    'a number' => [['from' => 20260101], 'created.from'],
]);
