<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Exceptions;

use Illuminate\Container\Container;
use Illuminate\Contracts\Translation\Translator;
use Symfony\Component\HttpKernel\Exception\HttpException;

/**
 * The input value of a filter cannot become the type its method expects.
 *
 * Laravel renders it as a 422 response. The message names only the input key and
 * the types, so it is safe to show; context() adds the filter method and the value.
 */
final class InvalidFilterValueException extends HttpException
{
    /** @var array<string, string> */
    private array $context = [];

    /**
     * @param  array<string, string|int>  $replace
     * @param  array<string, string>  $context
     */
    public static function make(string $key, array $replace = [], array $context = []): self
    {
        $exception = new self(422, self::translate($key, $replace));
        $exception->context = $context;

        return $exception;
    }

    /**
     * @param  array<string, string|int>  $replace
     */
    public static function translate(string $key, array $replace = []): string
    {
        /** @var Translator $translator */
        $translator = Container::getInstance()->make('translator');
        $message = $translator->get('filterable::exceptions.'.$key, $replace);

        return is_string($message) ? $message : $key;
    }

    /**
     * Details for logs: the filter method and the value it received.
     *
     * @return array<string, string>
     */
    public function context(): array
    {
        return $this->context;
    }
}
