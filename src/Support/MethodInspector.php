<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Support;

use BackedEnum;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Pharaonic\Laravel\Filterable\Attributes\Authorize;
use Pharaonic\Laravel\Filterable\Attributes\Fallback;
use Pharaonic\Laravel\Filterable\Attributes\From;
use Pharaonic\Laravel\Filterable\Attributes\Validate;
use Pharaonic\Laravel\Filterable\BaseFilter;
use Pharaonic\Laravel\Filterable\Data\FilterDefinition;
use Pharaonic\Laravel\Filterable\Exceptions\InvalidFilterException;
use ReflectionClass;
use ReflectionEnum;
use ReflectionMethod;
use ReflectionNamedType;
use ReflectionParameter;

/**
 * Turns the public methods declared on a filter class into filter definitions.
 *
 * @internal
 */
final class MethodInspector
{
    private const SCALAR_TYPES = ['string', 'int', 'float', 'bool', 'array'];

    /**
     * @return list<FilterDefinition>
     *
     * @throws InvalidFilterException
     */
    public function inspect(BaseFilter $filter): array
    {
        $class = new ReflectionClass($filter);
        $definitions = [];

        foreach ($class->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
            if ($this->isExposed($class, $method)) {
                $definitions[] = $this->define($filter, $method);
            }
        }

        return $definitions;
    }

    /**
     * A filter is a public, non-static, non-magic method written in the filter class itself:
     * inherited and trait methods are never exposed.
     *
     * @param  ReflectionClass<BaseFilter>  $class
     */
    private function isExposed(ReflectionClass $class, ReflectionMethod $method): bool
    {
        return $method->getDeclaringClass()->getName() === $class->getName()
            && ! $method->isStatic()
            && ! $method->isAbstract()
            && ! str_starts_with($method->getName(), '__')
            && $method->getFileName() === $class->getFileName()
            && $method->getStartLine() >= $class->getStartLine()
            && $method->getEndLine() <= $class->getEndLine();
    }

    private function define(BaseFilter $filter, ReflectionMethod $method): FilterDefinition
    {
        $name = $filter::class.'::'.$method->getName().'()';
        $parameters = $method->getParameters();

        if (count($parameters) > 1) {
            throw InvalidFilterException::make(
                $this->acceptsBuilder($parameters[0]) ? 'builder_parameter' : 'too_many_parameters',
                ['filter' => $name, 'count' => count($parameters)]
            );
        }

        [$type, $nullable, $enum] = $parameters === [] ? [null, true, null] : $this->valueType($name, $parameters[0]);

        $from = $this->attribute($method, From::class) ?? new From;
        $validate = $this->attribute($method, Validate::class);
        $authorize = $this->attribute($method, Authorize::class);
        $fallback = $this->attribute($method, Fallback::class);
        $key = $from->key ?? Str::snake($method->getName());

        if (trim($key) === '') {
            throw InvalidFilterException::make('empty_key', ['filter' => $name]);
        }

        if ($fallback !== null && $parameters === []) {
            throw InvalidFilterException::make('fallback_presence', ['filter' => $name]);
        }

        if ($fallback !== null && $authorize !== null) {
            throw InvalidFilterException::make('fallback_authorize', ['filter' => $name]);
        }

        return new FilterDefinition(
            filter: $filter,
            method: $method->getName(),
            key: $key,
            source: $from->source,
            presence: $parameters === [],
            type: $type,
            nullable: $nullable,
            enum: $enum,
            rules: $validate?->rules,
            ability: $authorize?->ability,
            arguments: $authorize === null ? [] : $authorize->arguments,
            hasFallback: $fallback !== null,
            fallback: $fallback?->value,
        );
    }

    /**
     * @return array{0: 'string'|'int'|'float'|'bool'|'array'|null, 1: bool, 2: class-string<BackedEnum>|null}
     */
    private function valueType(string $name, ReflectionParameter $parameter): array
    {
        if ($this->acceptsBuilder($parameter)) {
            throw InvalidFilterException::make('builder_parameter', ['filter' => $name]);
        }

        $type = $parameter->getType();

        if (! $parameter->isVariadic()) {
            if ($type === null || ($type instanceof ReflectionNamedType && $type->getName() === 'mixed')) {
                return [null, true, null];
            }

            if ($type instanceof ReflectionNamedType) {
                $typeName = $type->getName();

                foreach (self::SCALAR_TYPES as $scalar) {
                    if ($typeName === $scalar) {
                        return [$scalar, $type->allowsNull(), null];
                    }
                }

                if (is_subclass_of($typeName, BackedEnum::class)) {
                    return [$this->backingType($typeName), $type->allowsNull(), $typeName];
                }
            }
        }

        throw InvalidFilterException::make('unsupported_type', [
            'filter' => $name,
            'type' => ($parameter->isVariadic() ? '...' : '').($type ?? 'mixed'),
        ]);
    }

    /**
     * @param  class-string<BackedEnum>  $enum
     * @return 'string'|'int'
     */
    private function backingType(string $enum): string
    {
        $backing = (string) (new ReflectionEnum($enum))->getBackingType();

        return $backing === 'int' ? 'int' : 'string';
    }

    private function acceptsBuilder(ReflectionParameter $parameter): bool
    {
        $type = $parameter->getType();

        return $type instanceof ReflectionNamedType
            && ! $type->isBuiltin()
            && is_a($type->getName(), Builder::class, true);
    }

    /**
     * @template T of object
     *
     * @param  class-string<T>  $attribute
     * @return T|null
     */
    private function attribute(ReflectionMethod $method, string $attribute): ?object
    {
        $attributes = $method->getAttributes($attribute);

        return $attributes === [] ? null : $attributes[0]->newInstance();
    }
}
