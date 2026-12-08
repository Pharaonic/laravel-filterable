<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests\Fixtures\Models;

use Illuminate\Database\Eloquent\Model;
use Pharaonic\Laravel\Filterable\Concerns\Filterable;

/**
 * Declares no filters: only runtime filter classes apply.
 */
final class PlainBranch extends Model
{
    use Filterable;

    protected $table = 'branches';
}
