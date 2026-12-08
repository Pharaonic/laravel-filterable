<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests\Fixtures\Enums;

enum BranchStatus: int
{
    case Inactive = 0;
    case Active = 1;
}
