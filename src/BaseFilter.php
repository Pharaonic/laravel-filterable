<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Traits\Macroable;

/**
 * Base class of every filter class.
 *
 * Each public, non-static method declared on the filter class itself is a filter.
 * Filter methods change the query through $this->builder.
 *
 * Macros and mixins add helpers to every filter class; they are never filters.
 */
abstract class BaseFilter
{
    use Macroable;

    /**
     * The query being filtered.
     *
     * @var Builder<Model>
     */
    protected Builder $builder;

    /**
     * Bind the query being filtered. Called by the package before any filter runs.
     *
     * @param  Builder<Model>  $builder
     *
     * @internal
     */
    final public function setBuilder(Builder $builder): void
    {
        $this->builder = $builder;
    }

    /**
     * Match the value against any of the given columns with LIKE.
     *
     * Does nothing when the value is blank or no column is given. The value stays a
     * binding; "%" and "_" in it keep their LIKE meaning.
     *
     * @param  array<int, string>  $columns  Columns chosen by the filter, never by the request.
     */
    protected function applySearch(string $value, array $columns): void
    {
        $value = trim($value);

        if ($value === '' || $columns === []) {
            return;
        }

        $this->builder->where(function (Builder $query) use ($value, $columns): void {
            foreach ($columns as $column) {
                $query->orWhere($column, 'like', '%'.$value.'%');
            }
        });
    }

    /**
     * Sort by a comma-separated list such as "-created_at,name".
     *
     * A leading "-" sorts descending. Names that are not allowed are ignored,
     * so request input never becomes a column name, and each name sorts once.
     *
     * @param  array<int|string, string>  $allowed  Allowed names, or name => column.
     */
    protected function applySort(string $value, array $allowed): void
    {
        $columns = [];

        foreach ($allowed as $name => $column) {
            $columns[is_int($name) ? $column : $name] = $column;
        }

        $sorted = [];

        foreach (explode(',', $value) as $segment) {
            $segment = trim($segment);
            $descending = str_starts_with($segment, '-');
            $name = $descending ? ltrim(substr($segment, 1)) : $segment;

            if ($name !== '' && isset($columns[$name]) && ! isset($sorted[$name])) {
                $sorted[$name] = true;
                $this->builder->orderBy($columns[$name], $descending ? 'desc' : 'asc');
            }
        }
    }

    /**
     * Keep rows whose date in the column is between the bounds, both included.
     *
     * A null or blank bound is ignored, so either side may be left open.
     */
    protected function applyDateRange(string $column, ?string $from, ?string $to): void
    {
        if ($from !== null && trim($from) !== '') {
            $this->applyDateFrom($column, trim($from));
        }

        if ($to !== null && trim($to) !== '') {
            $this->applyDateTo($column, trim($to));
        }
    }

    /**
     * Keep rows whose date in the column is on or after the value.
     */
    protected function applyDateFrom(string $column, string $value): void
    {
        $this->builder->whereDate($column, '>=', $value);
    }

    /**
     * Keep rows whose date in the column is on or before the value.
     */
    protected function applyDateTo(string $column, string $value): void
    {
        $this->builder->whereDate($column, '<=', $value);
    }
}
