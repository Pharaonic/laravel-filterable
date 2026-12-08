<?php

declare(strict_types=1);

use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Pharaonic\Laravel\Filterable\Data\ResolvedInput;
use Pharaonic\Laravel\Filterable\Enums\Source;
use Pharaonic\Laravel\Filterable\Exceptions\InvalidFilterException;
use Pharaonic\Laravel\Filterable\Support\InputResolver;

function resolveInput(Request|array $input, Source $source, string $key): ResolvedInput
{
    return app(InputResolver::class)->resolve($input, $source, $key);
}

/**
 * @param  array<string, mixed>  $query
 * @param  array<string, mixed>  $body
 * @param  array<string, string>  $headers
 */
function makeRequest(array $query = [], array $body = [], array $headers = [], ?string $route = null, string $method = 'POST'): Request
{
    $uri = $route === null ? '/branches' : '/branches/'.$route;
    $request = Request::create($uri.($query === [] ? '' : '?'.http_build_query($query)), $method, $body);

    foreach ($headers as $name => $value) {
        $request->headers->set($name, $value);
    }

    if ($route !== null) {
        $bound = (new Route('GET', 'branches/{country}', []))->bind($request);
        $request->setRouteResolver(fn () => $bound);
    }

    return $request;
}

it('reads each source on its own', function (): void {
    $request = makeRequest(['key' => 'query'], ['key' => 'body'], ['key' => 'header'], 'route');

    expect(resolveInput($request, Source::Query, 'key')->value)->toBe('query')
        ->and(resolveInput($request, Source::Body, 'key')->value)->toBe('body')
        ->and(resolveInput($request, Source::Route, 'country')->value)->toBe('route')
        ->and(resolveInput($request, Source::Header, 'key')->value)->toBe('header');
});

it('reads query, body, then route for any source', function (): void {
    expect(resolveInput(makeRequest(['key' => 'q'], ['key' => 'b']), Source::Any, 'key')->value)->toBe('q')
        ->and(resolveInput(makeRequest([], ['key' => 'b']), Source::Any, 'key')->value)->toBe('b')
        ->and(resolveInput(makeRequest([], [], ['country' => 'h'], 'r'), Source::Any, 'country')->value)->toBe('r');
});

it('never reads headers for any source', function (): void {
    expect(resolveInput(makeRequest([], [], ['key' => 'h']), Source::Any, 'key')->found)->toBeFalse()
        ->and(resolveInput(makeRequest([], [], ['priority' => 'u=0, i']), Source::Any, 'priority')->found)->toBeFalse();
});

it('reduces a bound route model to its route key', function (): void {
    $request = makeRequest([], [], [], '5');
    $request->route()->setParameter('country', (new Pharaonic\Laravel\Filterable\Tests\Fixtures\Models\Branch)->forceFill(['id' => 5]));

    expect(resolveInput($request, Source::Route, 'country')->value)->toBe(5)
        ->and(resolveInput($request, Source::Any, 'country')->value)->toBe(5);
});

it('keeps each source to itself', function (): void {
    $request = makeRequest(['only_query' => '1'], ['only_body' => '1']);

    expect(resolveInput($request, Source::Body, 'only_query')->found)->toBeFalse()
        ->and(resolveInput($request, Source::Query, 'only_body')->found)->toBeFalse()
        ->and(resolveInput($request, Source::Header, 'only_query')->found)->toBeFalse()
        ->and(resolveInput($request, Source::Route, 'only_query')->found)->toBeFalse();
});

it('does not read the query string as the body of a GET request', function (): void {
    expect(resolveInput(makeRequest(['key' => '1'], [], [], null, 'GET'), Source::Body, 'key')->found)->toBeFalse();
});

it('reads a JSON body', function (): void {
    $request = Request::create('/branches', 'POST', [], [], [], ['CONTENT_TYPE' => 'application/json'], '{"key": null, "other": 0}');

    expect(resolveInput($request, Source::Body, 'key')->found)->toBeTrue()
        ->and(resolveInput($request, Source::Body, 'key')->value)->toBeNull()
        ->and(resolveInput($request, Source::Body, 'other')->value)->toBe(0)
        ->and(resolveInput($request, Source::Body, 'missing')->found)->toBeFalse();
});

it('reads headers case-insensitively', function (): void {
    expect(resolveInput(makeRequest([], [], ['X-Tenant-ID' => '5']), Source::Header, 'x-tenant-id')->value)->toBe('5');
});

it('tells falsy values from missing keys', function (mixed $value): void {
    $resolved = resolveInput(['key' => $value], Source::Any, 'key');

    expect($resolved->found)->toBeTrue()
        ->and($resolved->value)->toBe($value);
})->with([0, '0', false, 'false', '', null]);

it('reports a missing key', function (): void {
    expect(resolveInput(['other' => 1], Source::Any, 'key')->found)->toBeFalse()
        ->and(resolveInput(makeRequest(), Source::Any, 'key')->found)->toBeFalse()
        ->and(resolveInput(makeRequest(), Source::Route, 'key')->found)->toBeFalse();
});

it('reads an array by key whatever the source', function (Source $source): void {
    expect(resolveInput(['X-Tenant-ID' => 5], $source, 'X-Tenant-ID')->value)->toBe(5);
})->with(Source::cases());

it('uses the current request when the input is null', function (): void {
    $request = makeRequest(['key' => '1']);
    $this->app->instance('request', $request);

    expect(app(InputResolver::class)->normalize(null))->toBe($request);
});

it('rejects other inputs', function (mixed $input, string $type): void {
    expect(fn () => app(InputResolver::class)->normalize($input))
        ->toThrow(InvalidFilterException::class, "Filter input must be a request, an array or null; {$type} given.");
})->with([
    ['status=1', 'string'],
    [new stdClass, 'stdClass'],
    [collect(['status' => 1]), Illuminate\Support\Collection::class],
]);
