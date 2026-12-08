<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Concerns;

use Illuminate\Container\Container;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Pharaonic\Laravel\Filterable\Actions\ApplyFiltersAction;

/**
 * Adds the filter() scope, which runs the model's #[UseFilters] classes.
 */
trait Filterable
{
    /**
     * Apply every filter whose key is present in the input.
     *
     * @param  Builder<Model>  $query
     * @param  Request|array<mixed>|null  $input  The current request when null.
     * @param  array<int, class-string>  $filters  Extra filter classes, run after the model's.
     * @return Builder<Model>
     */
    public function scopeFilter(Builder $query, Request|array|null $input = null, array $filters = []): Builder
    {
        /** @var ApplyFiltersAction $action */
        $action = Container::getInstance()->make(ApplyFiltersAction::class);

        return $action->handle($query, $this, $input, $filters);
    }
}
