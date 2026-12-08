<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Actions;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Container\Container;
use Illuminate\Contracts\Auth\Access\Gate;
use Illuminate\Contracts\Validation\Factory as ValidationFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;
use Pharaonic\Laravel\Filterable\Data\FilterDefinition;
use Pharaonic\Laravel\Filterable\Exceptions\DuplicateFilterException;
use Pharaonic\Laravel\Filterable\Exceptions\InvalidFilterException;
use Pharaonic\Laravel\Filterable\Exceptions\InvalidFilterValueException;
use Pharaonic\Laravel\Filterable\Support\FilterResolver;
use Pharaonic\Laravel\Filterable\Support\InputResolver;
use Pharaonic\Laravel\Filterable\Support\ValueCaster;

/**
 * Applies the filters of one filter() call: every filter whose key is present,
 * or that has a fallback, is cast, validated, authorized, then called.
 *
 * @internal
 */
final class ApplyFiltersAction
{
    public function __construct(
        private readonly FilterResolver $resolver,
        private readonly InputResolver $inputs,
        private readonly ValueCaster $caster,
    ) {}

    /**
     * @param  Builder<Model>  $query
     * @param  array<mixed>  $filters  Runtime filter classes, run after the model's.
     * @return Builder<Model>
     *
     * @throws InvalidFilterException
     * @throws DuplicateFilterException
     * @throws InvalidFilterValueException
     * @throws ValidationException
     * @throws AuthorizationException
     */
    public function handle(Builder $query, Model $model, mixed $input = null, array $filters = []): Builder
    {
        $input = $this->inputs->normalize($input);

        foreach ($this->resolver->resolve($query, $model, $filters) as $definition) {
            $resolved = $this->inputs->resolve($input, $definition->source, $definition->key);

            if ($resolved->found) {
                $this->run($definition, $resolved->value);
            } elseif ($definition->hasFallback) {
                $this->runFallback($definition);
            }
        }

        return $query;
    }

    private function run(FilterDefinition $definition, mixed $raw): void
    {
        if ($definition->presence) {
            $this->authorize($definition);
            $definition->filter->{$definition->method}();

            return;
        }

        $scalar = $this->caster->scalar($definition, $raw);
        $value = $this->caster->hydrate($definition, $scalar, $raw);

        $this->validate($definition, $scalar);
        $this->authorize($definition);

        $definition->filter->{$definition->method}($value);
    }

    /**
     * A fallback that cannot be cast or fails its rules is a mistake in the filter class,
     * not in the request.
     */
    private function runFallback(FilterDefinition $definition): void
    {
        try {
            $scalar = $this->caster->scalar($definition, $definition->fallback);
            $value = $this->caster->hydrate($definition, $scalar, $definition->fallback);
            $this->validate($definition, $scalar);
        } catch (InvalidFilterValueException|ValidationException $exception) {
            throw InvalidFilterException::make('invalid_fallback', [
                'filter' => $definition->name(),
                'reason' => $exception->getMessage(),
            ]);
        }

        $definition->filter->{$definition->method}($value);
    }

    private function validate(FilterDefinition $definition, mixed $value): void
    {
        if ($definition->rules === null) {
            return;
        }

        /** @var ValidationFactory $factory */
        $factory = Container::getInstance()->make(ValidationFactory::class);

        // An escaped dot keeps a key such as "a.b" from being read as a nested field.
        $field = str_replace('.', '\.', $definition->key);

        if (! is_array($definition->rules)) {
            $factory->make([$definition->key => $value], [$field => $definition->rules])->validate();

            return;
        }

        $own = [];
        $children = [];

        foreach ($definition->rules as $name => $rule) {
            // A named entry holds the rules of a child key of an array value.
            if (is_string($name)) {
                $children[$field.'.'.$name] = $rule;
            } else {
                $own[] = $rule;
            }
        }

        $factory->make([$definition->key => $value], [$field => $own] + $children)->validate();
    }

    private function authorize(FilterDefinition $definition): void
    {
        if ($definition->ability === null) {
            return;
        }

        /** @var Gate $gate */
        $gate = Container::getInstance()->make(Gate::class);
        $gate->authorize($definition->ability, $definition->arguments);
    }
}
