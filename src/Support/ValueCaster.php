<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Support;

use BackedEnum;
use Pharaonic\Laravel\Filterable\Data\FilterDefinition;
use Pharaonic\Laravel\Filterable\Exceptions\InvalidFilterValueException;

/**
 * Turns a raw input value into the type a filter method expects.
 *
 * @internal
 */
final class ValueCaster
{
    private const TRUE = ['1', 'true', 'yes', 'on'];

    private const FALSE = ['0', 'false', 'no', 'off'];

    /**
     * The value to validate: the cast scalar, or the backing value for an enum.
     *
     * @throws InvalidFilterValueException
     */
    public function scalar(FilterDefinition $definition, mixed $value): mixed
    {
        if ($value === null) {
            if ($definition->nullable) {
                return null;
            }

            throw $this->invalid($definition, $value);
        }

        if ($definition->enum !== null && $value instanceof $definition->enum) {
            return $value->value;
        }

        $cast = match ($definition->type) {
            null => $value,
            'string' => $this->toString($value),
            'int' => $this->toInt($value),
            'float' => $this->toFloat($value),
            'bool' => $this->toBool($value),
            'array' => is_array($value) ? $value : null,
        };

        if ($cast === null) {
            throw $this->invalid($definition, $value);
        }

        return $cast;
    }

    /**
     * The value to pass to the filter method: the scalar, or the hydrated enum case.
     *
     * @throws InvalidFilterValueException
     */
    public function hydrate(FilterDefinition $definition, mixed $scalar, mixed $raw): mixed
    {
        if ($definition->enum === null || $scalar === null) {
            return $scalar;
        }

        $case = is_int($scalar) || is_string($scalar) ? $definition->enum::tryFrom($scalar) : null;

        if ($case === null) {
            throw $this->invalid($definition, $raw);
        }

        return $case;
    }

    private function toString(mixed $value): ?string
    {
        return match (true) {
            is_string($value) => $value,
            is_int($value), is_float($value) => (string) $value,
            is_bool($value) => $value ? '1' : '0',
            default => null,
        };
    }

    private function toInt(mixed $value): ?int
    {
        if (is_int($value)) {
            return $value;
        }

        if (! is_string($value) || preg_match('/\A[+-]?\d+\z/', $value) !== 1) {
            return null;
        }

        $int = filter_var($value, FILTER_VALIDATE_INT);

        return is_int($int) ? $int : null;
    }

    private function toFloat(mixed $value): ?float
    {
        return match (true) {
            is_float($value), is_int($value) => (float) $value,
            is_string($value) && is_numeric($value) => (float) $value,
            default => null,
        };
    }

    private function toBool(mixed $value): ?bool
    {
        if (is_bool($value)) {
            return $value;
        }

        if (is_int($value)) {
            return match ($value) {
                1 => true,
                0 => false,
                default => null,
            };
        }

        if (! is_string($value)) {
            return null;
        }

        $value = strtolower($value);

        return match (true) {
            in_array($value, self::TRUE, true) => true,
            in_array($value, self::FALSE, true) => false,
            default => null,
        };
    }

    private function invalid(FilterDefinition $definition, mixed $value): InvalidFilterValueException
    {
        return InvalidFilterValueException::make('invalid_value', [
            'key' => $definition->key,
            'expected' => $this->expected($definition),
            'received' => get_debug_type($value),
        ], [
            'filter' => $definition->name(),
            'value' => $this->describe($value),
        ]);
    }

    private function expected(FilterDefinition $definition): string
    {
        if ($definition->enum !== null) {
            $values = array_map(
                static fn (BackedEnum $case): string => (string) $case->value,
                $definition->enum::cases()
            );

            $expected = InvalidFilterValueException::translate('one_of', ['values' => implode(', ', $values)]);
        } else {
            $expected = $definition->type ?? 'mixed';
        }

        return $definition->nullable
            ? InvalidFilterValueException::translate('nullable', ['type' => $expected])
            : $expected;
    }

    private function describe(mixed $value): string
    {
        return match (true) {
            $value === null => 'null',
            is_bool($value) => 'bool '.($value ? 'true' : 'false'),
            is_string($value) => 'string "'.(mb_strlen($value) > 50 ? mb_substr($value, 0, 50).'…' : $value).'"',
            is_int($value), is_float($value) => get_debug_type($value).' '.$value,
            default => get_debug_type($value),
        };
    }
}
