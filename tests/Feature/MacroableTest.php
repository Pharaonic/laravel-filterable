<?php

declare(strict_types=1);

use Pharaonic\Laravel\Filterable\BaseFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\HelperFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\MacroFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Mixins\FilterMixin;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Models\PlainBranch;

it('runs a macro bound to the filter, with access to the builder', function (): void {
    BaseFilter::macro('applyCountry', function (int $id): void {
        /** @var BaseFilter $this */
        $this->builder->where('country_id', $id);
    });

    expect(ids(PlainBranch::query()->filter(['country' => '20'], [MacroFilter::class])))->toBe([4, 5]);
});

it('adds the public and protected methods of a mixin', function (): void {
    BaseFilter::mixin(new FilterMixin);

    expect(BaseFilter::hasMacro('applyStatus'))->toBeTrue()
        ->and(BaseFilter::hasMacro('applyKind'))->toBeTrue()
        ->and(ids(PlainBranch::query()->filter(['status' => '0', 'kind' => 'sub'], [MacroFilter::class])))->toBe([5]);
});

it('keeps existing macros when a mixin does not replace them', function (): void {
    BaseFilter::macro('applyStatus', function (int $status): void {
        /** @var BaseFilter $this */
        $this->builder->where('status', '!=', $status);
    });
    BaseFilter::mixin(new FilterMixin, false);

    expect(ids(PlainBranch::query()->filter(['status' => '0'], [MacroFilter::class])))->toBe([1, 2, 4]);
});

it('shares macros registered on any filter class', function (): void {
    MacroFilter::macro('applyCountry', function (int $id): void {
        /** @var BaseFilter $this */
        $this->builder->where('country_id', $id);
    });

    expect(BaseFilter::hasMacro('applyCountry'))->toBeTrue()
        ->and(HelperFilter::hasMacro('applyCountry'))->toBeTrue();
});

it('never exposes a macro as a filter', function (): void {
    BaseFilter::macro('blank', function (): void {});
    BaseFilter::macro('country_id', function (): void {});

    expect(ids(PlainBranch::query()->filter(['country_id' => '20', 'blank' => 'x'], [HelperFilter::class])))
        ->toBe([1, 2, 3, 4, 5]);
});

it('throws for a helper that is neither a method nor a macro', function (): void {
    PlainBranch::query()->filter(['country' => '20'], [MacroFilter::class]);
})->throws(BadMethodCallException::class, 'applyCountry does not exist');
