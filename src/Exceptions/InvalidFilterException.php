<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Exceptions;

use Illuminate\Container\Container;
use Illuminate\Contracts\Translation\Translator;
use LogicException;

/**
 * A filter class, filter method or filter() call is set up incorrectly.
 */
class InvalidFilterException extends LogicException
{
    final public function __construct(string $message = '')
    {
        parent::__construct($message);
    }

    /**
     * @param  array<string, string|int>  $replace
     */
    public static function make(string $key, array $replace = []): static
    {
        /** @var Translator $translator */
        $translator = Container::getInstance()->make('translator');
        $message = $translator->get('filterable::exceptions.'.$key, $replace);

        return new static(is_string($message) ? $message : $key);
    }
}
