<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use Pharaonic\Laravel\Filterable\Exceptions\InvalidFilterValueException;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Enums\BranchKind;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Enums\BranchStatus;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\EnumFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Models\Branch;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Models\PlainBranch;

it('passes enum cases to the filter method', function (): void {
    PlainBranch::query()->filter(['status' => '1', 'kind' => 'sub', 'maybe_status' => 0], [EnumFilter::class]);

    expect($this->recorder()->calls['status'][0])->toBe(BranchStatus::Active)
        ->and($this->recorder()->calls['kind'][0])->toBe(BranchKind::Sub)
        ->and($this->recorder()->calls['maybeStatus'][0])->toBe(BranchStatus::Inactive);
});

it('filters by an int-backed enum from a query string', function (): void {
    Route::get('branches', fn () => ids(Branch::query()->filter()));

    $this->getJson('branches?status=0')->assertExactJson([3, 5]);
});

it('filters by a string-backed enum', function (): void {
    expect(ids(Branch::query()->filter(['kind' => 'sub'])))->toBe([2, 5]);
});

it('accepts an enum case in an array', function (): void {
    expect(ids(Branch::query()->filter(['status' => BranchStatus::Inactive])))->toBe([3, 5]);
});

it('names nullable enums in the message', function (): void {
    expect(fn () => PlainBranch::query()->filter(['maybe_status' => 'x'], [EnumFilter::class]))
        ->toThrow(InvalidFilterValueException::class, 'The [maybe_status] filter expects one of 0, 1 or null; string given.');
});

it('passes null to a nullable enum', function (): void {
    PlainBranch::query()->filter(['maybe_status' => null], [EnumFilter::class]);

    expect($this->recorder()->calls['maybeStatus'])->toBe([null]);
});

it('rejects a value without a case', function (): void {
    expect(fn () => PlainBranch::query()->filter(['status' => '7'], [EnumFilter::class]))
        ->toThrow(InvalidFilterValueException::class, 'The [status] filter expects one of 0, 1; string given.');

    expect(fn () => PlainBranch::query()->filter(['kind' => 'branch'], [EnumFilter::class]))
        ->toThrow(InvalidFilterValueException::class, 'The [kind] filter expects one of main, sub; string given.');
});

it('validates the backing value of an enum', function (): void {
    PlainBranch::query()->filter(['active_status' => '1'], [EnumFilter::class]);

    expect($this->recorder()->calls['activeStatus'])->toBe([BranchStatus::Active]);

    expect(fn () => PlainBranch::query()->filter(['active_status' => '0'], [EnumFilter::class]))
        ->toThrow(ValidationException::class);
});
