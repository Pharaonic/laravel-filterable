<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Enums;

use Pharaonic\SmartEnum\SmartEnum;

/**
 * Where a filter reads its input from when the input is a request.
 */
enum Source: string
{
    use SmartEnum;

    /** Query, then body, then route, then header: the first that has the key wins. */
    case Any = 'any';

    case Query = 'query';

    /** The JSON payload or the form body, never the query string. */
    case Body = 'body';

    case Route = 'route';

    case Header = 'header';
}
