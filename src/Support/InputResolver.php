<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Support;

use Illuminate\Container\Container;
use Illuminate\Contracts\Routing\UrlRoutable;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Pharaonic\Laravel\Filterable\Data\ResolvedInput;
use Pharaonic\Laravel\Filterable\Enums\Source;
use Pharaonic\Laravel\Filterable\Exceptions\InvalidFilterException;

/**
 * Finds a filter key in a request or an array, telling a missing key from a falsy value.
 *
 * @internal
 */
final class InputResolver
{
    /**
     * The request or array to read: the current request when the input is null.
     *
     * @return Request|array<mixed>
     *
     * @throws InvalidFilterException
     */
    public function normalize(mixed $input): Request|array
    {
        if ($input === null) {
            $input = Container::getInstance()->make('request');
        }

        if ($input instanceof Request || is_array($input)) {
            return $input;
        }

        throw InvalidFilterException::make('invalid_input', ['type' => get_debug_type($input)]);
    }

    /**
     * Look the key up. An array ignores the source and is read by key only.
     *
     * Any reads the query, then the body, then the route. Headers are read only by
     * Source::Header, so standard request headers never reach a filter by accident.
     *
     * @param  Request|array<mixed>  $input
     */
    public function resolve(Request|array $input, Source $source, string $key): ResolvedInput
    {
        if (is_array($input)) {
            return $this->fromArray($input, $key);
        }

        $sources = $source === Source::Any
            ? [Source::Query, Source::Body, Source::Route]
            : [$source];

        foreach ($sources as $candidate) {
            $resolved = $this->fromRequest($input, $candidate, $key);

            if ($resolved->found) {
                return $resolved;
            }
        }

        return ResolvedInput::missing();
    }

    private function fromRequest(Request $request, Source $source, string $key): ResolvedInput
    {
        return match ($source) {
            Source::Query => $this->fromArray($request->query->all(), $key),
            Source::Body => $this->fromArray($this->body($request), $key),
            Source::Route => $this->fromArray($this->routeParameters($request), $key),
            Source::Header => $request->headers->has($key)
                ? ResolvedInput::found($request->headers->get($key))
                : ResolvedInput::missing(),
            Source::Any => ResolvedInput::missing(),
        };
    }

    /**
     * @param  array<mixed>  $input
     */
    private function fromArray(array $input, string $key): ResolvedInput
    {
        return array_key_exists($key, $input)
            ? ResolvedInput::found($input[$key])
            : ResolvedInput::missing();
    }

    /**
     * The JSON payload or the form body; never the query string.
     *
     * @return array<mixed>
     */
    private function body(Request $request): array
    {
        if ($request->isJson()) {
            return $request->json()->all();
        }

        // Laravel points the request bag at the query bag for some requests.
        return $request->request === $request->query ? [] : $request->request->all();
    }

    /**
     * The route parameters, with bound models reduced to their route key.
     *
     * @return array<mixed>
     */
    private function routeParameters(Request $request): array
    {
        // Read through the resolver: Laravel 12 types route() as never null, but it is
        // null until a route matches, such as for a request built in a job or a test.
        $route = ($request->getRouteResolver())();

        if (! $route instanceof Route || ! $route->hasParameters()) {
            return [];
        }

        return array_map(
            static fn (mixed $value): mixed => $value instanceof UrlRoutable ? $value->getRouteKey() : $value,
            $route->parameters()
        );
    }
}
