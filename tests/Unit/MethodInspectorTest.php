<?php

declare(strict_types=1);

use Pharaonic\Laravel\Filterable\BaseFilter;
use Pharaonic\Laravel\Filterable\Data\FilterDefinition;
use Pharaonic\Laravel\Filterable\Enums\Source;
use Pharaonic\Laravel\Filterable\Exceptions\InvalidFilterException;
use Pharaonic\Laravel\Filterable\Support\MethodInspector;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Enums\BranchKind;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Enums\BranchStatus;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\CastingFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\DiscoveryFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\EnumFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\GuardedFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\Invalid\BuilderAndValueFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\Invalid\BuilderParameterFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\Invalid\EmptyKeyFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\Invalid\ObjectTypeFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\Invalid\PureEnumFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\Invalid\TwoParameterFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\Invalid\UnionTypeFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\Invalid\VariadicFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\SourceFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Models\Branch;

/**
 * @param  class-string<BaseFilter>  $class
 * @return array<string, FilterDefinition>
 */
function inspect(string $class): array
{
    $definitions = app(MethodInspector::class)->inspect(app($class));

    return collect($definitions)->keyBy('method')->all();
}

it('exposes only public methods written in the filter class', function (): void {
    expect(array_keys(inspect(DiscoveryFilter::class)))->toBe(['exposed', 'presence']);
});

it('ignores protected, private, static, magic, inherited, trait and BaseFilter methods', function (): void {
    $methods = array_keys(inspect(DiscoveryFilter::class));

    foreach (['helper', 'secret', 'make', '__construct', '__destruct', '__invoke', 'inherited', 'fromTrait', 'setBuilder', 'applySearch', 'applySort'] as $method) {
        expect($methods)->not->toContain($method);
    }
});

it('keeps the declaration order', function (): void {
    expect(array_keys(inspect(CastingFilter::class)))
        ->toBe(['text', 'number', 'decimal', 'flag', 'items', 'optional', 'anything', 'whatever', 'present']);
});

it('accepts presence filters and one-parameter filters', function (): void {
    $definitions = inspect(CastingFilter::class);

    expect($definitions['present']->presence)->toBeTrue()
        ->and($definitions['text']->presence)->toBeFalse();
});

it('reads each supported value type', function (): void {
    $definitions = inspect(CastingFilter::class);

    expect($definitions['text']->type)->toBe('string')
        ->and($definitions['number']->type)->toBe('int')
        ->and($definitions['decimal']->type)->toBe('float')
        ->and($definitions['flag']->type)->toBe('bool')
        ->and($definitions['items']->type)->toBe('array')
        ->and($definitions['anything']->type)->toBeNull()
        ->and($definitions['whatever']->type)->toBeNull()
        ->and($definitions['optional']->nullable)->toBeTrue()
        ->and($definitions['number']->nullable)->toBeFalse()
        ->and($definitions['anything']->nullable)->toBeTrue();
});

it('reads backed enums with their backing type', function (): void {
    $definitions = inspect(EnumFilter::class);

    expect($definitions['status']->enum)->toBe(BranchStatus::class)
        ->and($definitions['status']->type)->toBe('int')
        ->and($definitions['kind']->enum)->toBe(BranchKind::class)
        ->and($definitions['kind']->type)->toBe('string')
        ->and($definitions['maybeStatus']->nullable)->toBeTrue();
});

it('maps method names to snake_case keys from any source', function (): void {
    $definitions = inspect(EnumFilter::class);

    expect($definitions['maybeStatus']->key)->toBe('maybe_status')
        ->and($definitions['maybeStatus']->source)->toBe(Source::Any);
});

it('reads #[From], #[Validate] and #[Authorize]', function (): void {
    $sources = inspect(SourceFilter::class);
    $guarded = inspect(GuardedFilter::class);

    expect($sources['countryId']->key)->toBe('country')
        ->and($sources['countryId']->source)->toBe(Source::Query)
        ->and($sources['tenantId']->key)->toBe('X-Tenant-ID')
        ->and($sources['tenantId']->source)->toBe(Source::Header)
        ->and($guarded['state']->rules)->toBe(['string', 'in:active,inactive'])
        ->and($guarded['scoped']->ability)->toBe('filter-scoped')
        ->and($guarded['scoped']->arguments)->toBe([Branch::class])
        ->and($guarded['state']->ability)->toBeNull();
});

it('rejects invalid filter methods', function (string $class, string $message): void {
    expect(fn () => inspect($class))->toThrow(InvalidFilterException::class, $message);
})->with([
    'two parameters' => [TwoParameterFilter::class, 'must accept at most one value parameter; 2 given'],
    'builder parameter' => [BuilderParameterFilter::class, 'must not accept the query builder; use $this->builder instead'],
    'builder and value' => [BuilderAndValueFilter::class, 'must not accept the query builder'],
    'union type' => [UnionTypeFilter::class, 'unsupported value type [string|int]'],
    'object type' => [ObjectTypeFilter::class, 'unsupported value type [DateTimeInterface]'],
    'variadic' => [VariadicFilter::class, 'unsupported value type [...string]'],
    'pure enum' => [PureEnumFilter::class, 'unsupported value type [Pharaonic\Laravel\Filterable\Tests\Fixtures\Enums\Weekday]'],
    'empty key' => [EmptyKeyFilter::class, 'must not use an empty input key'],
]);

it('names the filter class and method in its messages', function (): void {
    expect(fn () => inspect(TwoParameterFilter::class))
        ->toThrow(InvalidFilterException::class, TwoParameterFilter::class.'::status()');
});
