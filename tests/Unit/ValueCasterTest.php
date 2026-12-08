<?php

declare(strict_types=1);

use Pharaonic\Laravel\Filterable\Data\FilterDefinition;
use Pharaonic\Laravel\Filterable\Enums\Source;
use Pharaonic\Laravel\Filterable\Exceptions\InvalidFilterValueException;
use Pharaonic\Laravel\Filterable\Support\ValueCaster;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Enums\BranchKind;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Enums\BranchStatus;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\CastingFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Recorder;

/**
 * @param  'string'|'int'|'float'|'bool'|'array'|null  $type
 * @param  class-string<BackedEnum>|null  $enum
 */
function definition(?string $type, bool $nullable = false, ?string $enum = null): FilterDefinition
{
    return new FilterDefinition(
        new CastingFilter(new Recorder),
        'value',
        'value',
        Source::Any,
        false,
        $type,
        $nullable,
        $enum,
        null,
        null,
        [],
    );
}

function cast(FilterDefinition $definition, mixed $value): mixed
{
    $caster = new ValueCaster;

    return $caster->hydrate($definition, $caster->scalar($definition, $value), $value);
}

it('casts accepted values', function (?string $type, mixed $value, mixed $expected): void {
    expect(cast(definition($type), $value))->toBe($expected);
})->with([
    'string from string' => ['string', 'cairo', 'cairo'],
    'string from empty string' => ['string', '', ''],
    'string from int' => ['string', 5, '5'],
    'string from float' => ['string', 1.5, '1.5'],
    'string from bool' => ['string', true, '1'],
    'int from int' => ['int', 7, 7],
    'int from string' => ['int', '1', 1],
    'int from negative string' => ['int', '-5', -5],
    'int from zero string' => ['int', '0', 0],
    'int from signed string' => ['int', '+3', 3],
    'float from float' => ['float', 1.5, 1.5],
    'float from int' => ['float', 2, 2.0],
    'float from string' => ['float', '2.75', 2.75],
    'float from exponent' => ['float', '1e3', 1000.0],
    'array from array' => ['array', ['a', 'b'], ['a', 'b']],
    'array from empty array' => ['array', [], []],
    'untyped keeps the value' => [null, ['x' => 1], ['x' => 1]],
]);

it('casts boolean variants', function (mixed $value, bool $expected): void {
    expect(cast(definition('bool'), $value))->toBe($expected);
})->with([
    [true, true], [1, true], ['1', true], ['true', true], ['TRUE', true], ['yes', true], ['On', true],
    [false, false], [0, false], ['0', false], ['false', false], ['False', false], ['no', false], ['OFF', false],
]);

it('rejects values that cannot become the type', function (string $type, mixed $value): void {
    expect(fn () => cast(definition($type), $value))->toThrow(InvalidFilterValueException::class);
})->with([
    'string from array' => ['string', ['a']],
    'string from object' => ['string', new stdClass],
    'int from decimal string' => ['int', '1.5'],
    'int from text' => ['int', 'abc'],
    'int from empty string' => ['int', ''],
    'int from padded string' => ['int', ' 1'],
    'int from float' => ['int', 1.0],
    'int from array' => ['int', []],
    'int from bool' => ['int', true],
    'int beyond PHP_INT_MAX' => ['int', '99999999999999999999'],
    'float from text' => ['float', 'abc'],
    'float from array' => ['float', [1]],
    'bool from text' => ['bool', 'maybe'],
    'bool from two' => ['bool', 2],
    'bool from empty string' => ['bool', ''],
    'bool from array' => ['bool', []],
    'array from string' => ['array', 'a,b'],
    'array from int' => ['array', 1],
]);

it('passes null only to nullable parameters', function (): void {
    expect(cast(definition('int', true), null))->toBeNull()
        ->and(cast(definition(null, true), null))->toBeNull()
        ->and(fn () => cast(definition('int'), null))->toThrow(InvalidFilterValueException::class);
});

it('hydrates backed enums', function (): void {
    expect(cast(definition('int', false, BranchStatus::class), 1))->toBe(BranchStatus::Active)
        ->and(cast(definition('int', false, BranchStatus::class), '0'))->toBe(BranchStatus::Inactive)
        ->and(cast(definition('string', false, BranchKind::class), 'sub'))->toBe(BranchKind::Sub)
        ->and(cast(definition('int', false, BranchStatus::class), BranchStatus::Active))->toBe(BranchStatus::Active)
        ->and(cast(definition('int', true, BranchStatus::class), null))->toBeNull();
});

it('returns the backing value for validation', function (): void {
    $caster = new ValueCaster;

    expect($caster->scalar(definition('int', false, BranchStatus::class), '1'))->toBe(1)
        ->and($caster->scalar(definition('int', false, BranchStatus::class), BranchStatus::Inactive))->toBe(0);
});

it('rejects values without an enum case', function (mixed $value): void {
    expect(fn () => cast(definition('int', false, BranchStatus::class), $value))->toThrow(InvalidFilterValueException::class);
})->with([['2'], ['active'], ['1.0'], [[]], [BranchKind::Main]]);

it('names only the key and the types in its message', function (): void {
    expect(fn () => cast(definition('int', false, BranchStatus::class), '9'))->toThrow(
        InvalidFilterValueException::class,
        'The [value] filter expects one of 0, 1; string given.'
    );

    expect(fn () => cast(definition('bool', true), 'maybe'))->toThrow(
        InvalidFilterValueException::class,
        'The [value] filter expects bool or null; string given.'
    );

    expect(fn () => cast(definition('array'), new stdClass))->toThrow(
        InvalidFilterValueException::class,
        'The [value] filter expects array; stdClass given.'
    );
});

it('keeps the filter method and the value in its context', function (): void {
    try {
        cast(definition('int'), str_repeat('x', 60));
    } catch (InvalidFilterValueException $exception) {
        expect($exception->getMessage())->not->toContain(CastingFilter::class)
            ->and($exception->getMessage())->not->toContain('xxx')
            ->and($exception->context())->toBe([
                'filter' => CastingFilter::class.'::value()',
                'value' => 'string "'.str_repeat('x', 50).'…"',
            ]);

        return;
    }

    $this->fail('No exception was thrown.');
});

it('is a 422 HTTP exception', function (): void {
    try {
        cast(definition('int'), 'abc');
    } catch (InvalidFilterValueException $exception) {
        expect($exception->getStatusCode())->toBe(422);

        return;
    }

    $this->fail('No exception was thrown.');
});
