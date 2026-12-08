<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests\Fixtures\Enums;

enum BranchKind: string
{
    case Main = 'main';
    case Sub = 'sub';
}
