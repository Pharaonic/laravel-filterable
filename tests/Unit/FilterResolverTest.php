<?php

declare(strict_types=1);

use Pharaonic\Laravel\Filterable\Exceptions\DuplicateFilterException;
use Pharaonic\Laravel\Filterable\Exceptions\InvalidFilterException;
use Pharaonic\Laravel\Filterable\Support\FilterResolver;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\AbstractFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\AdminBranchFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\BranchFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\CastingFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\LocationFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\NotAFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Models\Branch;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Models\EmptyFiltersBranch;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Models\HeadOffice;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Models\PlainBranch;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Recorder;

/**
 * @param  array<mixed>  $runtime
 * @return list<string>
 */
function resolvedFilters(Illuminate\Database\Eloquent\Model $model, array $runtime = []): array
{
    $definitions = app(FilterResolver::class)->resolve($model->newQuery(), $model, $runtime);

    return array_map(fn ($definition): string => class_basename($definition->filter).'::'.$definition->method, $definitions);
}

it('runs model filters in declaration order, then runtime filters', function (): void {
    expect(resolvedFilters(new Branch, [AdminBranchFilter::class]))->toBe([
        'BranchFilter::ids', 'BranchFilter::search', 'BranchFilter::status', 'BranchFilter::kind',
        'BranchFilter::createdFrom', 'BranchFilter::createdTo', 'BranchFilter::sort',
        'LocationFilter::countryId', 'LocationFilter::parentId', 'LocationFilter::parents', 'LocationFilter::active',
        'AdminBranchFilter::inactive',
    ]);
});

it('uses the nearest #[UseFilters] of the model hierarchy', function (): void {
    expect(resolvedFilters(new HeadOffice))->toBe(resolvedFilters(new Branch));
});

it('has no filters without a declaration or runtime classes', function (): void {
    expect(resolvedFilters(new PlainBranch))->toBe([])
        ->and(resolvedFilters(new EmptyFiltersBranch))->toBe([]);
});

it('accepts runtime filters only', function (): void {
    expect(resolvedFilters(new PlainBranch, [AdminBranchFilter::class]))->toBe(['AdminBranchFilter::inactive']);
});

it('resolves filters through the container and binds the query to each', function (): void {
    $query = Branch::query();
    $definitions = app(FilterResolver::class)->resolve($query, $query->getModel(), [CastingFilter::class]);
    $builder = new ReflectionProperty(Pharaonic\Laravel\Filterable\BaseFilter::class, 'builder');
    $recorder = new ReflectionProperty(CastingFilter::class, 'recorder');

    foreach ($definitions as $definition) {
        expect($builder->getValue($definition->filter))->toBe($query);
    }

    expect($recorder->getValue(end($definitions)->filter))->toBe(app(Recorder::class));
});

it('rejects classes that are not filters', function (mixed $class, string $message): void {
    expect(fn () => resolvedFilters(new PlainBranch, [$class]))->toThrow(InvalidFilterException::class, $message);
})->with([
    'missing class' => ['App\Filters\Missing', 'Filter class [App\Filters\Missing] does not exist.'],
    'not a string' => [42, 'Filter class [int] does not exist.'],
    'not a BaseFilter' => [NotAFilter::class, 'must be a concrete class that extends Pharaonic\Laravel\Filterable\BaseFilter'],
    'abstract filter' => [AbstractFilter::class, 'must be a concrete class'],
]);

it('rejects a class registered twice', function (): void {
    expect(fn () => resolvedFilters(new Branch, [BranchFilter::class]))
        ->toThrow(DuplicateFilterException::class, 'Filter class ['.BranchFilter::class.'] is registered more than once.');

    expect(fn () => resolvedFilters(new PlainBranch, [LocationFilter::class, LocationFilter::class]))
        ->toThrow(DuplicateFilterException::class);
});
