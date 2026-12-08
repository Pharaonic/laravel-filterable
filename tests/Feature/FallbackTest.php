<?php

declare(strict_types=1);

use Illuminate\Http\Request;
use Pharaonic\Laravel\Filterable\Exceptions\InvalidFilterException;
use Pharaonic\Laravel\Filterable\Exceptions\InvalidFilterValueException;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Enums\BranchStatus;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\FallbackFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\Invalid\BadFallbackRuleFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\Invalid\BadFallbackTypeFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\Invalid\FallbackAuthorizeFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\Invalid\FallbackPresenceFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Models\PlainBranch;

it('runs a filter with its fallback when the key is missing', function (): void {
    $query = PlainBranch::query()->filter([], [FallbackFilter::class]);

    expect($this->recorder()->calls)->toBe([
        'sort' => ['-name'],
        'status' => [BranchStatus::Active],
        'limit' => [5],
        'parent' => [null],
        'kind' => ['main'],
    ])->and(ids($query))->toBe([4, 2, 1]);
});

it('uses the input when the key is present', function (): void {
    PlainBranch::query()->filter(
        ['sort' => 'name', 'status' => '0', 'limit' => '3', 'parent' => '1', 'X-Kind' => 'sub'],
        [FallbackFilter::class]
    );

    expect($this->recorder()->calls)->toBe([
        'sort' => ['name'],
        'status' => [BranchStatus::Inactive],
        'limit' => [3],
        'parent' => [1],
        'kind' => ['sub'],
    ]);
});

it('does not replace a present null with the fallback', function (): void {
    PlainBranch::query()->filter(['limit' => null], [FallbackFilter::class]);
})->throws(InvalidFilterValueException::class);

it('validates input against the rules, not the fallback', function (): void {
    expect(fn () => PlainBranch::query()->filter(['limit' => '11'], [FallbackFilter::class]))
        ->toThrow(Illuminate\Validation\ValidationException::class);
});

it('falls back when a request does not send the key from its source', function (): void {
    PlainBranch::query()->filter(Request::create('/branches?X-Kind=sub'), [FallbackFilter::class]);
    expect($this->recorder()->calls['kind'])->toBe(['main']);

    $request = Request::create('/branches');
    $request->headers->set('X-Kind', 'sub');
    PlainBranch::query()->filter($request, [FallbackFilter::class]);
    expect($this->recorder()->calls['kind'])->toBe(['sub']);
});

it('rejects a fallback on a filter without a value', function (): void {
    PlainBranch::query()->filter([], [FallbackPresenceFilter::class]);
})->throws(InvalidFilterException::class, 'takes no value, so it cannot have a #[Fallback]');

it('rejects a fallback together with an ability', function (): void {
    PlainBranch::query()->filter(['country' => 1], [FallbackAuthorizeFilter::class]);
})->throws(InvalidFilterException::class, 'cannot have both #[Fallback] and #[Authorize]');

it('reports a fallback that cannot be cast as a setup error', function (): void {
    PlainBranch::query()->filter([], [BadFallbackTypeFilter::class]);
})->throws(InvalidFilterException::class, 'The #[Fallback] value of filter '.BadFallbackTypeFilter::class.'::page() is invalid: The [page] filter expects int; string given.');

it('reports a fallback that fails its rules as a setup error', function (): void {
    PlainBranch::query()->filter([], [BadFallbackRuleFilter::class]);
})->throws(InvalidFilterException::class, 'The #[Fallback] value of filter '.BadFallbackRuleFilter::class.'::limit() is invalid');

it('does not use an invalid fallback while the key is present', function (): void {
    expect(ids(PlainBranch::query()->filter(['page' => '2'], [BadFallbackTypeFilter::class])))->toBe([1, 2, 3, 4, 5]);
});
