<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests\Fixtures\Models;

use Illuminate\Database\Eloquent\Model;
use Pharaonic\Laravel\Filterable\Attributes\UseFilters;
use Pharaonic\Laravel\Filterable\Concerns\Filterable;

#[UseFilters('Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\MissingFilter')]
final class MissingFilterBranch extends Model
{
    use Filterable;

    protected $table = 'branches';
}
