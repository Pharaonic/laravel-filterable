<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests\Fixtures\Models;

use Illuminate\Database\Eloquent\Model;
use Pharaonic\Laravel\Filterable\Attributes\UseFilters;
use Pharaonic\Laravel\Filterable\Concerns\Filterable;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\BranchFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\LocationFilter;

#[UseFilters(
    BranchFilter::class,
    LocationFilter::class,
)]
class Branch extends Model
{
    use Filterable;

    protected $table = 'branches';
}
