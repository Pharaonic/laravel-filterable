<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Exceptions;

/**
 * Two active filters read the same input key, or a filter class is registered twice.
 */
final class DuplicateFilterException extends InvalidFilterException {}
