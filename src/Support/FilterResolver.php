<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Support;

use Illuminate\Container\Container;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Pharaonic\Laravel\Filterable\Attributes\UseFilters;
use Pharaonic\Laravel\Filterable\BaseFilter;
use Pharaonic\Laravel\Filterable\Data\FilterDefinition;
use Pharaonic\Laravel\Filterable\Exceptions\DuplicateFilterException;
use Pharaonic\Laravel\Filterable\Exceptions\InvalidFilterException;
use ReflectionClass;

/**
 * Builds the active filters of one filter() call: the model's, then the runtime ones.
 *
 * @internal
 */
final class FilterResolver
{
    public function __construct(
        private readonly MethodInspector $inspector,
    ) {}

    /**
     * @param  Builder<Model>  $query
     * @param  array<mixed>  $runtime  Filter classes passed to filter().
     * @return list<FilterDefinition>
     *
     * @throws InvalidFilterException
     * @throws DuplicateFilterException
     */
    public function resolve(Builder $query, Model $model, array $runtime = []): array
    {
        $classes = [...$this->declared($model), ...array_values($runtime)];
        $definitions = [];
        $keys = [];
        $seen = [];

        foreach ($classes as $class) {
            $class = $this->guard($class);

            if (isset($seen[$class])) {
                throw DuplicateFilterException::make('duplicate_class', ['class' => $class]);
            }

            $seen[$class] = true;

            foreach ($this->inspector->inspect($this->instantiate($class, $query)) as $definition) {
                if (isset($keys[$definition->key])) {
                    throw DuplicateFilterException::make('duplicate_key', [
                        'first' => $keys[$definition->key]->name(),
                        'second' => $definition->name(),
                        'key' => $definition->key,
                    ]);
                }

                $keys[$definition->key] = $definition;
                $definitions[] = $definition;
            }
        }

        return $definitions;
    }

    /**
     * The classes of the nearest #[UseFilters] in the model's class hierarchy.
     *
     * @return list<string>
     */
    private function declared(Model $model): array
    {
        for ($class = new ReflectionClass($model); $class !== false; $class = $class->getParentClass()) {
            $attributes = $class->getAttributes(UseFilters::class);

            if ($attributes !== []) {
                return $attributes[0]->newInstance()->filters;
            }
        }

        return [];
    }

    /**
     * @return class-string<BaseFilter>
     */
    private function guard(mixed $class): string
    {
        if (! is_string($class) || ! class_exists($class)) {
            throw InvalidFilterException::make('class_not_found', [
                'class' => is_string($class) ? $class : get_debug_type($class),
            ]);
        }

        if (! is_subclass_of($class, BaseFilter::class) || (new ReflectionClass($class))->isAbstract()) {
            throw InvalidFilterException::make('not_a_filter', ['class' => $class, 'base' => BaseFilter::class]);
        }

        return $class;
    }

    /**
     * @param  class-string<BaseFilter>  $class
     * @param  Builder<Model>  $query
     */
    private function instantiate(string $class, Builder $query): BaseFilter
    {
        /** @var BaseFilter $filter */
        $filter = Container::getInstance()->make($class);
        $filter->setBuilder($query);

        return $filter;
    }
}
