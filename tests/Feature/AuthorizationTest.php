<?php

declare(strict_types=1);

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\GuardedFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Models\Branch;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Models\PlainBranch;

function allow(string $ability, bool $allowed, ?array &$arguments = null): void
{
    Gate::define($ability, function (?Authenticatable $user, mixed ...$given) use ($allowed, &$arguments): bool {
        $arguments = $given;

        return $allowed;
    });
}

it('runs an allowed filter', function (): void {
    allow('filter-country', true);

    PlainBranch::query()->filter(['country' => '10'], [GuardedFilter::class]);

    expect($this->recorder()->calls)->toBe(['country' => [10]]);
});

it('throws the authorization exception for a denied filter', function (): void {
    allow('filter-country', false);

    expect(fn () => PlainBranch::query()->filter(['country' => '10'], [GuardedFilter::class]))
        ->toThrow(AuthorizationException::class);

    expect($this->recorder()->calls)->toBe([]);
});

it('does not check an absent filter', function (): void {
    $checked = false;
    Gate::define('filter-country', function (?Authenticatable $user) use (&$checked): bool {
        $checked = true;

        return false;
    });

    PlainBranch::query()->filter(['other' => 1], [GuardedFilter::class]);

    expect($checked)->toBeFalse();
});

it('authorizes a presence filter', function (): void {
    allow('filter-roots', true);
    PlainBranch::query()->filter(['roots' => ''], [GuardedFilter::class]);

    expect($this->recorder()->calls)->toBe(['roots' => []]);

    allow('filter-roots', false);

    expect(fn () => PlainBranch::query()->filter(['roots' => ''], [GuardedFilter::class]))
        ->toThrow(AuthorizationException::class);
});

it('passes static arguments to the Gate', function (): void {
    allow('filter-scoped', true, $arguments);

    PlainBranch::query()->filter(['scoped' => 1], [GuardedFilter::class]);

    expect($arguments)->toBe([Branch::class]);
});

it('validates before it authorizes', function (): void {
    allow('filter-limited', false);

    expect(fn () => PlainBranch::query()->filter(['limited' => 9], [GuardedFilter::class]))
        ->toThrow(ValidationException::class);

    expect(fn () => PlainBranch::query()->filter(['limited' => 1], [GuardedFilter::class]))
        ->toThrow(AuthorizationException::class);
});

it('renders a denied filter as a 403 response', function (): void {
    allow('filter-country', false);
    Route::get('branches', fn () => ids(PlainBranch::query()->filter(null, [GuardedFilter::class])));

    $this->getJson('branches?country=10')->assertForbidden();
});
